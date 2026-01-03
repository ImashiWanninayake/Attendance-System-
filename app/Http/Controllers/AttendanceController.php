<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Course;
use App\Models\AttendanceSession;

class AttendanceController extends Controller
{
    // Show attendance page for lecturer (keeps compatibility if route points here)
    public function show(Course $course)
    {
        // Load students and sessions to render attendance table
        // students table uses `full_name` column
        $students = $course->students()->orderBy('full_name')->get();
        $sessions = AttendanceSession::where('course_id', $course->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Precompute attendance per session (student ids)
        $attendanceMap = [];
        foreach ($sessions as $session) {
            // Query by attendance_session_id to find all attendance records for this session
            // (works even if new QR codes are generated with different tokens)
            $attendanceMap[$session->id] = DB::table('attendances')
                ->where('attendance_session_id', $session->id)
                ->pluck('student_id')
                ->toArray();
        }

        return view('lecturer.attendance', compact('course', 'students', 'sessions', 'attendanceMap'));
    }

    // Generate a short-lived attendance token and return a QR (data URI)
    public function generateQR(Request $request, Course $course)
    {
        $user = $request->user();

        // Create token and cache payload for 15 minutes
        $token = Str::random(12);
        $expiresMinutes = 15;
        $payload = [
            'course_id' => $course->id,
            'lecturer_id' => $user ? $user->id : null,
            'created_at' => now()->toDateTimeString(),
        ];

        Cache::put('attendance_token_'.$token, $payload, now()->addMinutes($expiresMinutes));
        Log::info('Generated attendance token', ['token' => $token, 'course_id' => $course->id, 'expires_minutes' => $expiresMinutes]);

        // Attendance URL (students may scan URL or token)
        $attendanceUrl = url('/attendance?token='.$token);

        // Generate PNG QR and return as data URI. If PNG generation fails (missing ext),
        // try returning inline SVG so the frontend can render it directly.
        try {
            $png = QrCode::format('png')->size(300)->generate($attendanceUrl);
            $b64 = base64_encode($png);
            $dataUri = 'data:image/png;base64,'.$b64;
        } catch (\Exception $e) {
            Log::warning('PNG QR generation failed: ' . $e->getMessage());
            try {
                // Return SVG string so frontend can insert as HTML
                $svg = (string) QrCode::size(300)->generate($attendanceUrl);
                $dataUri = $svg;
            } catch (\Exception $e2) {
                Log::warning('SVG QR generation also failed: ' . $e2->getMessage());
                // Fall back to returning the URL string if all generation fails
                $dataUri = $attendanceUrl;
            }
        }

        return response()->json([
            'qr' => $dataUri,
            'token' => $token,
            'attendance_url' => $attendanceUrl,
            'expires_in' => $expiresMinutes * 60,
        ]);
    }

    // Record attendance when student posts scanned token
    public function record(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $token = $request->input('token');
        $key = 'attendance_token_'.$token;
        $student = $request->user();
        $has = Cache::has($key);
        Log::info('Attendance token check', ['token' => $token, 'cache_key' => $key, 'has' => $has, 'student_id' => $student ? $student->id : null]);

        $payload = null;
        $attendance_session_id = null;

        if ($has) {
            $payload = Cache::get($key);
            // Note: cached tokens don't have a session_id, only course_id
        } else {
            // try finding a persisted attendance session with this token
            $session = AttendanceSession::where('token', $token)
                ->whereNotNull('expires_at')
                ->where('expires_at', '>', now())
                ->first();

            if ($session) {
                $attendance_session_id = $session->id;
                $payload = [
                    'course_id' => $session->course_id,
                    'lecturer_id' => $session->lecturer_id,
                    'attendance_session_id' => $session->id,
                    'created_at' => $session->created_at->toDateTimeString(),
                ];
            }
        }

        if (! $payload) {
            return response()->json(['ok' => false, 'message' => 'Invalid or expired token'], 422);
        }
        Log::info('Attendance token payload', ['token' => $token, 'payload' => $payload]);
        // Resolve `Student` row for the authenticated user. The `attendances` table
        // stores the students table primary id in `student_id`.
        $studentModel = \App\Models\Student::where('user_id', $student->id)->first();
        if (! $studentModel) {
            Log::warning('Student model not found for authenticated user', ['user_id' => $student->id]);
            return response()->json(['ok' => false, 'message' => 'Student record not found for this account'], 422);
        }

        // Prevent duplicate: only block if same token scanned twice for this student
        $exists = DB::table('attendances')
            ->where('student_id', $studentModel->id)
            ->where('session_token', $token)
            ->exists();

        Log::info('Duplicate attendance check', [
            'student_id' => $studentModel->id,
            'user_id' => $student->id,
            'token' => $token,
            'exists' => $exists
        ]);

        if ($exists) {
            return response()->json(['ok' => false, 'message' => 'Attendance already recorded'], 409);
        }

        // Build insert payload and only include `user_id` if the column exists
        $insert = [
            'student_id' => $studentModel->id,
            'attendance_session_id' => $payload['attendance_session_id'] ?? null,
            'course_id' => $payload['course_id'] ?? 0,
            'session_token' => $token,
            'created_at' => now(),
        ];

        if (Schema::hasColumn('attendances', 'user_id')) {
            $insert['user_id'] = $student->id;
        }

        DB::table('attendances')->insert($insert);

        return response()->json(['ok' => true, 'message' => 'Attendance recorded']);
    }
}

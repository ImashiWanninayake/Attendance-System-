<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Course;
use App\Models\AttendanceSession;

class AttendanceSessionController extends Controller
{
    public function create(Course $course)
    {
        return view('lecturer.attendance_sessions.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $request->validate([ 'name' => 'required|string|max:255' ]);

        $session = AttendanceSession::create([
            'course_id' => $course->id,
            'lecturer_id' => $request->user()->id,
            'name' => $request->input('name'),
        ]);

        return redirect()->route('lecturer.courses.attendance.sessions.show', [$course->id, $session->id]);
    }

    public function show(Course $course, AttendanceSession $session)
    {
        // ensure session belongs to course
        if ($session->course_id !== $course->id) {
            abort(404);
        }
        return view('lecturer.attendance_sessions.show', compact('course','session'));
    }

    // Generate or refresh a QR token for a session
    public function generateQR(Request $request, Course $course, AttendanceSession $session)
    {
        if ($session->course_id !== $course->id) {
            return response()->json(['message' => 'Session mismatch'], 403);
        }

        $user = $request->user();

        $token = Str::random(12);
        $expiresMinutes = 15;

        $payload = [
            'course_id' => $course->id,
            'lecturer_id' => $user ? $user->id : null,
            'attendance_session_id' => $session->id,
            'created_at' => now()->toDateTimeString(),
        ];

        // Update session record with token and expiry
        $session->token = $token;
        $session->expires_at = now()->addMinutes($expiresMinutes);
        $session->save();

        // Cache token payload for faster validation (15 minutes)
        Cache::put('attendance_token_'.$token, $payload, now()->addMinutes($expiresMinutes));
        Log::info('Generated attendance session token', ['token' => $token, 'course_id' => $course->id, 'session_id' => $session->id]);

        $attendanceUrl = url('/attendance?token='.$token);

        try {
            $png = QrCode::format('png')->size(300)->generate($attendanceUrl);
            $b64 = base64_encode($png);
            $dataUri = 'data:image/png;base64,'.$b64;
        } catch (\Exception $e) {
            Log::warning('PNG QR failed: ' . $e->getMessage());
            try {
                $svg = (string) QrCode::size(300)->generate($attendanceUrl);
                $dataUri = $svg;
            } catch (\Exception $e2) {
                Log::warning('SVG QR failed: ' . $e2->getMessage());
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
}

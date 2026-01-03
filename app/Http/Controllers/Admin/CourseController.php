<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseRequest;
use App\Models\Student;
use App\Models\Lecturer;
use App\Notifications\CourseRequestStatusChanged;

class CourseController extends Controller
{
    // INDEX - list courses + pending requests
    public function index()
    {
        $courses = Course::with('lecturer','students')->orderBy('id','desc')->get();
        $requests = CourseRequest::where('status','pending')->with('course','requester')->get();
        return view('admin.courses.index', compact('courses','requests'));
    }

    // SHOW CREATE FORM
    public function create()
    {
        $lecturers = Lecturer::all();
        return view('admin.courses.create', compact('lecturers'));
    }

    // STORE NEW COURSE
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'nullable|string|unique:courses,code',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'lecturer_id' => 'nullable|exists:lecturers,id',
        ]);

        Course::create($data);

        return redirect()->route('admin.courses.index')->with('success','Course created.');
    }

    // SHOW single course (admin view)
    public function show(Course $course)
    {
        $course->load('lecturer','students','notes');
        return view('admin.courses.show', compact('course'));
    }

    // SHOW EDIT FORM
    public function edit(Course $course)
    {
        $lecturers = Lecturer::all();
        return view('admin.courses.edit', compact('course','lecturers'));
    }

    // UPDATE COURSE
    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'code' => 'nullable|string|unique:courses,code,'.$course->id,
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'lecturer_id' => 'nullable|exists:lecturers,id',
        ]);

        $course->update($data);

        return redirect()->route('admin.courses.index')->with('success','Course updated.');
    }

    // DELETE COURSE
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses.index')->with('success','Course deleted.');
    }

    /**
     * Approve a course request (by request id)
     * - if requester is Student: enroll them (pivot)
     * - if requester is Lecturer: assign lecturer to course
     */
    public function approveRequest($requestId)
    {
        $requestModel = CourseRequest::with(['course','requester'])->findOrFail($requestId);

        if ($requestModel->status !== 'pending') {
            return back()->with('warning','Request already processed.');
        }

        $course = $requestModel->course;
        $requester = $requestModel->requester;

        if (! $requester) {
            return back()->with('error', 'Requester not found (bad requester_type or requester_id).');
        }

        if ($requestModel->requester_type === Student::class) {
            $course->students()->syncWithoutDetaching([$requester->id]);
        } elseif ($requestModel->requester_type === Lecturer::class) {
            $course->lecturer_id = $requester->id;
            $course->save();
        } else {
            return back()->with('warning','Unknown requester type.');
        }

        $requestModel->status = 'approved';
        $requestModel->save();

        if (method_exists($requester, 'user') && $requester->user) {
            $requester->user->notify(new CourseRequestStatusChanged($course, 'approved'));
        }

        return back()->with('success','Request approved and requester notified.');
    }

    // Reject a course request
    public function rejectRequest($requestId)
    {
        $requestModel = CourseRequest::with(['course','requester'])->findOrFail($requestId);

        if ($requestModel->status !== 'pending') {
            return back()->with('warning','Request already processed.');
        }

        $requestModel->status = 'rejected';
        $requestModel->save();

        $requester = $requestModel->requester;
        if (method_exists($requester, 'user') && $requester->user) {
            $requester->user->notify(new CourseRequestStatusChanged($requestModel->course, 'rejected'));
        }

        return back()->with('success','Request rejected and requester notified.');
    }
}

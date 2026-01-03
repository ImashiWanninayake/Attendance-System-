<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseRequest;
use App\Models\Student;
use App\Models\Lecturer;
use Illuminate\Support\Facades\Auth;

class CourseRequestController extends Controller
{
    // store request by currently authenticated user (student or lecturer)
    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'message' => 'nullable|string'
        ]);

        $user = Auth::user();

        // determine requester_type and requester_id
        if($user->isStudent()) {
            $student = $user->student;
            if(!$student) return back()->with('warning','Student profile missing.');
            $requesterType = Student::class;
            $requesterId = $student->id;
        } else if($user->isLecturer()) {
            $lecturer = $user->lecturer;
            if(!$lecturer) return back()->with('warning','Lecturer profile missing.');
            $requesterType = Lecturer::class;
            $requesterId = $lecturer->id;
        } else {
            return back()->with('warning','Only students or lecturers can request courses.');
        }

        // avoid duplicate pending requests
        $exists = CourseRequest::where('course_id',$course->id)
            ->where('requester_type',$requesterType)
            ->where('requester_id',$requesterId)
            ->where('status','pending')
            ->exists();

        if($exists){
            return back()->with('warning','You already have a pending request for this course.');
        }

        CourseRequest::create([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
            'requester_type' => $requesterType,
            'requester_id' => $requesterId,
            'message' => $data['message'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success','Request submitted.');
    }

    // list current user's requests
    public function myRequests()
    {
        $user = Auth::user();
        if($user->isStudent()) {
            $requests = $user->student->requests()->with('course')->get();
        } else if($user->isLecturer()) {
            $requests = $user->lecturer->requests()->with('course')->get();
        } else {
            $requests = collect();
        }
        return view('my_requests', compact('requests'));
    }
}

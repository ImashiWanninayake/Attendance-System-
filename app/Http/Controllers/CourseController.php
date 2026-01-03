<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function show(Course $course)
    {
        // eager load relations
        $course->load('lecturer','students','notes');

        $user = Auth::user();

        // determine capabilities
        $isAdmin = $user && $user->isAdmin();
        $isLecturerAssigned = $user && $user->isLecturer() && $user->lecturer && ($user->lecturer->id === $course->lecturer_id);
        $isStudentEnrolled = $user && $user->isStudent() && $user->student && $course->students->contains($user->student->id);

        // allow view only for admin, assigned lecturer, or enrolled student
        if (!($isAdmin || $isLecturerAssigned || $isStudentEnrolled)) {
            abort(403, 'You do not have access to this course page.');
        }

        return view('courses.show', compact('course','isAdmin','isLecturerAssigned','isStudentEnrolled'));
    }
}

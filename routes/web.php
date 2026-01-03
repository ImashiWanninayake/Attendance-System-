<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\LecturerController;
use App\Http\Controllers\CourseRequestController;
use App\Http\Controllers\LectureNoteController;
use App\Http\Controllers\CourseController as PublicCourseController;


// Public welcome page
Route::get('/', function () {
    return view('welcome');
});

// Auth routes (disable public registration)
Auth::routes(['register' => false]);

// Home for all authenticated users (optional)
Route::get('/home', [HomeController::class, 'index'])->name('home');


Route::middleware(['auth','is_student'])
    ->prefix('student')
    ->name('student.')
    ->group(function() {

        Route::get('/', function() {
            return view('student.dashboard');
        })->name('dashboard');

        // Student attendance page for a course (blank placeholder)
        Route::get('courses/{course}/attendance', function(\App\Models\Course $course) {
            return view('student.attendance', compact('course'));
        })->name('courses.attendance');

});


Route::middleware(['auth','is_lecturer'])
    ->prefix('lecturer')
    ->name('lecturer.')
    ->group(function() {

        Route::get('/', function() {
            return view('lecturer.dashboard');
        })->name('dashboard');

        // Lecturer attendance page for a course (blank placeholder)
        Route::get('courses/{course}/attendance', function(\App\Models\Course $course) {
            return view('lecturer.attendance', compact('course'));
        })->name('courses.attendance');

        // Show attendance page
Route::get('courses/{course}/attendance', [App\Http\Controllers\AttendanceController::class, 'show'])
    ->name('courses.attendance');

// Generate temporary QR code
Route::post('courses/{course}/attendance/qr', [App\Http\Controllers\AttendanceController::class, 'generateQR'])
    ->name('courses.attendance.qr');

        // Attendance session management (create/show session, generate QR per session)
        Route::get('courses/{course}/attendance/sessions/create', [App\Http\Controllers\AttendanceSessionController::class, 'create'])
            ->name('courses.attendance.sessions.create');

        Route::post('courses/{course}/attendance/sessions', [App\Http\Controllers\AttendanceSessionController::class, 'store'])
            ->name('courses.attendance.sessions.store');

        Route::get('courses/{course}/attendance/sessions/{session}', [App\Http\Controllers\AttendanceSessionController::class, 'show'])
            ->name('courses.attendance.sessions.show');

        Route::post('courses/{course}/attendance/sessions/{session}/qr', [App\Http\Controllers\AttendanceSessionController::class, 'generateQR'])
            ->name('courses.attendance.sessions.qr');


});


Route::middleware(['auth','is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function() {

    Route::get('/', function() {
        return view('admin.dashboard');
    })->name('dashboard');

    // Admin CRUD
    Route::resource('students', StudentController::class);
    Route::resource('lecturers', LecturerController::class);
    Route::resource('courses', CourseController::class);

    // Approve / reject course requests (handled by Admin\CourseController)
    // Expect the COURSE REQUEST ID as {id}
    Route::post('course-requests/{id}/approve', [CourseController::class,'approveRequest'])
        ->name('course_requests.approve');

    Route::post('course-requests/{id}/reject', [CourseController::class,'rejectRequest'])
        ->name('course_requests.reject');
});


Route::middleware(['auth'])->group(function() {

    // Request a course (student/lecturer)
    Route::post('courses/{course}/request', [CourseRequestController::class,'store'])
        ->name('courses.request');

    // View own course requests
    Route::get('my-requests', [CourseRequestController::class, 'myRequests'])
        ->name('my.requests');
});


Route::middleware(['auth'])->group(function() {

    // Lecturer uploads notes
    Route::post('courses/{course}/notes', [LectureNoteController::class,'store'])
        ->name('courses.notes.store');

    // Download notes
    Route::get('notes/{note}/download', [LectureNoteController::class,'download'])
        ->name('notes.download');
});


Route::middleware(['auth'])->get('courses/{course}', [PublicCourseController::class, 'show'])
    ->name('courses.show');

// Endpoint for students to POST scanned token and record attendance
Route::post('attendance/record', [App\Http\Controllers\AttendanceController::class, 'record'])
    ->name('attendance.record')
    ->middleware('auth');


Route::post('notifications/{id}/mark-read', function($id){
    $n = auth()->user()->notifications()->where('id', $id)->first();
    if ($n) {
        $n->markAsRead();
    }
    return back();
})->name('notifications.markread')->middleware('auth');

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\LectureNote;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LectureNoteController extends Controller
{
    // lecturer uploads a note for a course they are assigned to
    public function store(Request $request, Course $course)
{
   $user = auth()->user();
    if (!($user->isAdmin() || ($user->isLecturer() && $user->lecturer && $user->lecturer->id === $course->lecturer_id))) {
        abort(403, 'Only the assigned lecturer or admin can upload notes.');
    }

    $data = $request->validate([
        'title' => 'required|string|max:255',
        'file' => 'required|file|max:10240',
    ]);

    $file = $request->file('file');
    $path = $file->store('notes', 'public');

    $note = \App\Models\LectureNote::create([
        'course_id' => $course->id,
        'lecturer_id' => $user->lecturer->id ?? null,
        'title' => $data['title'],
        'file_path' => $path,
        'original_filename' => $file->getClientOriginalName(),
        'mime_type' => $file->getClientMimeType(),
        'size' => $file->getSize(),
    ]);

    return back()->with('success', 'Note uploaded.');
}


    // download note: ensure user is either lecturer assigned or enrolled student (or admin)
    public function download(\App\Models\LectureNote $note)
{
    $user = auth()->user();
    $course = $note->course;

    $isAllowed = $user->isAdmin()
        || ($user->isLecturer() && $user->lecturer && $user->lecturer->id === $course->lecturer_id)
        || ($user->isStudent() && $user->student && $course->students->contains($user->student->id));

    if (! $isAllowed) {
        abort(403, 'Unauthorized to download this file.');
    }

    return \Illuminate\Support\Facades\Storage::download('public/'.$note->file_path, $note->original_filename ?: basename($note->file_path));
}


}

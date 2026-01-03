<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Mail;
use App\Mail\AccountCreatedMail;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use App\Mail\NewAccountMail;
use Illuminate\Support\Facades\Log;
//use Illuminate\Support\Facades\Mail;
//use App\Mail\NewAccountMail;


class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('user')->orderBy('id','desc')->paginate(15);
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'student_id' => 'required|unique:students,student_id',
            'dob' => 'nullable|date',
            'phone' => 'nullable|string|max:50',
            'course' => 'nullable|string|max:255',
        ]);

        $passwordPlain = $data['student_id'];

        $user = User::create([
            'name' => $data['full_name'],
            'email' => $data['email'],
            'password' => Hash::make($passwordPlain),
            'role' => 'student',
        ]);

        Student::create([
            'user_id' => $user->id,
            'student_id' => $data['student_id'],
            'full_name' => $data['full_name'],
            'dob' => $data['dob'] ?? null,
            'phone' => $data['phone'] ?? null,
            'course' => $data['course'] ?? null,
        ]);
                try {
    Mail::to($user->email)->send(new NewAccountMail($user, $passwordPlain));
} catch (\Exception $e) {
    Log::error('Mail send failed: '.$e->getMessage());
    // Optional: set a flash warning instead of failing
    //return redirect()->route('admin.students.index')
        //->with('warning', 'Student created but email could not be sent. Check mail settings.');
}
        
        
        //Mail::to($user->email)->send(new NewAccountMail($user, $passwordPlain));

        return redirect()->route('admin.students.index')
            ->with('success', "Student created. Email: {$user->email} | Password: {$passwordPlain}");

            
    }

    public function show($id)
    {
        $student = Student::with('user')->findOrFail($id);
        return view('admin.students.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::with('user')->findOrFail($id);
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::with('user')->findOrFail($id);

        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$student->user->id,
            'student_id' => 'required|unique:students,student_id,'.$student->id,
            'dob' => 'nullable|date',
            'phone' => 'nullable|string|max:50',
            'course' => 'nullable|string|max:255',
        ]);

        // update user
        $student->user->update([
            'name' => $data['full_name'],
            'email' => $data['email'],
        ]);

        // update student
        $student->update([
            'student_id' => $data['student_id'],
            'full_name' => $data['full_name'],
            'dob' => $data['dob'] ?? null,
            'phone' => $data['phone'] ?? null,
            'course' => $data['course'] ?? null,
        ]);

        return redirect()->route('admin.students.index')->with('success','Student updated.');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        // delete user will cascade student (or vice versa depending on FK)
        $user = $student->user;
        if ($user) {
            $user->delete();
        } else {
            $student->delete();
        }

        return redirect()->route('admin.students.index')->with('success','Student deleted.');
    }

    
}

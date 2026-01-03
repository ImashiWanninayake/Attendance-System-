<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Lecturer;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\AccountCreatedMail;
use App\Mail\NewAccountMail;
use Illuminate\Support\Facades\Log;
//use Illuminate\Support\Facades\Mail;
//use App\Mail\NewAccountMail;



class LecturerController extends Controller
{
    public function index()
    {
        $lecturers = Lecturer::with('user')->orderBy('id','desc')->paginate(15);
        return view('admin.lecturers.index', compact('lecturers'));
    }

    public function create()
    {
        return view('admin.lecturers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'lecturer_id' => 'required|unique:lecturers,lecturer_id',
            'department' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        $passwordPlain = $data['lecturer_id'];

        $user = User::create([
    'name' => $data['full_name'],
    'email' => $data['email'],
    'password' => Hash::make($passwordPlain),
    'role' => 'lecturer',   
]);

        Lecturer::create([
            'user_id' => $user->id,
            'lecturer_id' => $data['lecturer_id'],
            'full_name' => $data['full_name'],
            'department' => $data['department'] ?? null,
            'phone' => $data['phone'] ?? null,
        ]);

        //Mail::to($user->email)->send(new NewAccountMail($user, $passwordPlain));

        try {
    Mail::to($user->email)->send(new NewAccountMail($user, $passwordPlain));
} catch (\Exception $e) {
    Log::error('Mail send failed: '.$e->getMessage());
    // Optional: set a flash warning instead of failing
    //return redirect()->route('admin.students.index')
       // ->with('warning', 'Student created but email could not be sent. Check mail settings.');
}

    return redirect()->route('admin.students.index')
                     ->with('success', 'Student created and email sent successfully!');

        return redirect()->route('admin.lecturers.index')
            ->with('success', "Lecturer created. Email: {$user->email} | Password: {$passwordPlain}");
    }

    public function show($id)
    {
        $lecturer = Lecturer::with('user')->findOrFail($id);
        return view('admin.lecturers.show', compact('lecturer'));
    }

    public function edit($id)
    {
        $lecturer = Lecturer::with('user')->findOrFail($id);
        return view('admin.lecturers.edit', compact('lecturer'));
    }

    public function update(Request $request, $id)
    {
        $lecturer = Lecturer::with('user')->findOrFail($id);

        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$lecturer->user->id,
            'lecturer_id' => 'required|unique:lecturers,lecturer_id,'.$lecturer->id,
            'department' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        $lecturer->user->update([
            'name' => $data['full_name'],
            'email' => $data['email'],
        ]);

        $lecturer->update([
            'lecturer_id' => $data['lecturer_id'],
            'full_name' => $data['full_name'],
            'department' => $data['department'] ?? null,
            'phone' => $data['phone'] ?? null,
        ]);

        return redirect()->route('admin.lecturers.index')->with('success','Lecturer updated.');
    }

    public function destroy($id)
    {
        $lecturer = Lecturer::findOrFail($id);

        $user = $lecturer->user;
        if ($user) {
            $user->delete();
        } else {
            $lecturer->delete();
        }

        return redirect()->route('admin.lecturers.index')->with('success','Lecturer deleted.');
    }

    
}

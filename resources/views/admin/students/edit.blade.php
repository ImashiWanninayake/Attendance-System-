@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Student</h2>

    @if ($errors->any())
      <div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3"><label>Full name</label><input type="text" name="full_name" class="form-control" value="{{ old('full_name', $student->full_name) }}" required></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $student->user->email) }}" required></div>
        <div class="mb-3"><label>Student ID</label><input type="text" name="student_id" class="form-control" value="{{ old('student_id', $student->student_id) }}" required></div>
        <div class="mb-3"><label>DOB</label><input type="date" name="dob" class="form-control" value="{{ old('dob', $student->dob) }}"></div>
        <div class="mb-3"><label>Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $student->phone) }}"></div>
        <div class="mb-3"><label>Course</label><input type="text" name="course" class="form-control" value="{{ old('course', $student->course) }}"></div>

        <button class="btn btn-primary">Update Student</button>
        <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection

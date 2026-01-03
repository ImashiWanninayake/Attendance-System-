@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Lecturer</h2>

    @if ($errors->any())
      <div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.lecturers.update', $lecturer->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3"><label>Full name</label><input type="text" name="full_name" class="form-control" value="{{ old('full_name', $lecturer->full_name) }}" required></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $lecturer->user->email) }}" required></div>
        <div class="mb-3"><label>Lecturer ID</label><input type="text" name="lecturer_id" class="form-control" value="{{ old('lecturer_id', $lecturer->lecturer_id) }}" required></div>
        <div class="mb-3"><label>Department</label><input type="text" name="department" class="form-control" value="{{ old('department', $lecturer->department) }}"></div>
        <div class="mb-3"><label>Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $lecturer->phone) }}"></div>

        <button class="btn btn-primary">Update Lecturer</button>
        <a href="{{ route('admin.lecturers.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')

<style>
    body {
        background: #fefae0;
        
        color: #283618;
    }

    .container {
        max-width: 680px;
        margin: 40px auto;
        padding: 20px;
    }

    h2 {
        color: #606c38;
        font-size: 28px;
        margin-bottom: 10px;
    }

    .subtitle {
        color: #283618;
        font-size: 14px;
        margin-bottom: 24px;
    }

    .alert {
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .alert-danger {
        background: #fefae0;
        border-left: 4px solid #bc6c25;
        color: #283618;
    }

    form {
        background: #fff;
        padding: 28px 24px;
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        border: 1px solid #dda15e33;
    }

    .form-group {
        margin-bottom: 18px;
        display: flex;
        flex-direction: column;
    }

    label {
        margin-bottom: 6px;
        font-weight: 600;
        color: #606c38;
    }

    input[type="text"],
    textarea,
    select {
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid #dda15e;
        font-size: 14px;
        
        background: #fefae0;
        transition: 0.2s ease;
    }

    input:focus,
    textarea:focus,
    select:focus {
        outline: none;
        border-color: #bc6c25;
        box-shadow: 0 0 0 3px rgba(188,108,37,0.15);
    }

    textarea { resize: vertical; }

    .actions {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }

    .btn {
        padding: 10px 18px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: 0.25s ease;
    }

    .btn-create {
        background: #606c38;
        color: #fefae0;
    }
    .btn-create:hover {
        background: #283618;
    }

    .btn-back {
        background: #dda15e;
        color: #fefae0;
    }
    .btn-back:hover {
        background: #bc6c25;
    }

    @media(max-width:720px){
        .container { padding: 16px; }
        form { padding: 20px; }
    }
</style>

<div class="container">
    <h2>Create Course</h2>
    <div class="subtitle">Add a new course to the academy curriculum. Fields marked optional can be left blank.</div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.courses.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Course Code (optional)</label>
            <input type="text" name="code" value="{{ old('code') }}">
        </div>

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Assign Lecturer (optional)</label>
            <select name="lecturer_id">
                <option value="">-- none --</option>
                @foreach(\App\Models\Lecturer::all() as $lect)
                    <option value="{{ $lect->id }}" @selected(old('lecturer_id') == $lect->id)>{{ $lect->full_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="actions">
            <button class="btn btn-create" type="submit">Create</button>
            <a href="{{ route('admin.courses.index') }}" class="btn btn-back">Back</a>
        </div>
    </form>
</div>

@endsection

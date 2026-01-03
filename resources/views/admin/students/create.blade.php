@extends('layouts.app')

@section('content')

<style>
    body {
        background: linear-gradient(145deg, #fefae0 0%, #dda15e 100%);
        
        color: #283618;
    }

    .wrapper {
        max-width: 900px;
        margin: 50px auto;
        padding: 40px 48px;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(14px);
        border-radius: 28px;
        box-shadow: 0 28px 60px rgba(96,108,56,0.25);
        position: relative;
        overflow: hidden;
    }

    .wrapper::before {
        content: '';
        position: absolute;
        top: -120px;
        right: -120px;
        width: 240px;
        height: 240px;
        background: radial-gradient(circle, #bc6c25 0%, transparent 60%);
        opacity: 0.25;
    }

    h2 {
        font-family: 'Playfair Display', serif;
        font-size: 34px;
        color: #606c38;
        margin: 0 0 10px;
        position: relative;
        z-index: 1;
    }

    .subtitle {
        font-size: 15px;
        color: #283618;
        margin-bottom: 32px;
        max-width: 600px;
        position: relative;
        z-index: 1;
    }

    .section-title {
        margin-top: 36px;
        margin-bottom: 16px;
        font-size: 18px;
        font-weight: 600;
        color: #bc6c25;
        border-bottom: 2px solid rgba(188,108,37,0.2);
        padding-bottom: 6px;
        position: relative;
        z-index: 1;
    }

    .form-group {
        margin-bottom: 22px;
        position: relative;
        z-index: 1;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
        font-weight: 600;
        color: #606c38;
    }

    input {
        width: 100%;
        padding: 14px 18px;
        border-radius: 18px;
        border: 1px solid rgba(96,108,56,0.3);
        background: rgba(255, 255, 255, 0.95);
        font-size: 14px;
        transition: 0.25s ease;
        box-shadow: inset 0 2px 4px rgba(96,108,56,0.08);
    }

    input:focus {
        outline: none;
        border-color: #bc6c25;
        box-shadow: 0 0 0 4px rgba(188,108,37,0.15);
    }

    .actions {
        margin-top: 34px;
        display: flex;
        gap: 14px;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .btn-primary {
        background: linear-gradient(135deg, #606c38, #283618);
        padding: 14px 28px;
        border-radius: 20px;
        border: none;
        color: #fefae0;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 10px 28px rgba(96,108,56,0.35);
        transition: 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 32px rgba(96,108,56,0.45);
    }

    .btn-secondary {
        background: #fefae0;
        padding: 14px 28px;
        border-radius: 20px;
        border: 1px solid #bc6c25;
        color: #bc6c25;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.25s ease;
    }

    .btn-secondary:hover {
        background: #bc6c25;
        color: #fefae0;
    }

    .alert {
        padding: 14px 18px;
        background: #fefae0;
        border-left: 4px solid #bc6c25;
        border-radius: 14px;
        margin-bottom: 24px;
        color: #283618;
        box-shadow: 0 6px 18px rgba(96,108,56,0.1);
        position: relative;
        z-index: 1;
    }

    .alert ul {
        margin: 0 0 0 16px;
    }

    @media(max-width:720px){
        .wrapper {
            padding: 28px 24px;
        }
    }
</style>

<div class="wrapper">
    <h2>Add Student</h2>
    <div class="subtitle">
        Enter student details below. This interface uses a warm, creative, and soft-glass palette suitable for an art academy.
    </div>

    @if ($errors->any())
        <div class="alert">
            <ul>
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.students.store') }}" method="POST">
        @csrf

        <div class="section-title">Personal Information</div>

        <div class="form-group">
            <label>Full name</label>
            <input type="text" name="full_name" value="{{ old('full_name') }}" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" name="dob" value="{{ old('dob') }}">
        </div>

        <div class="section-title">Academic Details</div>

        <div class="form-group">
            <label>Student ID</label>
            <input type="text" name="student_id" value="{{ old('student_id') }}" required>
        </div>

        <div class="form-group">
            <label>Course</label>
            <input type="text" name="course" value="{{ old('course') }}">
        </div>

        <div class="section-title">Contact</div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </div>

        <div class="actions">
            <button class="btn-primary" type="submit">Create Student</button>
            <a href="{{ route('admin.students.index') }}" class="btn-secondary">Back</a>
        </div>
    </form>
</div>

@endsection

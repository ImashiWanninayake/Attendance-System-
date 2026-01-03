@extends('layouts.app')

@section('content')

<style>
:root {
    --dark-green: #283618;
    --olive-green: #606c38;
    --cream: #fefae0;
    --mustard: #dda15e;
    --burnt-orange: #bc6c25;
    --soft-ink: #222;
    --muted-ink: #555;
    --card-bg: #fefae0;
    --edge: rgba(0,0,0,0.08);
}

body {
    background: linear-gradient(180deg, var(--cream), #fff8e6);
    
    color: var(--soft-ink);
}

.container {
    max-width: 700px;
    margin: 32px auto;
    padding: 20px;
}

.card {
    background: var(--card-bg);
    border-radius: 16px;
    padding: 28px;
    border: 1px solid var(--edge);
    box-shadow: 0 10px 28px rgba(0,0,0,0.06);
}

h2 {
    font-size: 26px;
    color: var(--olive-green);
    margin-bottom: 24px;
}

.form-label {
    font-weight: 600;
    color: var(--dark-green);
}

input.form-control {
    width: 100%;
    padding: 10px 14px;
    border-radius: 8px;
    border: 1px solid var(--edge);
    font-size: 14px;
    margin-top: 6px;
    margin-bottom: 16px;
}

.btn-primary {
    background: var(--mustard);
    color: #fff;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 14px;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}
.btn-primary:hover {
    background: var(--burnt-orange);
}

.btn-link {
    background: transparent;
    color: var(--dark-green);
    margin-left: 12px;
    text-decoration: underline;
    font-size: 14px;
}
</style>

<div class="container mt-4">
    <div class="card">
        <h2>Create Attendance Session for {{ $course->title }}</h2>

        <form method="POST" action="{{ route('lecturer.courses.attendance.sessions.store', $course->id) }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Session Name</label>
                <input type="text" name="name" class="form-control" required maxlength="255" placeholder="e.g. Week 5 - Intro to X">
            </div>
            <button class="btn btn-primary">Create Session</button>
            <a href="{{ route('lecturer.courses.attendance', $course->id) }}" class="btn btn-link">Back</a>
        </form>
    </div>
</div>

@endsection

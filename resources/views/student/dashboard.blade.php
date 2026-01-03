@extends('layouts.app')

@section('content')

<style>
:root {
    --green-dark: #283618;
    --green-mid: #606c38;
    --cream: #fefae0;
    --orange-light: #dda15e;
    --orange-dark: #bc6c25;
    --text-dark: #1a1a1a;
    --text-muted: #555;
    --card-bg: #fff9f0;
    --edge: rgba(0,0,0,0.05);
}

body {
    background: var(--cream);
    font-family: "Georgia", serif;
    color: var(--text-dark);
}

.container {
    max-width: 1000px;
    margin: 32px auto;
    padding: 20px;
}

h2 {
    font-size: 28px;
    color: var(--green-mid);
    margin-bottom: 24px;
}

h4 {
    font-size: 20px;
    color: var(--green-dark);
    margin-bottom: 16px;
    margin-top: 32px;
}

/* Cards for enrolled courses */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 16px;
    margin-top: 12px;
}

.card {
    background: var(--card-bg);
    border-radius: 14px;
    padding: 16px;
    border: 1px solid var(--edge);
    box-shadow: 0 6px 20px rgba(0,0,0,0.04);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
}

.card-title {
    font-weight: bold;
    font-size: 16px;
    color: var(--orange-dark);
    margin-bottom: 6px;
}

.card-sub {
    font-size: 13px;
    color: var(--text-muted);
    margin-bottom: 12px;
}

/* Buttons */
.btn {
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 13px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: 0.2s ease;
}

.btn-info { background: var(--green-mid); color:#fff; }
.btn-info:hover { background: var(--green-dark); }

.btn-warning { background: var(--orange-light); color:#fff; }
.btn-warning:hover { background: var(--orange-dark); }

.btn-primary { background: var(--green-mid); color:#fff; }
.btn-primary:hover { background: var(--green-dark); }

.btn-link { background: transparent; color: var(--green-dark); padding: 0; font-size: 14px; text-decoration: underline; }

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 12px;
    background: var(--card-bg);
    border-radius: 12px;
    overflow: hidden;
}

.table th, .table td {
    padding: 12px 10px;
    text-align: left;
    border-bottom: 1px solid var(--edge);
    font-size: 14px;
}

.table th {
    background: var(--cream);
    color: var(--green-dark);
    font-weight: 600;
}

.table tr:hover {
    background: #fef6e8;
}

.small-muted {
    font-size: 13px;
    color: var(--text-muted);
}

@media (max-width:768px) {
    .cards {
        grid-template-columns: 1fr;
    }
    .card .actions {
        flex-direction: column;
        gap: 6px;
    }
}
</style>

<div class="container">
    <h2>Student Dashboard</h2>

    <h4>Your Enrolled Courses</h4>
    @php $enrolled = Auth::user()->student->courses ?? collect(); @endphp
    @if($enrolled->isEmpty())
        <p class="small-muted">You are not enrolled in any courses yet.</p>
    @else
        <div class="cards">
            @foreach($enrolled as $c)
            <div class="card">
                <div class="card-title">{{ $c->title }}</div>
                <div class="card-sub">{{ $c->notes->count() ? $c->notes->count().' notes available' : 'No notes yet' }}</div>
                <div class="actions" style="display:flex; gap:6px;">
                    <a href="{{ route('courses.show', $c->id) }}" class="btn btn-info">Details</a>
                    <a href="{{ route('student.courses.attendance', $c->id) }}" class="btn btn-warning">Attendance</a>
                </div>
            </div>
            @endforeach
        </div>
    @endif

    <h4>All Courses (Request to join)</h4>
    @php $all = \App\Models\Course::with('lecturer')->get(); @endphp
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Lecturer</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($all as $c)
            <tr>
                <td>{{ $c->title }}</td>
                <td>{{ $c->lecturer->full_name ?? '-' }}</td>
                <td>
                    <form method="POST" action="{{ route('courses.request', $c->id) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm">Request</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Your Requests</h4>
    <a href="{{ route('my.requests') }}" class="btn btn-link">View my requests</a>
</div>

@endsection

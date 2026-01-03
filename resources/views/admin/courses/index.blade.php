@extends('layouts.app')

@section('content')

<style>
    body {
        background: #fefae0;
        
        color: #283618;
    }

    .container {
        max-width: 1200px;
        margin: 36px auto;
        padding: 22px;
    }

    h2, h4 {
        color: #606c38;
        margin-bottom: 16px;
    }

    .alert {
        padding: 12px 14px;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 16px;
    }

    .alert-success {
        background: #fefae0;
        border-left: 4px solid #606c38;
        color: #283618;
    }

    .alert-warning {
        background: #fefae0;
        border-left: 4px solid #dda15e;
        color: #283618;
    }

    .btn {
        border-radius: 10px;
        padding: 6px 12px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .btn-primary { background: #dda15e; color: #fefae0; }
    .btn-primary:hover { background: #bc6c25; }

    .btn-info { background: #606c38; color: #fefae0; }
    .btn-info:hover { background: #283618; }

    .btn-warning { background: #dda15e; color: #fefae0; }
    .btn-warning:hover { background: #bc6c25; }

    .btn-danger { background: #bc6c25; color: #fefae0; }
    .btn-danger:hover { background: #dda15e; }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fefae0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 12px 28px rgba(0,0,0,0.05);
    }

    thead th {
        background: #606c38;
        color: #fefae0;
        font-weight: 600;
        text-align: left;
        padding: 12px 16px;
    }

    tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid rgba(0,0,0,0.06);
        color: #283618;
    }

    tbody tr:hover {
        background: #fefae0;
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        transform: translateY(-2px);
        transition: 0.15s ease;
    }

    form { display:inline-block; }

    @media (max-width: 720px) {
        table, thead, tbody, th, td, tr { display: block; }
        thead tr { display: none; }
        tbody td { display: flex; justify-content: space-between; padding: 10px; }
        tbody td:before { content: attr(data-label); font-weight: 600; color: #606c38; }
    }
</style>

<div class="container">
    <h2>Courses</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">Create Course</a>
    </div>

    <h4>All Courses</h4>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Title</th>
                <th>Lecturer</th>
                <th>Students</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($courses as $course)
            <tr>
                <td data-label="ID">{{ $course->id }}</td>
                <td data-label="Code">{{ $course->code ?? '-' }}</td>
                <td data-label="Title">{{ $course->title }}</td>
                <td data-label="Lecturer">{{ $course->lecturer->full_name ?? '-' }}</td>
                <td data-label="Students">{{ $course->students->count() }}</td>
                <td data-label="Actions">
                    <a href="{{ route('admin.courses.show', $course->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('Delete this course?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <h4 class="mt-5">Pending Course Requests</h4>
    @if($requests->isEmpty())
        <p>No pending requests.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Requester</th>
                    <th>Type</th>
                    <th>Course</th>
                    <th>Message</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests as $r)
                <tr>
                    <td data-label="#"> {{ $r->id }} </td>
                    <td data-label="Requester"> {{ $r->requester->full_name ?? $r->requester->name ?? 'N/A' }} </td>
                    <td data-label="Type"> {{ class_basename($r->requester_type) }} </td>
                    <td data-label="Course"> {{ $r->course->title }} </td>
                    <td data-label="Message"> {{ $r->message ?? '-' }} </td>
                    <td data-label="Action">
                        <form method="POST" action="{{ route('admin.course_requests.approve', $r->id) }}">
                            @csrf
                            <button class="btn btn-info btn-sm">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('admin.course_requests.reject', $r->id) }}">
                            @csrf
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection

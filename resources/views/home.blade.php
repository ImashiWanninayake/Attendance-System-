@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm p-4">
        <h1 class="mb-4 text-center">Mizuho Art Academy ? Admin Dashboard</h1>
        <p class="text-center mb-4">
            Welcome, <strong>{{ Auth::user()->name }}</strong>! You are logged in as <strong>Admin</strong>.
        </p>

        <div class="text-center">
            <a href="{{ route('admin.students.index') }}" class="btn btn-primary m-2">
                Manage Students
            </a>
            <a href="{{ route('admin.lecturers.index') }}" class="btn btn-success m-2">
                Manage Lecturers
            </a>
            <a href="{{ route('logout') }}" 
               class="btn btn-danger m-2"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               Logout
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>
</div>
@endsection

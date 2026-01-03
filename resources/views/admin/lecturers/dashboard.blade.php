@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card p-4">
        <h2>Lecturer Dashboard</h2>
        <p>Welcome, <strong>{{ Auth::user()->name }}</strong> — role: <em>Lecturer</em>.</p>

        <p>
            <!-- add lecturer-specific links here -->
            <a href="#" class="btn btn-primary">My Profile</a>
            <a href="#" class="btn btn-secondary">My Classes</a>
            <a href="{{ route('logout') }}" class="btn btn-danger"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               Logout
            </a>
            <a href="{{ route('courses.show', $c->id) }}" class="btn btn-sm btn-info">Open Course Page</a>

        </p>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </div>
</div>
@endsection

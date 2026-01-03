@extends('layouts.app')
@section('content')

<style>
    body {
        background: #fefae0;
        
    }

    .admin-wrapper {
        max-width: 1000px;
        margin: 60px auto;
        padding: 45px;
        background: #fefae0;
        border-radius: 28px;
        box-shadow: 0 25px 45px rgba(96,108,56,0.35);
        position: relative;
        overflow: hidden;
        border-left: 8px solid #bc6c25;
    }

    

    .admin-title {
        font-family: 'Playfair Display', serif;
        text-align: center;
        font-size: 34px;
        color: #283618;
        margin-bottom: 6px;
        letter-spacing: 0.6px;
    }

    .admin-subtitle {
        text-align: center;
        font-size: 16px;
        color: #606c38;
        margin-bottom: 30px;
    }

    .admin-info {
        text-align: center;
        font-size: 18px;
        color: #283618;
        margin-bottom: 45px;
    }

    .dashboard-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 25px;
        padding: 0 10px;
    }

    .action-card {
        background: linear-gradient(135deg, #dda15e, #bc6c25);
        border-radius: 18px;
        padding: 30px 20px;
        text-align: center;
        transition: all 0.35s ease;
        box-shadow: 0 10px 25px rgba(96,108,56,0.25);
        color: #fefae0;
    }

    .action-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 18px 35px rgba(96,108,56,0.45);
    }

    .action-card i {
        font-size: 34px;
        margin-bottom: 12px;
        color: #fefae0;
    }

    .action-card a {
        display: block;
        margin-top: 12px;
        text-decoration: none;
        font-weight: 600;
        color: #fefae0;
        font-size: 17px;
        letter-spacing: 0.3px;
        transition: color 0.3s ease;
    }

    .action-card a:hover {
        color: #283618;
    }

    .logout-btn {
        margin-top: 45px;
        text-align: center;
    }

    .logout-btn a {
        background: linear-gradient(135deg, #606c38, #283618);
        color: #fefae0;
        padding: 14px 35px;
        border-radius: 14px;
        text-decoration: none;
        font-weight: 500;
        font-size: 16px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: inline-block;
    }

    .logout-btn a:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(96,108,56,0.45);
    }
</style>

<div class="admin-wrapper">
    <h1 class="admin-title">Mizuho Art Academy</h1>
    <p class="admin-subtitle">Admin Dashboard</p>

    <div class="admin-info">
        Welcome, <strong>{{ Auth::user()->name }}</strong>! You are logged in as <strong>Admin</strong>.
    </div>

    <div class="dashboard-actions">
        <div class="action-card">
            <i class="fas fa-user-graduate"></i>
            <a href="{{ route('admin.students.index') }}">Manage Students</a>
        </div>

        <div class="action-card">
            <i class="fas fa-chalkboard-teacher"></i>
            <a href="{{ route('admin.lecturers.index') }}">Manage Lecturers</a>
        </div>

        <div class="action-card">
            <i class="fas fa-palette"></i>
            <a href="{{ route('admin.courses.index') }}">Manage Courses</a>
        </div>
    </div>

    <div class="logout-btn">
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
        </a>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection

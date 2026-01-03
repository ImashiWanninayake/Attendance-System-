@extends('layouts.app')

@section('content')

<style>
    body{
        background:#fefae0;
        
        color:#283618;
        margin:0;
        padding:0;
    }

    .form-wrapper{
        max-width:820px;
        margin:38px auto;
        background:#fefae0;
        padding:32px 36px;
        border-radius:16px;
        box-shadow:0 14px 36px rgba(0,0,0,0.05);
    }

    h2{
        margin:0 0 8px 0;
        font-size:28px;
        color:#606c38;
    }

    .subtitle{
        margin:0 0 22px 0;
        color:#283618;
        font-family:system-ui,Segoe UI,Roboto,Arial;
        font-size:14px;
    }

    .alert {
        padding:12px 14px;
        background:#fef0e0;
        border-left:4px solid #bc6c25;
        border-radius:8px;
        margin-bottom:18px;
        color:#bc6c25;
        font-size:14px;
    }
    .alert ul{ margin:0 0 0 16px; padding:0; }

    .grid {
        display:grid;
        grid-template-columns: 1fr 1fr;
        gap:16px;
    }

    .form-group{
        margin-bottom:16px;
    }

    label{
        display:block;
        margin-bottom:6px;
        font-size:15px;
        color:#606c38;
        font-weight:600;
    }

    input[type="text"],
    input[type="email"],
    input[type="tel"]{
        width:100%;
        padding:10px 12px;
        border-radius:10px;
        border:1px solid #dda15e;
        background:#fff;
        font-size:14px;
        font-family:system-ui,Segoe UI,Roboto,Arial;
        transition:box-shadow .15s ease, border .15s ease;
    }
    input:focus{
        outline:none;
        border-color:#606c38;
        box-shadow:0 0 0 3px rgba(96,108,56,0.15);
    }

    .full-row { grid-column: 1 / -1; }

    .actions {
        margin-top:22px;
        display:flex;
        gap:12px;
        align-items:center;
    }

    .btn-primary{
        background:#dda15e;
        color:#fefae0;
        padding:10px 18px;
        border-radius:12px;
        border:none;
        font-size:14px;
        font-weight:600;
        box-shadow:0 8px 20px rgba(221,161,94,0.2);
        cursor:pointer;
    }

    .btn-primary:hover{
        transform:translateY(-2px);
        box-shadow:0 12px 28px rgba(221,161,94,0.25);
    }

    .btn-secondary{
        background:#fefae0;
        color:#606c38;
        padding:10px 18px;
        border-radius:12px;
        border:1px solid #606c38;
        text-decoration:none;
        font-size:14px;
        font-weight:600;
        transition:0.2s ease;
    }

    .btn-secondary:hover{
        background:#606c38;
        color:#fefae0;
    }

    .help {
        font-size:13px;
        color:#283618;
        margin-top:6px;
    }

    @media (max-width:720px){
        .grid{ grid-template-columns: 1fr; }
        .form-wrapper{ padding:20px; margin:20px; }
    }
</style>

<div class="form-wrapper">

    <h2>Add Lecturer</h2>
    <div class="subtitle">Register a new lecturer for the academy. Uses the same earthy, modern palette as other pages.</div>

    @if ($errors->any())
      <div class="alert">
        <ul>
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('admin.lecturers.store') }}" method="POST">
        @csrf

        <div class="grid">
            <div class="form-group full-row">
                <label for="full_name">Full name</label>
                <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="lecturer_id">Lecturer ID</label>
                <input id="lecturer_id" type="text" name="lecturer_id" value="{{ old('lecturer_id') }}" required>
            </div>

            <div class="form-group">
                <label for="department">Department</label>
                <input id="department" type="text" name="department" value="{{ old('department') }}">
                <div class="help">e.g., Painting, Graphic Design, Art History</div>
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}">
            </div>

            <div class="form-group full-row">
                <label for="bio">Short bio (optional)</label>
                <input id="bio" type="text" name="bio" value="{{ old('bio') }}" placeholder="A few words about the lecturer">
                <div class="help">This will appear on lecturer profiles; keep it concise.</div>
            </div>
        </div>

        <div class="actions">
            <button class="btn-primary" type="submit">Create Lecturer</button>
            <a href="{{ route('admin.lecturers.index') }}" class="btn-secondary">Back</a>
        </div>
    </form>
</div>

@endsection

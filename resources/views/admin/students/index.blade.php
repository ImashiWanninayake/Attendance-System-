@extends('layouts.app')

@section('content')

<style>
    body {
        background: #fefae0;
        
        color: #283618;
    }

    .page-wrap {
        max-width: 1200px;
        margin: 50px auto;
        padding: 30px;
    }

    .panel {
        background: #fefae0;
        border-radius: 30px;
        padding: 35px;
        position: relative;
        overflow: hidden;
        border-top: 6px solid #bc6c25;
        box-shadow: 0 20px 50px rgba(96,108,56,0.25);
    }

    .panel::before, .panel::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .panel::before {
        width: 220px;
        height: 220px;
        background: rgba(221,161,94,0.15);
        top: -60px;
        right: -60px;
    }

    .panel::after {
        width: 140px;
        height: 140px;
        background: rgba(188,108,37,0.2);
        bottom: -40px;
        left: -40px;
    }

    .panel-head {
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:30px;
    }

    .title {
        font-family:'Playfair Display', serif;
        font-size:32px;
        color:#283618;
        margin:0;
        text-shadow: 1px 1px 2px rgba(96,108,56,0.2);
    }

    .subtitle {
        font-size:15px;
        color:#606c38;
        margin-top:5px;
        max-width:520px;
    }

    .controls {
        display:flex;
        gap:14px;
        align-items:center;
    }

    .search {
        display:flex;
        align-items:center;
        gap:8px;
        background:#fefae0;
        border-radius:16px;
        padding:10px 14px;
        border:2px solid #dda15e;
        box-shadow: inset 0 2px 5px rgba(96,108,56,0.1);
    }

    .search input {
        border:none;
        outline:none;
        background:none;
        width:200px;
        font-size:14px;
        color:#283618;
    }

    .btn-add {
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:10px 20px;
        background: linear-gradient(135deg, #dda15e, #bc6c25);
        color:#fefae0;
        border-radius:18px;
        text-decoration:none;
        font-size:14px;
        font-weight:600;
        transition:.3s ease;
        box-shadow: 0 5px 15px rgba(96,108,56,0.25);
    }

    .btn-add:hover {
        transform:translateY(-3px);
        box-shadow:0 10px 25px rgba(96,108,56,.35);
    }

    .table-wrap {
        margin-top:25px;
        border-radius:20px;
        overflow:hidden;
        background: #fefae0;
        box-shadow: 0 10px 25px rgba(96,108,56,0.1);
    }

    table.styled {
        width:100%;
        border-collapse:collapse;
        font-size:14px;
    }

    thead th {
        background: linear-gradient(180deg, #dda15e, #bc6c25);
        padding:16px;
        color:#fefae0;
        font-weight:600;
        text-align:left;
        position:sticky;
        top:0;
    }

    tbody tr {
        transition:.3s ease;
        cursor:pointer;
    }

    tbody tr:hover {
        background: rgba(221,161,94,0.1);
        transform:scale(1.015);
    }

    tbody td {
        padding:15px 16px;
        border-bottom:1px solid rgba(96,108,56,0.1);
        vertical-align:middle;
        color:#283618;
    }

    .avatar {
        width:44px;
        height:44px;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
        background:linear-gradient(135deg,#606c38,#283618);
        color:#fefae0;
        font-weight:700;
        margin-right:12px;
        font-family:'Playfair Display', serif;
        box-shadow: 0 2px 6px rgba(96,108,56,0.25);
    }

    .name-col {
        display:flex;
        align-items:center;
    }

    .meta {
        font-size:12px;
        color:#606c38;
    }

    .badge {
        padding:6px 12px;
        border-radius:999px;
        background: #bc6c25;
        color:#fefae0;
        font-size:12px;
        font-weight:500;
    }

    .actions {
        display:flex;
        gap:8px;
        justify-content:flex-end;
    }

    .action-btn {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:8px 12px;
        border-radius:12px;
        font-size:13px;
        color:#fefae0;
        text-decoration:none;
        border:none;
        cursor:pointer;
        transition:opacity 0.3s ease;
    }

    .edit { background:#606c38; }
    .view { background:#283618; }
    .delete { background:#bc6c25; }

    .action-btn:hover { opacity:.85; }

    .pager {
        margin-top:20px;
        display:flex;
        justify-content:flex-end;
    }

    .brand-corner {
        position:absolute;
        bottom:20px;
        right:30px;
        font-size:11px;
        color: rgba(96,108,56,.15);
        letter-spacing:2px;
        pointer-events:none;
    }

    .alert {
        background: rgba(221,161,94,0.1);
        border-left:4px solid #bc6c25;
        padding:12px 16px;
        border-radius:12px;
        margin-bottom:14px;
        color:#283618;
        position:relative;
        z-index:1;
    }

    @media(max-width:820px){
        .search input { width:120px; }
        thead th:nth-child(3), thead th:nth-child(4),
        tbody td:nth-child(3), tbody td:nth-child(4) { display:none; }
    }
</style>

<div class="page-wrap">
    <div class="panel">
        <div class="brand-corner">MIZUHO • ART ACADEMY</div>

        <div class="panel-head">
            <div>
                <h1 class="title">Student Database</h1>
                <div class="subtitle">
                    Manage student profiles, courses and academic records — curated for a creative institution.
                </div>
            </div>

            <div class="controls">
                <div class="search">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <circle cx="11" cy="11" r="6" stroke="#606c38" stroke-width="2"/>
                        <path d="M21 21l-4.35-4.35" stroke="#606c38" stroke-width="2"/>
                    </svg>
                    <input id="searchInput" type="text" placeholder="Search students">
                </div>

                <a href="{{ route('admin.students.create') }}" class="btn-add">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none">
                        <path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2"/>
                    </svg>
                    Add Student
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="table-wrap">
            <table class="styled" id="studentsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Student ID</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $s)
                    <tr data-name="{{ strtolower($s->full_name) }}" data-id="{{ strtolower($s->student_id) }}" data-email="{{ strtolower($s->user->email ?? '') }}">
                        <td>{{ $s->id }}</td>
                        <td>
                            <div class="name-col">
                                <div class="avatar">{{ strtoupper(substr($s->full_name,0,2)) }}</div>
                                <div>
                                    <strong>{{ $s->full_name }}</strong>
                                    <div class="meta">{{ $s->user->email ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $s->student_id }}</td>
                        <td>{{ $s->user->email ?? '-' }}</td>
                        <td><span class="badge">{{ $s->course }}</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.students.edit',$s->id) }}" class="action-btn edit">Edit</a>
                                <a href="{{ route('admin.students.show',$s->id) }}" class="action-btn view">View</a>
                                <form action="{{ route('admin.students.destroy',$s->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="action-btn delete" onclick="return confirm('Delete this student?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pager">
            {{ $students->links() }}
        </div>
    </div>
</div>

<script>
    (function(){
        const input=document.getElementById('searchInput');
        const rows=[...document.querySelectorAll('#studentsTable tbody tr')];
        input.addEventListener('input',()=>{
            const q=input.value.toLowerCase();
            rows.forEach(r=>{
                r.style.display=(r.dataset.name.includes(q)||r.dataset.id.includes(q)||r.dataset.email.includes(q))?'':'none';
            });
        });
    })();
</script>

@endsection

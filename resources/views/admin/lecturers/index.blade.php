@extends('layouts.app')

@section('content')

<style>
    body {
        background: #fefae0;
     
        color: #283618;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 1100px;
        margin: 40px auto;
        padding: 20px;
    }

    .panel {
        background: #fefae0;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        position: relative;
        overflow: hidden;
    }

    .panel-head {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        align-items: center;
        margin-bottom: 20px;
    }

    .title {
        font-size: 28px;
        font-weight: 700;
        color: #606c38;
        margin: 0;
    }

    .subtitle {
        font-size: 14px;
        color: #283618;
        margin-top: 4px;
    }

    .controls {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
    }

    .search {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #fefae0;
        border: 1px solid #dda15e;
        border-radius: 12px;
        padding: 8px 12px;
        flex: 1;
        max-width: 250px;
    }

    .search input {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
        font-size: 14px;
        color: #283618;
    }

    .btn {
        padding: 8px 14px;
        border-radius: 12px;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.25s ease;
        border: none;
    }

    .btn-add {
        background: #dda15e;
        color: #fefae0;
        font-weight: 600;
        box-shadow: 0 6px 18px rgba(221,161,94,0.2);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(221,161,94,0.3);
    }

    .btn-export {
        background: #fefae0;
        border: 1px solid #606c38;
        color: #606c38;
    }

    .btn-export:hover {
        background: #606c38;
        color: #fefae0;
    }

    .table-wrap {
        margin-top: 16px;
        overflow: hidden;
        border-radius: 16px;
        border: 1px solid #dda15e;
    }

    table.styled {
        width: 100%;
        border-collapse: collapse;
    }

    thead th {
        position: sticky;
        top: 0;
        background: #fefae0;
        padding: 14px 16px;
        text-align: left;
        font-size: 14px;
        font-weight: 600;
        color: #606c38;
        border-bottom: 1px solid #dda15e;
    }

    tbody tr {
        transition: all 0.2s ease;
        background: #fefae0;
    }

    tbody tr:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.06);
    }

    tbody td {
        padding: 12px 16px;
        font-size: 14px;
        color: #283618;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        vertical-align: middle;
    }

    .avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #606c38;
        color: #fefae0;
        font-weight: 700;
        margin-right: 12px;
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .name-col {
        display: flex;
        align-items: center;
        min-width: 0;
    }

    .name-title {
        font-weight: 600;
        color: #283618;
    }

    .name-sub {
        font-size: 13px;
        color: #606c38;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .actions {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
        flex-wrap: wrap;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 10px;
        border-radius: 10px;
        font-size: 13px;
        color: #fff;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: 0.2s ease;
    }

    .edit { background: #dda15e; }
    .view { background: #606c38; }
    .delete { background: #bc6c25; }

    .action-btn:hover { opacity: 0.9; }

    .alert {
        padding: 10px 14px;
        background: #fefae0;
        border-left: 4px solid #606c38;
        color: #283618;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .pager {
        margin-top: 14px;
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 900px) {
        .search input { width: 140px; }
        thead th:nth-child(4), thead th:nth-child(5) { display: none; }
        tbody td:nth-child(4), tbody td:nth-child(5) { display: none; }
    }

    @media (max-width: 560px) {
        .controls { flex-direction: column; align-items: stretch; gap: 6px; }
        .search input { width: 100%; }
        .actions { justify-content: flex-start; gap: 6px; flex-wrap: wrap; }
        thead th:nth-child(3), thead th:nth-child(4), thead th:nth-child(5) { display: none; }
        tbody td:nth-child(3), tbody td:nth-child(4), tbody td:nth-child(5) { display: none; }
    }
</style>

<div class="container">
    <div class="panel">
        <div class="panel-head">
            <div>
                <h2 class="title">Lecturers</h2>
                <div class="subtitle">Manage lecturers — clean, academy-styled interface.</div>
            </div>

            <div class="controls">
                <div class="search">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#283618" stroke-width="2">
                        <circle cx="11" cy="11" r="6"/>
                        <path d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input id="lectSearch" type="text" placeholder="Search name, id or email">
                </div>

                <a href="{{ route('admin.lecturers.create') }}" class="btn btn-add">Add Lecturer</a>
                
            </div>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="table-wrap">
            <table class="styled" id="lecturersTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Lecturer ID</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lecturers as $l)
                    <tr data-name="{{ strtolower($l->full_name) }}" data-id="{{ strtolower($l->lecturer_id) }}" data-email="{{ strtolower($l->user->email ?? '') }}">
                        <td>{{ $l->id }}</td>
                        <td>
                            <div class="name-col">
                                <div class="avatar">{{ strtoupper(substr($l->full_name,0,2)) }}</div>
                                <div>
                                    <div class="name-title">{{ $l->full_name }}</div>
                                    <div class="name-sub">{{ $l->user->email ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $l->lecturer_id }}</td>
                        <td>{{ $l->user->email ?? '-' }}</td>
                        <td>{{ $l->department ?? '-' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.lecturers.edit', $l->id) }}" class="action-btn edit">Edit</a>
                                <a href="{{ route('admin.lecturers.show', $l->id) }}" class="action-btn view">View</a>
                                <form action="{{ route('admin.lecturers.destroy', $l->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="action-btn delete" onclick="return confirm('Delete this lecturer?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pager">{{ $lecturers->links() }}</div>
    </div>
</div>

<script>
(function(){
    const input = document.getElementById('lectSearch');
    const rows = Array.from(document.querySelectorAll('#lecturersTable tbody tr'));
    input.addEventListener('input',()=> {
        const q = input.value.toLowerCase();
        rows.forEach(r=>{
            r.style.display = (r.dataset.name.includes(q) || r.dataset.id.includes(q) || r.dataset.email.includes(q))?'':'none';
        });
    });
})();
</script>

@endsection

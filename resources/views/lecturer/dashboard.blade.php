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

/* Page background */
body { background: linear-gradient(180deg, var(--cream), #f9f7f0);  color: var(--text-dark); }
.container { max-width: 1100px; margin:32px auto; padding:20px; }

/* Headings */
h2 { color: var(--green-mid); font-size:28px; margin-bottom:16px; }
h4 { color: var(--green-dark); font-size:20px; margin-top:24px; margin-bottom:12px; }

/* Cards */
.card { background: var(--card-bg); border-radius:14px; padding:16px; margin-bottom:16px; border:1px solid var(--edge); box-shadow:0 8px 24px rgba(0,0,0,0.04); }
.card .actions { display:flex; gap:8px; justify-content:flex-end; margin-bottom:6px; }
.card small { color: var(--text-muted); }

/* Buttons */
.btn { padding:6px 12px; border-radius:8px; font-size:14px; border:none; cursor:pointer; text-decoration:none; transition:0.15s; }
.btn-info { background: var(--green-dark); color:#fff; }
.btn-info:hover { background: var(--green-mid); }
.btn-warning { background: var(--orange-light); color:#fff; }
.btn-warning:hover { background: var(--orange-dark); }
.btn-success { background: var(--green-mid); color:#fff; }
.btn-success:hover { background: var(--green-dark); }
.btn-link { background:transparent; color: var(--green-dark); padding:0; font-size:14px; }
.request-btn { background: var(--orange-light); color:#fff; border-radius:8px; padding:6px 12px; border:none; font-size:14px; cursor:pointer; }
.request-btn:hover { background: var(--orange-dark); }

/* Forms */
form .row { display:flex; gap:8px; flex-wrap:wrap; margin-top:8px; }
form .row .col { flex:1; min-width:120px; }
form input[type="text"], form input[type="file"] { width:100%; padding:6px 10px; border-radius:8px; border:1px solid var(--edge); font-size:14px; }

/* Table */
.table { width:100%; border-collapse:collapse; margin-top:12px; }
.table th, .table td { padding:12px 10px; text-align:left; border-bottom:1px solid var(--edge); font-size:14px; }
.table th { background: var(--cream); color: var(--green-dark); font-weight:600; }
.table tr:hover { background: #f9f7f6; }

/* Responsive adjustments */
@media(max-width:768px){
    .card .actions { flex-direction:column; gap:6px; }
    form .row { flex-direction:column; }
}
</style>

<div class="container">
    <h2>Lecturer Dashboard</h2>

    <h4>Your Courses</h4>
    @php $courses = Auth::user()->lecturer->courses ?? collect(); @endphp
    @if($courses->isEmpty())
        <p class="small-muted">No assigned courses.</p>
    @else
        @foreach($courses as $c)
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <strong>{{ $c->title }}</strong>
                <div class="actions">
                    <a href="{{ route('courses.show', $c->id) }}" class="btn btn-info">Details</a>
                    <a href="{{ route('lecturer.courses.attendance', $c->id) }}" class="btn btn-warning">Attendance</a>
                </div>
            </div>
            <div style="margin-top:6px;"><small>{{ $c->students->count() }} students enrolled</small></div>

            <form method="POST" action="{{ route('courses.notes.store', $c->id) }}" enctype="multipart/form-data" class="mt-2">
                @csrf
                <div class="row">
                    <div class="col"><input type="text" name="title" placeholder="Note title" required></div>
                    <div class="col"><input type="file" name="file" required></div>
                    <div class="col"><button class="btn btn-success">Upload Note</button></div>
                </div>
            </form>
        </div>
        @endforeach
    @endif

    <h4>All Courses (Request to teach)</h4>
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
                        <button class="request-btn">Request to teach</button>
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

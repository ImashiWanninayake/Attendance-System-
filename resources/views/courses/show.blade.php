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
    
    color: var(--text-dark);
}

.container {
    max-width: 900px;
    margin: 32px auto;
    padding: 20px;
}

h2 {
    color: var(--green-mid);
    margin-bottom: 12px;
}

p {
    font-size: 15px;
    margin-bottom: 8px;
}

.card {
    background: var(--card-bg);
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 16px;
    border: 1px solid var(--edge);
    box-shadow: 0 6px 20px rgba(0,0,0,0.04);
}

input.form-control, select.form-control {
    border-radius: 8px;
    border: 1px solid var(--edge);
    padding: 8px 10px;
}

button.btn {
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 14px;
    border: none;
    cursor: pointer;
}

.btn-success { background: var(--orange-light); color:#fff; }
.btn-success:hover { background: var(--orange-dark); }

.btn-primary { background: var(--green-mid); color:#fff; }
.btn-primary:hover { background: var(--green-dark); }

.btn-secondary { background: #f3f2f1; color: var(--green-dark); border:1px solid var(--edge); }

ul.list-group {
    padding: 0;
    list-style: none;
}

ul.list-group li {
    background: var(--card-bg);
    border: 1px solid var(--edge);
    border-radius: 10px;
    padding: 12px 16px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

ul.list-group li:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

.small-muted {
    font-size: 13px;
    color: var(--text-muted);
}

.actions {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

@media(max-width:768px){
    .actions { flex-direction: column; }
}
</style>

<div class="container">
    <h2>{{ $course->title }}</h2>
    <p>{{ $course->description }}</p>
    <p><strong>Lecturer:</strong> {{ $course->lecturer->full_name ?? $course->lecturer->name ?? 'Not assigned' }}</p>

    {{-- Upload form (only for assigned lecturer/admin) --}}
    @if($isAdmin || $isLecturerAssigned)
    <div class="card">
        <h5>Upload Lecture Note</h5>
        <form action="{{ route('courses.notes.store', $course->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-2">
                <div class="col-md-6">
                    <input type="text" name="title" class="form-control" placeholder="Note title" required>
                </div>
                <div class="col-md-4">
                    <input type="file" name="file" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success w-100">Upload</button>
                </div>
            </div>
        </form>
    </div>
    @endif

    {{-- Notes list --}}
    <h4>Lecture Notes</h4>
    @if($course->notes->isEmpty())
        <p class="small-muted">No notes uploaded yet.</p>
    @else
        <ul class="list-group">
            @foreach($course->notes as $note)
            <li>
                <div>
                    <strong>{{ $note->title }}</strong>
                    <div class="small-muted">{{ $note->original_filename }}</div>
                    <div class="small-muted">Uploaded: {{ $note->created_at->diffForHumans() }}</div>
                </div>
                <div class="actions">
                    @if($isAdmin || $isLecturerAssigned || $isStudentEnrolled)
                        <a href="{{ route('notes.download', $note->id) }}" class="btn btn-primary btn-sm">Download</a>
                    @endif
                </div>
            </li>
            @endforeach
        </ul>
    @endif

    <div class="mt-3">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
    </div>
</div>

@endsection

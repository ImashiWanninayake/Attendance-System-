@extends('layouts.app')

@section('content')
<div class="container">
  <h2>{{ $course->title }}</h2>
  <p>{{ $course->description }}</p>
  <p><strong>Lecturer:</strong> {{ $course->lecturer->full_name ?? $course->lecturer->name ?? 'Not assigned' }}</p>

  {{-- Upload form (visible only to the assigned lecturer or admin) --}}
  @if($isAdmin || $isLecturerAssigned)
    <div class="card mb-4 p-3">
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

  {{-- Notes list (visible to enrolled students, assigned lecturer, admin) --}}
  <h4>Lecture Notes</h4>
  @if($course->notes->isEmpty())
    <p>No notes uploaded yet.</p>
  @else
    <ul class="list-group">
      @foreach($course->notes as $note)
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <div>
            <strong>{{ $note->title }}</strong>
            <div class="text-muted small">{{ $note->original_filename }}</div>
            <div class="text-muted small">Uploaded: {{ $note->created_at->diffForHumans() }}</div>
          </div>

          <div>
            @if($isAdmin || $isLecturerAssigned || $isStudentEnrolled)
              <a href="{{ route('notes.download', $note->id) }}" class="btn btn-primary btn-sm">Download</a>
            @endif
            @if($isAdmin || $isLecturerAssigned)
              <!-- optional: delete button (implement if you want) -->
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

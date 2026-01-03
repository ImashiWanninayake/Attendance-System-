@extends('layouts.app')
@section('content')
<div class="container">
  <h3>{{ $course->title }}</h3>
  <p>{{ $course->description }}</p>
  <h5>Notes</h5>
  @foreach($course->notes as $note)
    <div class="mb-2">
      {{ $note->title }} -
      <a href="{{ route('notes.download', $note->id) }}" class="btn btn-sm btn-primary">Download</a>
    </div>
  @endforeach
</div>
@endsection


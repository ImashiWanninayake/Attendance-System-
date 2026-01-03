@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3>My Course Requests</h3>

  @if($requests->isEmpty())
    <div class="alert alert-info">You have no course requests.</div>
  @else
    <table class="table">
      <thead>
        <tr><th>#</th><th>Course</th><th>Type</th><th>Message</th><th>Status</th></tr>
      </thead>
      <tbody>
        @foreach($requests as $r)
          <tr>
            <td>{{ $r->id }}</td>
            <td>{{ $r->course->title ?? '—' }}</td>
            <td>{{ class_basename($r->requester_type) }}</td>
            <td>{{ $r->message ?? '-' }}</td>
            <td>
              @if($r->status === 'pending') <span class="badge bg-warning">Pending</span>
              @elseif($r->status === 'approved') <span class="badge bg-success">Approved</span>
              @else <span class="badge bg-danger">Rejected</span>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif

  <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
</div>
@endsection

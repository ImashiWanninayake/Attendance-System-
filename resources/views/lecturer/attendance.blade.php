@extends('layouts.app')

@section('content')

<style>
:root {
    --dark-green: #283618;
    --olive-green: #606c38;
    --cream: #fefae0;
    --mustard: #dda15e;
    --burnt-orange: #bc6c25;
    --soft-ink: #222;
    --muted-ink: #555;
    --card-bg: #fefae0;
    --edge: rgba(0,0,0,0.08);
}

/* Body & Container */
body {
    background: linear-gradient(180deg, var(--cream), #fff8e6);
    
    color: var(--soft-ink);
}
.container {
    max-width: 950px;
    margin: 32px auto;
    padding: 20px;
}

/* Headings */
h2 { font-size: 30px; color: var(--olive-green); margin-bottom: 24px; }
h4 { font-size: 20px; color: var(--dark-green); margin-bottom: 16px; margin-top: 28px; }

/* Buttons */
.btn-primary {
    background: var(--mustard);
    color: #fff;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-block;
}
.btn-primary:hover { background: var(--burnt-orange); }

/* QR Container */
#qrContainer {
    margin-top: 20px;
    padding: 28px;
    background: var(--cream);
    border-radius: 16px;
    border: 2px solid var(--mustard);
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 260px;
    box-shadow: 0 12px 28px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}
#qrContainer.expired {
    opacity: 0.5;
    filter: grayscale(0.5);
}

/* Session Cards */
.session-card {
    background: var(--card-bg);
    border-radius: 14px;
    padding: 16px;
    margin-bottom: 16px;
    border:1px solid var(--edge);
    box-shadow: 0 6px 22px rgba(0,0,0,0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.session-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.08);
}
.session-card .card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.session-card .card-header strong {
    font-size: 16px;
    color: var(--olive-green);
}
.session-card small {
    color: var(--muted-ink);
    font-size: 13px;
}

/* Attendance Status */
.present { color: var(--olive-green); font-weight:600; }
.absent { color: #999; }

/* Table Styling (optional if needed) */
.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 16px;
}
.table th, .table td {
    padding: 12px 10px;
    border-bottom:1px solid var(--edge);
    font-size:14px;
    text-align:left;
}
.table th { background: var(--cream); color: var(--dark-green); font-weight:600; }
.table tr:hover { background: #fff3d6; }

/* Meta text under QR */
#qrMeta {
    margin-top: 12px;
    font-size: 14px;
    color: var(--muted-ink);
    text-align: center;
}

/* Responsive */
@media(max-width:768px) {
    .session-card .card-header { flex-direction: column; align-items: flex-start; gap: 6px; }
    .table th, .table td { font-size:13px; }
}
</style>

<div class="container">
    <h2>Attendance – {{ $course->title }}</h2>

    <a href="{{ route('lecturer.courses.attendance.sessions.create', $course->id) }}" class="btn-primary">Create Session</a>

    <div id="qrContainer">
        <span class="small-muted">Create a session to generate a QR code for students.</span>
    </div>
    <div id="qrMeta"></div>

    <h4>Sessions & Attendance</h4>

    @php
        $students = $students ?? ($course->students ?? collect());
        $sessions = $sessions ?? collect();
        $attendanceMap = $attendanceMap ?? [];
    @endphp

    @if($sessions->isEmpty())
        <p class="small-muted">No sessions created yet.</p>
    @else
        @foreach($sessions as $s)
            <div class="session-card">
                <div class="card-header">
                    <strong>{{ $s->name }}</strong>
                    <small>{{ optional($s->created_at)->format('Y-m-d H:i') }}</small>
                </div>
                <div style="margin-top:10px;">
                    @foreach($students as $stu)
                        @php $present = in_array($stu->id, $attendanceMap[$s->id] ?? []); @endphp
                        <div>{{ $stu->full_name ?? $stu->name }}: 
                            <span class="{{ $present ? 'present' : 'absent' }}">{{ $present ? 'Present' : 'Absent' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif
</div>

<script>
const qrContainer = document.getElementById('qrContainer');
const qrMeta = document.getElementById('qrMeta');

function startCountdown(seconds) {
    let remaining = seconds;
    qrMeta.textContent = `Expires in ${remaining}s`;
    const interval = setInterval(() => {
        remaining--;
        if(remaining <= 0){
            clearInterval(interval);
            qrMeta.textContent = 'QR expired.';
            qrContainer.classList.add('expired');
        } else {
            qrMeta.textContent = `Expires in ${remaining}s`;
        }
    }, 1000);
}
</script>

@endsection

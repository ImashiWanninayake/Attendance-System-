@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h2>Your Attendance – {{ $course->title }}</h2>

    <div class="alert alert-info">
        Attendance summary will appear here.
    </div>

    <div class="mt-3">
        <button id="scan-qr-btn" class="btn btn-primary">Scan QR</button>
    </div>

    <!-- Simple modal-like overlay for scanner -->
    <div id="scan-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); align-items:center; justify-content:center; z-index:9999;">
        <div style="width:340px; max-width:94%; background:#fff; padding:12px; border-radius:8px; margin:auto;">
            <h5 class="mb-2">Scan Attendance QR</h5>
            <div id="reader" style="width:300px; height:300px; margin:0 auto;background:#000"></div>
            <div class="d-flex align-items-center justify-content-between mt-2">
                <button id="close-scan-btn" class="btn btn-secondary">Close</button>
                <div id="scan-status" style="margin-left:10px; font-weight:600"></div>
            </div>
        </div>
    </div>

    <!-- Feedback placeholder -->
    <div id="scan-result" class="mt-3"></div>
</div>

<div class="container mt-4">
    <h4>Sessions & Attendance</h4>

    @php
        $students = $course->students()->orderBy('full_name')->get();
        $sessions = \App\Models\AttendanceSession::where('course_id', $course->id)->orderBy('created_at', 'desc')->get();
        $attendanceMap = [];
        foreach ($sessions as $session) {
            // Query by attendance_session_id to find all attendance records for this session
            // (works even if new QR codes are generated with different tokens)
            $attendanceMap[$session->id] = \DB::table('attendances')
                ->where('attendance_session_id', $session->id)
                ->pluck('student_id')
                ->toArray();
        }

        $currentUserId = auth()->user() ? auth()->user()->id : null;
    @endphp

    @if($sessions->isEmpty())
        <p class="small-muted">No sessions have been created for this course yet.</p>
    @else
        <div style="overflow:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Student</th>
                    @foreach($sessions as $s)
                        <th style="min-width:140px;">{{ $s->name }}<br><small style="color:#666">{{ optional($s->created_at)->format('Y-m-d H:i') }}</small></th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($students as $stu)
                    <tr @if($stu->user && $stu->user->id === $currentUserId) style="background:#f0fff4" @endif>
                        <td>{{ $stu->full_name ?? ($stu->name ?? 'Student') }}</td>
                        @foreach($sessions as $s)
                            @php $present = in_array($stu->id, $attendanceMap[$s->id] ?? []); @endphp
                            <td>{!! $present ? '<span style="color:green;font-weight:600">Present</span>' : '<span style="color:#999">Absent</span>' !!}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>

<!-- html5-qrcode CDN (use jsDelivr which serves correct MIME headers) -->
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.7/minified/html5-qrcode.min.js"></script>

<script>
    const scanBtn = document.getElementById('scan-qr-btn');
    const scanModal = document.getElementById('scan-modal');
    const closeScan = document.getElementById('close-scan-btn');
    const scanStatus = document.getElementById('scan-status');
    const scanResult = document.getElementById('scan-result');
    let html5QrcodeScanner = null;

    // Ensure library is loaded before attempting to open camera
    function ensureScannerLib() {
        function loadScript(src) {
            return new Promise((resolve, reject) => {
                if (typeof Html5Qrcode !== 'undefined') return resolve();
                const s = document.createElement('script');
                s.src = src;
                s.async = true;
                s.onload = () => {
                    if (typeof Html5Qrcode !== 'undefined') return resolve();
                    return reject(new Error('Loaded script but Html5Qrcode is not defined'));
                };
                s.onerror = (e) => reject(new Error('Failed to load: ' + src));
                document.head.appendChild(s);
            });
        }

        // Try CDN first, then local fallback
        return new Promise((resolve, reject) => {
            if (typeof Html5Qrcode !== 'undefined') return resolve();

            loadScript('https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.7/minified/html5-qrcode.min.js')
            .then(resolve)
            .catch(() => {
                console.warn('CDN load failed, attempting local fallback');
                // try local copy under public/js/html5-qrcode.min.js
                loadScript('/js/html5-qrcode.min.js')
                    .then(resolve)
                    .catch(err => reject(new Error('Failed to load scanner library from CDN and local fallback')));
            });

            // Overall timeout
            setTimeout(() => {
                if (typeof Html5Qrcode !== 'undefined') return resolve();
                reject(new Error('Scanner library load timed out'));
            }, 8000);
        });
    }

    scanBtn.addEventListener('click', () => {
        scanStatus.textContent = 'Preparing scanner...';
        ensureScannerLib().then(() => {
            scanModal.style.display = 'flex';
            startScanner();
        }).catch(err => {
            console.error('Scanner lib error', err);
            scanResult.innerHTML = `<div class="alert alert-danger">Scanner library failed to load: ${err.message}. Check network or CDN (try again).</div>`;
            scanStatus.textContent = 'Scanner unavailable';
        });
    });

    closeScan.addEventListener('click', () => {
        stopScanner();
        scanModal.style.display = 'none';
    });

    function startScanner() {
        scanStatus.textContent = 'Starting camera...';
        scanResult.textContent = '';
        const readerId = 'reader';
        html5QrcodeScanner = new Html5Qrcode(readerId);

        // Try to get cameras first (may require permissions). If available, try deviceId; otherwise fall back to facingMode.
        Html5Qrcode.getCameras().then(cameras => {
            let cameraId = (cameras && cameras.length) ? cameras[0].id : null;

            const startWith = cameraId || { facingMode: "environment" };
            html5QrcodeScanner.start(
                startWith,
                { fps: 10, qrbox: 250 },
                qrCodeMessage => {
                    scanStatus.textContent = 'QR detected';
                    handleScanned(qrCodeMessage);
                },
                errorMessage => {
                    // scanning frame errors (ignore) but can be logged
                    // console.debug('scan error', errorMessage);
                }
            ).then(() => {
                scanStatus.textContent = 'Scanning...';
            }).catch(err => {
                console.error('html5Qrcode start failed', err);
                // Provide helpful messages for common cases
                if (err && err.name === 'NotAllowedError') {
                    scanStatus.textContent = 'Camera permission denied. Allow camera and try again.';
                } else if (err && err.message && err.message.indexOf('Only secure origins are allowed') !== -1) {
                    scanStatus.textContent = 'Camera not allowed: insecure context. Use https or localhost.';
                } else {
                    scanStatus.textContent = 'Camera error: ' + (err.message || err);
                }
            });
        }).catch(err => {
            console.error('getCameras failed', err);
            // getCameras may fail if permissions not granted yet or insecure origin
            if (err && err.message && err.message.indexOf('Only secure origins are allowed') !== -1) {
                scanStatus.textContent = 'Camera not allowed: insecure context. Use https or localhost.';
            } else {
                scanStatus.textContent = 'Camera access error: ' + (err.message || err);
            }
        });
    }

    function stopScanner() {
        if (html5QrcodeScanner) {
            html5QrcodeScanner.stop().then(() => {
                html5QrcodeScanner.clear().catch(()=>{});
            }).catch(()=>{});
            html5QrcodeScanner = null;
        }
        scanStatus.textContent = '';
    }

    async function handleScanned(decoded) {
        // Attempt to extract token if the QR encodes a URL with ?token=...
        let token = decoded;
        try {
            const url = new URL(decoded);
            if (url.searchParams.has('token')) {
                token = url.searchParams.get('token');
            }
        } catch(e) {
            // Not a URL, assume decoded is token or plain text
        }

        scanStatus.textContent = 'Sending token...';

        try {
            const resp = await fetch("{{ route('attendance.record') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ token })
            });

            const res = await resp.json().catch(()=>({}));
            if (resp.ok && res.ok) {
                scanResult.innerHTML = '<div class="alert alert-success">Attendance recorded</div>';
                scanStatus.textContent = 'Recorded';
                // Refresh page after 2 seconds to show updated attendance
                setTimeout(() => location.reload(), 2000);
            } else {
                const msg = res.message || resp.statusText || 'Failed to record';
                scanResult.innerHTML = `<div class="alert alert-danger">${msg}</div>`;
                scanStatus.textContent = 'Failed';
            }
        } catch (err) {
            scanResult.innerHTML = `<div class="alert alert-danger">Network error: ${err}</div>`;
            scanStatus.textContent = 'Network error';
        } finally {
            stopScanner();
            setTimeout(()=> scanModal.style.display='none', 1000);
        }
    }
</script>

@endsection

@extends('layouts.app')

@section('content')

<style>
#generateQR {
    background:#8a6b46; color:#fff; border:none; padding:10px 16px; border-radius:8px; cursor:pointer;
}
#qrContainer { margin-top:18px; min-height:220px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(0,0,0,0.04); padding:16px; border-radius:10px; background:#fff; }
#qrMeta { margin-top:10px; font-size:14px; color:#666 }
</style>

<div class="container mt-4">
    <div class="card p-4">
        <h2>Session: {{ $session->name }}</h2>
        <p><strong>Course:</strong> {{ $course->title }}</p>

        <button id="generateQR">Generate QR</button>
        <a href="{{ route('lecturer.courses.attendance', $course->id) }}" class="btn btn-link">Back to Attendance</a>

        <div id="qrContainer">
            <span class="small-muted">QR will appear here after generation.</span>
        </div>
        <div id="qrMeta"></div>
    </div>
</div>

<script>
const generateBtn = document.getElementById('generateQR');
const qrContainer = document.getElementById('qrContainer');
const qrMeta = document.getElementById('qrMeta');

function startCountdown(seconds) {
    let remaining = seconds;
    qrMeta.textContent = `Expires in ${remaining} seconds`;
    const id = setInterval(() => {
        remaining -= 1;
        if (remaining <= 0) {
            clearInterval(id);
            qrMeta.textContent = 'QR has expired.';
            generateBtn.disabled = false;
            return;
        }
        qrMeta.textContent = `Expires in ${remaining} seconds`;
    }, 1000);
}

generateBtn.addEventListener('click', async function() {
    generateBtn.disabled = true;
    const originalText = generateBtn.textContent;
    generateBtn.textContent = 'Generating...';
    qrContainer.innerHTML = '<span class="small-muted">Loading QR...</span>';
    qrMeta.textContent = '';

    try {
        const res = await fetch("{{ route('lecturer.courses.attendance.sessions.qr', [$course->id, $session->id]) }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                'Accept': 'application/json'
            }
        });

        if (!res.ok) {
            const errBody = await res.json().catch(() => null);
            const errMsg = errBody && errBody.message ? errBody.message : ('Server returned ' + res.status);
            throw new Error(errMsg);
        }

        const data = await res.json();

        if (typeof data.qr === 'string' && data.qr.startsWith('data:image')) {
            qrContainer.innerHTML = `<img src="${data.qr}" alt="Attendance QR" />`;
        } else if (typeof data.qr === 'string') {
            qrContainer.innerHTML = data.qr;
        } else {
            qrContainer.textContent = 'Unable to render QR.';
        }

        if (data.expires_in) {
            startCountdown(data.expires_in);
        }

    } catch (err) {
        console.error('QR generation error:', err);
        qrContainer.textContent = err && err.message ? err.message : 'Failed to generate QR. Try again.';
        generateBtn.disabled = false;
    } finally {
        generateBtn.textContent = originalText;
    }
});
</script>

@endsection

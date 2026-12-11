@extends('layouts.master')
@section('page_title', 'My Attendance')
@section('page_subtitle', "Mark today's attendance and review your records")
@section('page_icon', 'fa-calendar-check')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Scoped to .sa so these rules do not affect other pages */
    .sa { color: #1e293b; font-size: 14px; }
    .sa [hidden] { display: none !important; }
    .sa label { font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    .sa .form-group { margin-bottom: 16px; }
    .sa .form-control { min-height: 42px; height: auto; padding: 9px 12px; font-size: 14px; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 10px; box-shadow: none; transition: border-color .15s ease, box-shadow .15s ease; }
    .sa .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, .18); }

    /* Cards */
    .sa .sa-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); margin-bottom: 20px; overflow: hidden; }
    .sa .sa-card-head { display: flex; align-items: center; gap: 12px; padding: 18px 22px; border-bottom: 1px solid #eef2f7; }
    .sa .sa-card-head h5 { margin: 0; font-size: 15px; font-weight: 700; color: #0f172a; }
    .sa .sa-card-head p { margin: 2px 0 0; font-size: 12.5px; color: #64748b; }
    .sa .sa-card-body { padding: 20px 22px; }
    .sa .sa-card-foot { padding: 14px 22px; border-top: 1px solid #eef2f7; background: #fafbfc; }
    .sa .sa-ico { width: 38px; height: 38px; flex: 0 0 38px; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; }
    .sa .sa-ico.is-indigo { background: #eef2ff; color: #4338ca; }
    .sa .sa-ico.is-violet { background: #f3e8ff; color: #7e22ce; }
    .sa .sa-ico.is-emerald { background: #ecfdf5; color: #047857; }
    .sa .sa-ico.is-sky { background: #e0f2fe; color: #0369a1; }

    /* Alerts and notes */
    .sa .sa-alert { display: flex; gap: 12px; align-items: flex-start; border-radius: 12px; }
    .sa .sa-alert i { margin-top: 3px; }
    .sa .sa-note { margin: 14px 0 0; font-size: 13px; color: #64748b; }
    .sa .sa-note i { color: #94a3b8; margin-right: 6px; }

    /* Camera */
    .sa .sa-frame { position: relative; width: 100%; max-width: 480px; min-height: 260px; margin: 0 auto 18px; overflow: hidden; border-radius: 14px; background: #0f172a; line-height: 0; }
    .sa .sa-placeholder { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px; font-size: 13px; line-height: 1.4; color: #94a3b8; }
    .sa .sa-placeholder i { font-size: 30px; color: #64748b; }
    .sa #attendance-camera, .sa #attendance-canvas { position: relative; display: block; width: 100%; height: auto; }
    .sa #face-box-overlay { position: absolute; inset: 0; width: 100%; height: 100%; pointer-events: none; }
    .sa .sa-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-top: 4px; }
    .sa .sa-actions .btn { border-radius: 10px; font-weight: 600; padding: 9px 16px; }

    /* Rules */
    .sa .sa-rules { list-style: none; margin: 0; padding: 0; }
    .sa .sa-rules li { display: flex; gap: 12px; padding: 12px 0; border-top: 1px solid #f1f5f9; color: #334155; line-height: 1.5; }
    .sa .sa-rules li:first-child { border-top: 0; padding-top: 0; }
    .sa .sa-rules i { flex: 0 0 18px; margin-top: 4px; color: #4f46e5; text-align: center; }

    /* Check-ins */
    .sa .sa-checkin { padding: 12px 0; border-top: 1px solid #f1f5f9; }
    .sa .sa-checkin:first-child { border-top: 0; padding-top: 0; }
    .sa .sa-checkin-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .sa .sa-checkin-subject { font-weight: 600; color: #0f172a; }
    .sa .sa-checkin-msg { margin: 6px 0 0; font-size: 13px; line-height: 1.5; color: #64748b; }

    /* Status pills */
    .sa .sa-pill { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; white-space: nowrap; }
    .sa .sa-pill.is-ok { background: #ecfdf5; color: #047857; }
    .sa .sa-pill.is-warn { background: #fffbeb; color: #b45309; }
    .sa .sa-pill.is-muted { background: #f1f5f9; color: #475569; }

    /* Summary tiles */
    .sa .sa-summary { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
    .sa .sa-tile { display: flex; flex-direction: column; padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; }
    .sa .sa-tile-value { font-size: 24px; font-weight: 800; line-height: 1.1; color: #0f172a; }
    .sa .sa-tile-label { margin-top: 4px; font-size: 12px; color: #64748b; }

    /* Table */
    .sa .sa-table th { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; background: #f8fafc; border-top: 0; border-bottom: 1px solid #e2e8f0; padding: 12px 16px; white-space: nowrap; }
    .sa .sa-table td { padding: 14px 16px; vertical-align: middle; border-top: 1px solid #f1f5f9; color: #334155; }
    .sa .sa-table tbody tr:hover { background: #fafbff; }
    .sa .sa-empty { padding: 28px 16px; text-align: center; color: #64748b; }

    /* Tabs: one section at a time */
    .sa .sa-tabs { display: inline-flex; flex-wrap: wrap; gap: 6px; padding: 6px; margin-bottom: 20px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); }
    .sa .sa-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border: 0; border-radius: 10px; background: transparent; color: #64748b; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color .15s ease, color .15s ease; }
    .sa .sa-tab:hover { color: #1e293b; background: #f8fafc; }
    .sa .sa-tab:focus-visible { outline: 2px solid #6366f1; outline-offset: 2px; }
    .sa .sa-tab[aria-selected="true"] { background: #4f46e5; color: #fff; }
    .sa .sa-tab-count { min-width: 22px; padding: 1px 7px; border-radius: 999px; font-size: 12px; text-align: center; background: #eef2ff; color: #4338ca; }
    .sa .sa-tab[aria-selected="true"] .sa-tab-count { background: rgba(255, 255, 255, .22); color: #fff; }

    /* Indigo buttons to match the rest of the page */
    .sa .btn-primary { background: #4f46e5; border-color: #4f46e5; color: #fff; }
    .sa .btn-primary:hover, .sa .btn-primary:focus { background: #4338ca; border-color: #4338ca; color: #fff; }
    .sa .btn-primary:disabled, .sa .btn-primary.disabled { background: #a5b4fc; border-color: #a5b4fc; color: #fff; opacity: 1; }
    .sa .sa-filter-actions { display: flex; gap: 8px; }
    .sa .sa-filter .btn { min-height: 42px; padding: 9px 22px; border-radius: 10px; font-weight: 600; }

    @media (max-width: 575.98px) {
        .sa .sa-tabs { display: flex; }
        .sa .sa-tab { flex: 1 1 0; justify-content: center; padding: 10px 12px; }
        .sa .sa-card-head { padding: 16px; }
        .sa .sa-card-body { padding: 16px; }
        .sa .sa-card-foot { padding: 12px 16px; }
    }
</style>

<div class="sa">

    @if(!$referenceReady)
        <div class="alert alert-warning sa-alert" role="alert">
            <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>
            <div>Your official reference photo is missing. Ask your department coordinator or an administrator to upload it before marking attendance. Changing your profile picture does not change your official photo.</div>
        </div>
    @endif

    @php($openRecords = request()->hasAny(['from', 'to', 'course_id', 'page']))

    <div class="sa-tabs" role="tablist" aria-label="Attendance sections">
        <button type="button" class="sa-tab" role="tab" id="sa-tab-mark" aria-controls="sa-panel-mark" aria-selected="{{ $openRecords ? 'false' : 'true' }}">
            <i class="fas fa-camera" aria-hidden="true"></i> Mark Attendance
        </button>
        <button type="button" class="sa-tab" role="tab" id="sa-tab-records" aria-controls="sa-panel-records" aria-selected="{{ $openRecords ? 'true' : 'false' }}">
            <i class="fas fa-clock-rotate-left" aria-hidden="true"></i> My Records <span class="sa-tab-count">{{ $total }}</span>
        </button>
    </div>

    <div id="sa-panel-mark" role="tabpanel" aria-labelledby="sa-tab-mark" {{ $openRecords ? 'hidden' : '' }}>
    <div class="row">

        {{-- Camera and check-in --}}
        <div class="col-lg-7">
            <div class="sa-card">
                <div class="sa-card-head">
                    <span class="sa-ico is-indigo"><i class="fas fa-camera" aria-hidden="true"></i></span>
                    <div>
                        <h5>Mark Attendance</h5>
                        <p>Select your class and capture a live webcam photo while sharing your device location.</p>
                    </div>
                </div>

                <div class="sa-card-body">
                    <div id="camera-message" class="alert alert-info" role="status" aria-live="polite">Select a lesson, enable your camera, and allow precise location when you capture your face.</div>

                    <div id="camera-frame" class="sa-frame">
                        <div class="sa-placeholder" aria-hidden="true">
                            <i class="fas fa-video-slash"></i>
                            <span>Camera is off</span>
                        </div>
                        <video id="attendance-camera" autoplay playsinline muted aria-label="Live webcam preview" hidden></video>
                        <canvas id="attendance-canvas" aria-label="Captured attendance photo" hidden></canvas>
                        <canvas id="face-box-overlay" aria-hidden="true" hidden></canvas>
                    </div>

                    <form id="check-in-form" method="post" enctype="multipart/form-data" action="{{ route('attendance.mark-face') }}" data-reference-ready="{{ $referenceReady ? '1' : '0' }}">
                        @csrf
                        <div class="form-group">
                            <label for="lesson">Today's lesson</label>
                            <select id="lesson" class="form-control" name="time_table_id" required>
                                <option value="">Select a lesson</option>
                                @foreach($lessons as $lesson)
                                    <option value="{{ $lesson->id }}" {{ $markedLessonIds->contains($lesson->id) ? 'disabled' : '' }}>{{ optional($lesson->subject)->name }} - {{ optional($lesson->time_slot)->full }}{{ $markedLessonIds->contains($lesson->id) ? ' (Attendance marked)' : '' }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sa-actions">
                            <button type="button" class="btn btn-light" id="enable-camera" {{ !$referenceReady || $lessons->isEmpty() ? 'disabled' : '' }}><i class="fas fa-video" aria-hidden="true"></i> Enable Camera</button>
                            <button type="button" class="btn btn-primary" id="capture-attendance" disabled>Capture and Mark Attendance</button>
                            <button type="button" class="btn btn-link" id="stop-camera" hidden>Stop Camera</button>
                        </div>
                    </form>

                    @if($lessons->isEmpty())
                        <p class="sa-note"><i class="fas fa-circle-info" aria-hidden="true"></i>No lessons are scheduled for your section today. Your coordinator manages the timetable.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Rules and today's check-ins --}}
        <div class="col-lg-5">
            <div class="sa-card">
                <div class="sa-card-head">
                    <span class="sa-ico is-sky"><i class="fas fa-location-dot" aria-hidden="true"></i></span>
                    <div>
                        <h5>Check-in rules</h5>
                    </div>
                </div>
                <div class="sa-card-body">
                    <ul class="sa-rules">
                        <li>
                            <i class="fas fa-location-crosshairs" aria-hidden="true"></i>
                            <span>Attendance is available within {{ round(config('services.attendance_geofence.radius_meters', 100)) }} meters of campus.</span>
                        </li>
                        <li>
                            <i class="fas fa-bullseye" aria-hidden="true"></i>
                            <span>Your device location must be accurate to {{ round(config('services.attendance_geofence.max_accuracy_meters', 100)) }} meters or better.</span>
                        </li>
                        <li>
                            <i class="fas fa-clock" aria-hidden="true"></i>
                            <span>Check-in opens 15 minutes before the lesson and closes when it ends.</span>
                        </li>
                    </ul>
                </div>
            </div>

            @if($checkIns->isNotEmpty())
                <div class="sa-card">
                    <div class="sa-card-head">
                        <span class="sa-ico is-emerald"><i class="fas fa-user-check" aria-hidden="true"></i></span>
                        <div>
                            <h5>Today's Check-ins</h5>
                        </div>
                    </div>
                    <div class="sa-card-body">
                        @foreach($checkIns as $entry)
                            <div class="sa-checkin">
                                <div class="sa-checkin-top">
                                    <span class="sa-checkin-subject">{{ optional(optional($entry->lesson)->subject)->name }}</span>
                                    <span class="sa-pill {{ $entry->status === 'pending' ? 'is-warn' : 'is-muted' }}">{{ ucfirst($entry->status) }}</span>
                                </div>
                                <p class="sa-checkin-msg">{{ $entry->status === 'pending' ? 'Please capture again to complete face verification.' : $entry->message }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    </div>
    </div>

    {{-- Recorded attendance --}}
    <div id="sa-panel-records" role="tabpanel" aria-labelledby="sa-tab-records" {{ $openRecords ? '' : 'hidden' }}>
    <div class="sa-card">
        <div class="sa-card-head">
            <span class="sa-ico is-violet"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i></span>
            <div>
                <h5>My Recorded Attendance</h5>
            </div>
        </div>

        <div class="sa-card-body">
            <div class="sa-summary">
                <div class="sa-tile">
                    <span class="sa-tile-value">{{ $present }}</span>
                    <span class="sa-tile-label">Present</span>
                </div>
                <div class="sa-tile">
                    <span class="sa-tile-value">{{ $total }}</span>
                    <span class="sa-tile-label">Recorded entries</span>
                </div>
            </div>

            <form method="get" class="form-row align-items-end sa-filter">
                <div class="col-md-6 col-lg-3 form-group"><label for="attendance-from">From</label><input id="attendance-from" name="from" type="date" class="form-control" value="{{ request('from') }}"></div>
                <div class="col-md-6 col-lg-3 form-group"><label for="attendance-to">To</label><input id="attendance-to" name="to" type="date" class="form-control" value="{{ request('to') }}"></div>
                <div class="col-md-6 col-lg-3 form-group">
                    <label for="attendance-subject">Subject</label>
                    <select id="attendance-subject" name="course_id" class="form-control">
                        <option value="">All subjects</option>
                        @foreach($subjects ?? collect() as $subject)
                            <option value="{{ $subject->id }}" {{ (string) request('course_id') === (string) $subject->id ? 'selected' : '' }}>{{ $subject->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-lg-3 form-group sa-filter-actions">
                    <button class="btn btn-primary"><i class="fas fa-filter" aria-hidden="true"></i> Filter</button>
                    @if(request()->hasAny(['from', 'to', 'course_id']))
                        <a href="{{ url()->current() }}" class="btn btn-light">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table sa-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Subject</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $row)
                        <tr>
                            <td>{{ $row->attendance_date->format('Y-m-d') }}</td>
                            <td>{{ optional($row->course)->title ?: 'Legacy daily attendance' }}</td>
                            <td><span class="sa-pill {{ strtolower($row->status) === 'present' ? 'is-ok' : 'is-muted' }}">{{ ucfirst($row->status) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3"><div class="sa-empty">No recorded attendance.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="sa-card-foot">{{ $records->links() }}</div>
    </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.sa-tab');
    function openTab(tab) {
        tabs.forEach(function (t) {
            const selected = t === tab;
            t.setAttribute('aria-selected', selected ? 'true' : 'false');
            document.getElementById(t.getAttribute('aria-controls')).hidden = !selected;
        });
        // Turn the camera off when leaving the Mark Attendance tab
        const stopCamera = document.getElementById('stop-camera');
        if (tab.id !== 'sa-tab-mark' && stopCamera && !stopCamera.hidden && !stopCamera.disabled) stopCamera.click();
    }
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () { openTab(tab); });
        tab.addEventListener('keydown', function (e) {
            if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
            const list = Array.from(tabs);
            const next = list[(list.indexOf(tab) + (e.key === 'ArrowRight' ? 1 : list.length - 1)) % list.length];
            next.focus();
            openTab(next);
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('check-in-form');
    const video = document.getElementById('attendance-camera');
    const faceOverlay = document.getElementById('face-box-overlay');
    const captureCanvas = document.getElementById('attendance-canvas');
    const message = document.getElementById('camera-message');
    const enable = document.getElementById('enable-camera');
    const capture = document.getElementById('capture-attendance');
    const stopButton = document.getElementById('stop-camera');
    const lesson = document.getElementById('lesson');
    const ready = form.dataset.referenceReady === '1';
    let stream = null, busy = false;
    let lastCaptureSize = { width: 0, height: 0 };

    function show(text, state = 'info') {
        message.className = 'alert alert-' + state;
        message.style.whiteSpace = 'pre-line';
        message.textContent = text;
    }
    function getCurrentPosition() {
        return new Promise(function (resolve, reject) {
            if (!navigator.geolocation) {
                reject(new Error('Location access is not supported by this browser.'));
                return;
            }
            navigator.geolocation.getCurrentPosition(resolve, function (error) {
                const messages = {
                    1: 'Chrome allows location for this site, but the browser/device still denied the location request. On Windows, turn on Settings > Privacy & security > Location, including “Let desktop apps access your location”. Then reload this page. If it remains blocked, open Chrome Site settings for 127.0.0.1:8000, reset Location permission, reload, and choose Allow.',
                    2: 'Your device could not determine its location. Turn on location services and try again.',
                    3: 'Getting your location took too long. Move to an open area and try again.'
                };
                const detail = error && error.message ? ' Browser detail: ' + error.message : '';
                const failure = new Error((messages[error.code] || 'Unable to get your device location.') + detail);
                failure.locationCode = error.code;
                reject(failure);
            }, { enableHighAccuracy: true, maximumAge: 0, timeout: 20000 });
        });
    }
    function updateButtons() {
        capture.disabled = busy || !ready || !stream || !video.videoWidth || !lesson.value;
        enable.disabled = busy || !ready || lesson.options.length < 2;
        stopButton.hidden = !stream;
        stopButton.disabled = busy;
    }
    function closeLoadingAlert() {
        if (window.Swal && typeof window.Swal.close === 'function') window.Swal.close();
    }
    function showLoadingAlert() {
        if (window.Swal && typeof window.Swal.fire === 'function') {
            window.Swal.fire({
                title: 'Verifying your face',
                text: 'The face model may take a few minutes the first time it runs. Please keep this page open.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                onOpen: function () { window.Swal.showLoading(); }
            });
        }
    }
    function showFaceResultAlert(title, text, type) {
        if (window.Swal && typeof window.Swal.fire === 'function') {
            return window.Swal.fire({ title: title, text: text, type: type, confirmButtonText: 'OK' });
        }
        return null;
    }
    function drawFaceBox(box, verified) {
        const values = box && ['x', 'y', 'w', 'h'].map(key => Number(box[key]));
        if (!values || values.some(value => !Number.isFinite(value)) || !lastCaptureSize.width) return;
        faceOverlay.width = captureCanvas.width;
        faceOverlay.height = captureCanvas.height;
        const context = faceOverlay.getContext('2d');
        context.clearRect(0, 0, faceOverlay.width, faceOverlay.height);
        context.strokeStyle = verified ? '#16a34a' : '#f59e0b';
        context.lineWidth = Math.max(3, Math.round(captureCanvas.width / 160));
        context.strokeRect(values[0], values[1], values[2], values[3]);
        faceOverlay.hidden = false;
    }
    function freezeCapturePreview(box, verified) {
        if (video.pause) video.pause();
        video.hidden = true;
        captureCanvas.hidden = false;
        if (box) drawFaceBox(box, verified);
        else faceOverlay.hidden = true;
        stop(true);
    }
    function resultSummary(body) {
        const parts = [];
        if (body.match_confidence !== null && body.match_confidence !== undefined && Number.isFinite(Number(body.match_confidence))) parts.push('Match confidence: ' + Number(body.match_confidence).toFixed(1) + '% (not model accuracy)');
        if (Number.isFinite(Number(body.distance)) && Number.isFinite(Number(body.threshold))) parts.push('distance ' + Number(body.distance).toFixed(4) + ' / threshold ' + Number(body.threshold).toFixed(2));
        if (body.spoof_check === 'passed') parts.push('anti-spoof check passed');
        return parts.join(' | ');
    }
    function stop(preservePreview = false) {
        if (stream) stream.getTracks().forEach(track => track.stop());
        stream = null; video.srcObject = null; video.hidden = true;
        if (!preservePreview) {
            captureCanvas.hidden = true;
            faceOverlay.hidden = true;
            faceOverlay.getContext('2d').clearRect(0, 0, faceOverlay.width, faceOverlay.height);
        }
        updateButtons();
    }
    lesson.addEventListener('change', updateButtons);
    video.addEventListener('loadeddata', updateButtons);
    stopButton.addEventListener('click', function () { stop(); show('Camera stopped.'); });
    enable.addEventListener('click', async function () {
        stop();
        try {
            if (!navigator.mediaDevices?.getUserMedia) throw new Error('Camera access requires HTTPS or localhost and a supported browser.');
            stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
            captureCanvas.hidden = true;
            video.srcObject = stream; video.hidden = false; await video.play();
            faceOverlay.hidden = true;
            show('Camera ready. Face the camera clearly, then capture your photo.');
            updateButtons();
        } catch (error) {
            stop();
            const messages = {
                NotAllowedError: 'Camera permission was denied. Allow camera access in your browser, then try again.',
                NotFoundError: 'No webcam was found. Connect a camera and try again.',
                NotReadableError: 'The webcam is busy. Close other apps using it and try again.'
            };
            show(messages[error.name] || error.message || 'Unable to open the camera.', 'danger');
        }
    });
    capture.addEventListener('click', function () {
        if (busy || !stream || !video.videoWidth || !form.reportValidity()) return;
        busy = true; capture.textContent = 'Verifying your face...'; updateButtons();
        show('Getting your location and checking your face. Please allow precise location and keep this page open.');
        showLoadingAlert();
        const locationPromise = getCurrentPosition().then(
            function (position) { return { position: position }; },
            function (error) { return { error: error }; }
        );
        const scale = Math.min(1, 1280 / video.videoWidth, 1280 / video.videoHeight);
        captureCanvas.width = Math.round(video.videoWidth * scale);
        captureCanvas.height = Math.round(video.videoHeight * scale);
        lastCaptureSize = { width: captureCanvas.width, height: captureCanvas.height };
        captureCanvas.getContext('2d').drawImage(video, 0, 0, captureCanvas.width, captureCanvas.height);
        captureCanvas.toBlob(async function (blob) {
            let body = null;
            let browserLocation = null;
            try {
                if (!blob) throw new Error('The photo could not be captured. Please try again.');
                const locationResult = await locationPromise;
                if (locationResult.error) throw locationResult.error;
                const position = locationResult.position;
                browserLocation = {
                    latitude: String(position.coords.latitude),
                    longitude: String(position.coords.longitude)
                };
                const payload = new FormData(form);
                payload.append('live_image', blob, 'live.jpg');
                payload.append('latitude', String(position.coords.latitude));
                payload.append('longitude', String(position.coords.longitude));
                payload.append('location_accuracy', String(position.coords.accuracy));
                const controller = new AbortController();
                const requestTimeout = window.setTimeout(() => controller.abort(), 330000);
                let response;
                try {
                    response = await fetch(form.action, {
                    method: 'POST', body: payload, credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value },
                    signal: controller.signal
                    });
                } finally {
                    window.clearTimeout(requestTimeout);
                }
                if (response.status === 401 || response.status === 419 || response.redirected) throw new Error('Your session expired. Refresh the page and sign in again.');
                if (response.status === 429) throw new Error('Too many attempts. Wait a minute before trying again.');
                body = await response.json().catch(() => null);
                if (body && (body.verified !== undefined || body.face_box)) freezeCapturePreview(body.face_box, body.verified === true);
                if (!response.ok || body?.verified !== true) {
                    if (body?.code === 'attendance_already_marked') {
                        lesson.selectedOptions[0].disabled = true;
                        lesson.value = ''; stop();
                    }
                    const reason = body?.code ? ' (' + body.code + ')' : '';
                    const details = body ? resultSummary(body) : '';
                    const reportedAccuracy = Number(body?.location_accuracy_meters);
                    const maximumAccuracy = Number(body?.max_location_accuracy_meters);
                    const locationHelp = body?.code === 'location_accuracy_insufficient' &&
                        Number.isFinite(reportedAccuracy) && Number.isFinite(maximumAccuracy)
                        ? '\nYour device reports ±' + reportedAccuracy.toFixed(1) + ' m accuracy; this page requires ' + maximumAccuracy.toFixed(0) + ' m or better. Try a phone with precise location enabled.'
                        : '';
                    const measuredDistance = Number(body?.distance_meters);
                    const allowedRadius = Number(body?.radius_meters);
                    const geofenceHelp = body?.code === 'outside_campus_geofence' &&
                        Number.isFinite(measuredDistance) && Number.isFinite(allowedRadius)
                        ? '\nYour reported location is ' + measuredDistance.toFixed(1) + ' m from campus; the allowed radius is ' + allowedRadius.toFixed(0) + ' m.'
                        : '';
                    const locationCoordinates = browserLocation && ['outside_campus_geofence', 'location_accuracy_insufficient'].includes(body?.code)
                        ? '\nBrowser-reported coordinates: latitude ' + browserLocation.latitude + ', longitude ' + browserLocation.longitude + '.'
                        : '';
                    throw new Error((body?.message || 'Face verification could not be completed. Attendance was not marked.') + reason + (details ? '\n' + details : '') + locationHelp + geofenceHelp + locationCoordinates);
                }
                const summary = resultSummary(body);
                show((body.message || 'Attendance marked successfully.') + (summary ? ' ' + summary : ''), 'success');
                if (typeof window.flash === 'function') {
                    window.flash({ msg: body.message || 'Attendance marked successfully.', type: 'success' });
                }
                closeLoadingAlert();
                stop(true);
                const resultAlert = showFaceResultAlert('Attendance marked', (body.message || 'Face verified and attendance recorded.') + (summary ? '\n' + summary : ''), 'success');
                if (resultAlert && typeof resultAlert.then === 'function') resultAlert.then(() => window.location.reload());
                else window.setTimeout(() => window.location.reload(), 5000);
            } catch (error) {
                closeLoadingAlert();
                const errorMessage = error.name === 'AbortError'
                    ? 'Face verification took too long. The model may still be warming up; restart FastAPI and try again.'
                    : (error.message || 'Unable to reach the server. Please try again.');
                show(errorMessage, 'danger');
                showFaceResultAlert('Attendance not marked', errorMessage, 'error');
            } finally {
                busy = false; capture.textContent = 'Capture and Mark Attendance'; updateButtons();
            }
        }, 'image/jpeg', 0.9);
    });
    window.addEventListener('pagehide', stop);
    updateButtons();
});
</script>
@endsection

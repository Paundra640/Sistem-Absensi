<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Smart Attendance Kiosk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/face-api.min.js') }}"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        :root {
            --primary-dark: #0f172a;
            --secondary-dark: #1e293b;
            --accent-blue: #38bdf8;
            --success-green: #22c55e;
            --warning-yellow: #eab308;
        }

        body {
            background-color: var(--primary-dark);
            color: #f8fafc;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        .kiosk-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Header */
        .kiosk-header {
            padding: 1.5rem 2rem;
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .brand-logo i {
            font-size: 2.5rem;
            color: var(--accent-blue);
        }

        .brand-text h1 {
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.025em;
        }

        /* Main Content */
        .kiosk-main {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 0;
            overflow: hidden;
        }

        /* Scanner Area */
        .scanner-section {
            position: relative;
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        #qr-reader {
            width: 100% !important;
            height: 100% !important;
            border: none !important;
            background: #000 !important;
        }

        #qr-reader video,
        #qr-reader canvas {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
        }

        canvas.face-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 99;
            pointer-events: none;
        }

        /* Status & Result Sidebar */
        .sidebar {
            background: var(--secondary-dark);
            border-left: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            padding: 2rem;
        }

        .type-selector {
            display: flex;
            background: var(--primary-dark);
            padding: 0.5rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
            position: relative;
        }

        .type-btn {
            flex: 1;
            padding: 1rem;
            border: none;
            background: transparent;
            color: #94a3b8;
            font-weight: 600;
            border-radius: 0.75rem;
            z-index: 1;
            transition: all 0.3s;
            cursor: pointer;
        }

        .type-btn.active {
            color: white;
        }

        .type-slider {
            position: absolute;
            width: calc(50% - 0.5rem);
            height: calc(100% - 1rem);
            background: var(--success-green);
            border-radius: 0.75rem;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .keluar .type-slider {
            transform: translateX(100%);
            background: var(--warning-yellow) !important;
        }

        .result-card {
            flex: 1;
            background: var(--primary-dark);
            border-radius: 1.5rem;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .student-photo {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--secondary-dark);
            margin-bottom: 1.5rem;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        .status-badge {
            font-size: 0.75rem;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            background: rgba(255, 255, 255, 0.05);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #94a3b8;
        }

        .status-dot.active {
            background: var(--success-green);
            box-shadow: 0 0 10px var(--success-green);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.5);
                opacity: 0.5;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Fullscreen Button */
        .fs-btn {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--secondary-dark);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 100;
        }

        #loadingOverlay {
            position: fixed;
            inset: 0;
            background: var(--primary-dark);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .loader {
            width: 48px;
            height: 48px;
            border: 5px solid #FFF;
            border-bottom-color: var(--accent-blue);
            border-radius: 50%;
            animation: rotation 1s linear infinite;
            margin-bottom: 1rem;
        }

        @keyframes rotation {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <div id="loadingOverlay">
        <div class="loader"></div>
        <p>Inisialisasi Sistem AI...</p>
    </div>

    <div class="kiosk-container">
        <header class="kiosk-header">
            <div class="brand-logo">
                <i class="fas fa-id-card-clip"></i>
                <div class="brand-text">
                    <h1>ABSENSI</h1>
                    <p>SMK PGRI 1 Gianyar </p>
                    <div class="status-badge">
                        <div id="systemStatus" class="status-dot"></div>
                        <span id="statusText">Initializing...</span>
                    </div>
                </div>
            </div>
            <div class="time-display text-end">
                <h2 id="clockTime" class="mb-0 fw-bold">00:00:00</h2>
                <p id="clockDate" class="mb-0 text-muted">Hari, Tanggal</p>
            </div>
        </header>

        <main class="kiosk-main">
            <section class="scanner-section" id="scannerContainer">
                <div id="qr-reader"></div>
            </section>

            <aside class="sidebar">
                <div class="type-selector" id="typeSelector">
                    <div class="type-slider"></div>
                    <button class="type-btn active" onclick="setAttendanceType('masuk')">MASUK</button>
                    <button class="type-btn" onclick="setAttendanceType('keluar')">KELUAR</button>
                </div>

                <div class="result-card">
                    <div id="defaultMessage">
                        <i class="fas fa-camera-retro fa-4x mb-4 text-muted opacity-25"></i>
                        <h4>Silakan Scan</h4>
                        <p class="text-muted">Gunakan Kartu QR atau Arahkan Wajah ke Kamera</p>
                    </div>

                    <div id="studentResult" style="display: none;">
                        <img id="resultPhoto" src="" class="student-photo" alt="Photo">
                        <h3 id="resultName" class="fw-bold mb-1">Nama Siswa</h3>
                        <p id="resultClass" class="text-muted mb-3">Identitas</p>
                        <div id="resultStatus" class="badge rounded-pill px-3 py-2">
                            Absen Berhasil
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-3 rounded bg-dark bg-opacity-50 small text-muted">
                    <p class="mb-1"><i class="fas fa-info-circle me-2"></i><b>Tips:</b></p>
                    <p class="mb-0">Pastikan wajah mendapat cahaya yang cukup dan tidak terhalang masker.</p>
                </div>
            </aside>
        </main>
    </div>

    <button class="fs-btn" onclick="toggleFullscreen()">
        <i class="fas fa-expand"></i>
    </button>

    <script>
        const MODEL_URL = '/models';
        let currentType = 'masuk';
        let isProcessing = false;
        let html5QrCode = null;
        let faceMatcher = null;
        let videoElement = null;
        let canvasOverlay = null;

        document.addEventListener('DOMContentLoaded', async () => {
            startClock();
            try {
                await Promise.all([
                    faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL),
                    faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                    faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
                ]);
                await loadFaceDescriptors();
                startScanner();
                document.getElementById('loadingOverlay').style.display = 'none';
            } catch (error) {
                console.error('Initialization Error:', error);
                updateStatus('error', 'System Error: ' + error.message);
            }
        });

        function updateStatus(type, message) {
            const dot = document.getElementById('systemStatus');
            const text = document.getElementById('statusText');
            text.textContent = message;
            dot.className = 'status-dot ' + (type === 'ready' ? 'active' : '');
            if (type === 'processing') { dot.style.background = 'yellow'; dot.style.boxShadow = '0 0 10px yellow'; }
            else if (type === 'error') { dot.style.background = 'red'; dot.style.boxShadow = '0 0 10px red'; }
            else if (type === 'warning') { dot.style.background = 'orange'; dot.style.boxShadow = '0 0 10px orange'; }
        }

        async function loadFaceDescriptors() {
            try {
                const response = await fetch('/api/students/descriptors');
                const users = await response.json();
                const labeledDescriptors = users.map(user => {
                    try {
                        let data = user.face_descriptor;
                        if (typeof data === 'string') data = JSON.parse(data);
                        if (Array.isArray(data) && data.length === 128) {
                            return new faceapi.LabeledFaceDescriptors(user.nis, [new Float32Array(data)]);
                        }
                    } catch (e) { console.warn(e); }
                    return null;
                }).filter(d => d !== null);

                if (labeledDescriptors.length > 0) {
                    faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, 0.6);
                    updateStatus('ready', `Sistem Siap (${labeledDescriptors.length} Siswa Terdaftar)`);
                } else {
                    updateStatus('warning', 'Sistem Siap - Tidak ada data wajah siswa');
                }
            } catch (e) {
                console.error(e);
                updateStatus('error', 'Gagal memuat data siswa');
            }
        }

        function startScanner() {
            html5QrCode = new Html5Qrcode("qr-reader");
            html5QrCode.start({ facingMode: "user" }, { fps: 20, qrbox: 250 }, onQrCodeSuccess)
                .then(() => {
                    const qrReaderDiv = document.getElementById('qr-reader');
                    const findVideoInt = setInterval(() => {
                        const vid = qrReaderDiv.querySelector('video');
                        if (vid && vid.readyState >= 2 && vid.clientWidth > 0) {
                            clearInterval(findVideoInt);
                            videoElement = vid;
                            console.log("✅ Kamera Aktif & Deteksi Wajah Dimulai");

                            if (canvasOverlay) canvasOverlay.remove();
                            canvasOverlay = faceapi.createCanvasFromMedia(videoElement);
                            canvasOverlay.className = 'face-overlay';
                            qrReaderDiv.style.position = 'relative';
                            qrReaderDiv.appendChild(canvasOverlay);

                            const displaySize = { width: videoElement.clientWidth, height: videoElement.clientHeight };
                            faceapi.matchDimensions(canvasOverlay, displaySize);

                            setInterval(async () => {
                                if (isProcessing || !faceMatcher || !videoElement) return;
                                try {
                                    const detections = await faceapi.detectAllFaces(videoElement).withFaceLandmarks().withFaceDescriptors();
                                    const resized = faceapi.resizeResults(detections, displaySize);
                                    const ctx = canvasOverlay.getContext('2d');
                                    ctx.clearRect(0, 0, canvasOverlay.width, canvasOverlay.height);

                                    if (resized.length > 0) {
                                        const match = faceMatcher.findBestMatch(resized[0].descriptor);
                                        const dist = match.distance.toFixed(2);
                                        const isMatch = match.label !== 'unknown';
                                        const color = isMatch ? '#00ff00' : '#ff0000';
                                        const label = isMatch ? `Mengenali: ${match.label}` : `Unknown (${dist})`;

                                        // Manual Draw for visibility
                                        const box = resized[0].detection.box;
                                        ctx.strokeStyle = color;
                                        ctx.lineWidth = 4;
                                        ctx.strokeRect(box.x, box.y, box.width, box.height);

                                        ctx.fillStyle = color;
                                        ctx.font = '24px bold Arial';
                                        ctx.fillText(label, box.x, box.y > 30 ? box.y - 12 : 30);

                                        // Landmarks as visual proof
                                        faceapi.draw.drawFaceLandmarks(canvasOverlay, resized);

                                        if (isMatch) handleAttendance(match.label, 'face');
                                    }
                                } catch (loopErr) { console.error(loopErr); }
                            }, 500);
                        }
                    }, 500);
                })
                .catch(err => updateStatus('error', 'Camera Error'));
        }

        function onQrCodeSuccess(decodedText) {
            console.log('QR Terdeteksi:', decodedText);
            handleAttendance(decodedText, 'qr');
        }

        async function handleAttendance(identifier, method) {
            console.log(`Mencoba Absensi: ${identifier} via ${method}`);
            if (isProcessing) return;
            isProcessing = true;
            updateStatus('processing', `Memproses ${method.toUpperCase()}...`);
            try {
                const response = await fetch('/api/attendance/smart-submit', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ type: currentType, identifier, method })
                });
                const result = await response.json();
                if (result.success) {
                    showSuccess(result.data);
                    setTimeout(() => { isProcessing = false; updateStatus('ready', 'Siap'); }, 3000);
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: result.message, timer: 2000, showConfirmButton: false, toast: true, position: 'top-end' });
                    setTimeout(() => { isProcessing = false; updateStatus('ready', 'Siap'); }, 2000);
                }
            } catch (error) { console.error(error); isProcessing = false; updateStatus('ready', 'Siap'); }
        }

        function setAttendanceType(type) {
            currentType = type;
            const selector = document.getElementById('typeSelector');
            if (type === 'keluar') selector.classList.add('keluar');
            else selector.classList.remove('keluar');
            document.querySelectorAll('.type-btn').forEach(btn => btn.classList.toggle('active', btn.innerText.toLowerCase().includes(type)));
        }

        function showSuccess(data) {
            document.getElementById('defaultMessage').style.display = 'none';
            const resultDiv = document.getElementById('studentResult');
            resultDiv.style.display = 'block';
            document.getElementById('resultName').textContent = data.student.name;
            document.getElementById('resultClass').textContent = `${data.student.student_id} | ${data.student.class}`;
            document.getElementById('resultPhoto').src = data.student.photo_url || 'https://via.placeholder.com/150';
            const statusBadge = document.getElementById('resultStatus');
            statusBadge.className = `badge rounded-pill px-3 py-2 mt-2 bg-${currentType === 'masuk' ? 'success' : 'warning'}`;
            statusBadge.innerHTML = `<i class="fas fa-${currentType === 'masuk' ? 'sign-in-alt' : 'sign-out-alt'} me-1"></i>Absen ${currentType.toUpperCase()} Berhasil`;
            window.speechSynthesis.speak(new SpeechSynthesisUtterance(`Terima kasih ${data.student.name}`));
        }

        function startClock() {
            setInterval(() => {
                const now = new Date();
                const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                document.getElementById('clockTime').textContent = timeStr;
                document.getElementById('clockDate').textContent = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            }, 1000);
        }

        function toggleFullscreen() {
            if (!document.fullscreenElement) document.documentElement.requestFullscreen();
            else document.exitFullscreen();
        }
    </script>
</body>

</html>
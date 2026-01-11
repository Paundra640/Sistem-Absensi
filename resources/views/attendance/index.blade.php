@extends('layouts.app')

@section('title', 'Absensi Siswa')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-12 mb-4">
            <div class="d-grid">
                <a href="{{ route('attendance.kiosk') }}" target="_blank" class="btn btn-lg btn-primary p-4 shadow-sm"
                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <i class="fas fa-robot fa-2x mb-2 d-block"></i>
                    <span class="h4">Buka Mode Absensi Otomatis (Full Screen)</span>
                    <br>
                    <small>Scan QR & Wajah Bersamaan Tanpa Klik Tombol</small>
                </a>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0"><i class="fas fa-camera me-2"></i>Absensi Siswa dengan Webcam</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Webcam Section -->
                        <div class="col-md-6 mb-4">
                            <div class="text-center">
                                <video id="video" width="100%" height="300" autoplay class="mb-3"></video>
                                <img id="photoPreview" width="100%" height="300"
                                    style="display: none; object-fit: cover; border-radius: 15px;" class="mb-3">
                                <canvas id="canvas" style="display: none;"></canvas>
                                <div class="d-grid gap-2">
                                    <button id="startCamera" class="btn btn-success">
                                        <i class="fas fa-video me-2"></i>Nyalakan Kamera
                                    </button>
                                    <button id="capturePhoto" class="btn btn-primary" style="display: none;">
                                        <i class="fas fa-camera me-2"></i>Ambil Foto
                                    </button>
                                    <button id="retakePhoto" class="btn btn-warning" style="display: none;">
                                        <i class="fas fa-redo me-2"></i>Foto Ulang
                                    </button>
                                    <button id="recognizeFace" class="btn btn-info" style="display: none;">
                                        <i class="fas fa-search me-2"></i>Kenali Wajah
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Form Section -->
                        <div class="col-md-6">
                            <!-- Student Selection -->
                            <div class="mb-4">
                                <h5><i class="fas fa-user-graduate me-2"></i>Pilih Siswa</h5>

                                <!-- Tab Navigation -->
                                <ul class="nav nav-tabs" id="studentTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="manual-tab" data-bs-toggle="tab"
                                            data-bs-target="#manual" type="button" role="tab">
                                            <i class="fas fa-hand-pointer me-1"></i>Manual
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="barcode-tab" data-bs-toggle="tab"
                                            data-bs-target="#barcode" type="button" role="tab">
                                            <i class="fas fa-qrcode me-1"></i>QR Code
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="face-tab" data-bs-toggle="tab" data-bs-target="#face"
                                            type="button" role="tab">
                                            <i class="fas fa-user-check me-1"></i>Wajah
                                        </button>
                                    </li>
                                </ul>

                                <!-- Tab Content -->
                                <div class="tab-content mt-3" id="studentTabContent">
                                    <!-- Manual Selection -->
                                    <div class="tab-pane fade show active" id="manual" role="tabpanel">
                                        <select class="form-select" id="studentSelect" name="student_id">
                                            <option value="">Pilih Siswa</option>
                                            @foreach($students as $student)
                                                <option value="{{ $student->id }}" data-name="{{ $student->nama_siswa }}"
                                                    data-student-id="{{ $student->nis }}" data-class="{{ $student->kelas }}"
                                                    data-grade="{{ $student->tahun_ajaran }}">
                                                    {{ $student->nama_siswa }} - {{ $student->nis }} ({{ $student->kelas }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Barcode Scanner -->
                                    <div class="tab-pane fade" id="barcode" role="tabpanel">
                                        <div class="text-center">
                                            <div id="barcode-scanner" style="display: none;">
                                                <div id="qr-reader" style="width: 100%;"></div>
                                                <div class="mt-2">
                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        id="stopBarcodeScanner">
                                                        <i class="fas fa-stop me-1"></i>Stop Scanner
                                                    </button>
                                                </div>
                                            </div>
                                            <div id="barcode-controls">
                                                <button type="button" class="btn btn-primary" id="startBarcodeScanner">
                                                    <i class="fas fa-qrcode me-2"></i>Mulai Scan QR Code
                                                </button>
                                                <div class="mt-3">
                                                    <input type="text" class="form-control" id="manualBarcodeInput"
                                                        placeholder="Atau ketik kode QR manual">
                                                    <button type="button" class="btn btn-success btn-sm mt-2"
                                                        id="submitManualBarcode">
                                                        <i class="fas fa-check me-1"></i>Submit
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Face Recognition -->
                                    <div class="tab-pane fade" id="face" role="tabpanel">
                                        <div class="text-center">
                                            <p class="text-muted">Ambil foto terlebih dahulu, lalu klik "Kenali Wajah"</p>
                                            <button id="recognizeFaceTab" class="btn btn-info" style="display: none;">
                                                <i class="fas fa-search me-2"></i>Kenali Wajah
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Student Info Display -->
                            <div id="studentInfo" class="alert alert-info" style="display: none;">
                                <h6><i class="fas fa-info-circle me-2"></i>Informasi Siswa</h6>
                                <div id="studentDetails"></div>
                            </div>

                            <form id="attendanceForm" class="attendance-form">
                                @csrf
                                <input type="hidden" id="selectedStudentId" name="student_id">

                                <div class="mb-3">
                                    <label for="type" class="form-label">
                                        <i class="fas fa-clock me-2"></i>Jenis Absensi
                                    </label>
                                    <select class="form-select" id="type" name="type" required>
                                        <option value="">Pilih Jenis Absensi</option>
                                        <option value="masuk">Masuk</option>
                                        <option value="keluar">Keluar</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="location" class="form-label">
                                        <i class="fas fa-map-marker-alt me-2"></i>Lokasi
                                    </label>
                                    <select class="form-select" id="location" name="location">
                                        <option value="">Pilih Lokasi</option>
                                        @foreach($locationList as $loc)
                                            <option value="{{ $loc }}">{{ $loc }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" id="latitude" name="latitude">
                                    <input type="hidden" id="longitude" name="longitude">
                                    <small class="text-muted">Pilih lokasi absensi saat ini</small>
                                </div>

                                <div class="mb-3">
                                    <label for="notes" class="form-label">
                                        <i class="fas fa-sticky-note me-2"></i>Catatan
                                    </label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3"
                                        placeholder="Opsional"></textarea>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                                        <i class="fas fa-save me-2"></i>Simpan Absensi
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Current Time Display -->
                    <div class="row mt-4">
                        <div class="col-12 text-center">
                            <div class="alert alert-info">
                                <h5 class="mb-0">
                                    <i class="fas fa-clock me-2"></i>
                                    Waktu Sekarang: <span id="currentTime"></span>
                                </h5>
                            </div>
                        </div>
                    </div>

                    <!-- Today's Attendance Summary -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-calendar-day me-2"></i>Absensi Hari Ini</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-4">
                                            <div class="card bg-success text-white">
                                                <div class="card-body">
                                                    <h4 id="todayMasuk">0</h4>
                                                    <p class="mb-0">Masuk</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-danger text-white">
                                                <div class="card-body">
                                                    <h4 id="todayKeluar">0</h4>
                                                    <p class="mb-0">Keluar</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-info text-white">
                                                <div class="card-body">
                                                    <h4 id="todayTotal">0</h4>
                                                    <p class="mb-0">Total</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        let video = document.getElementById('video');
        let canvas = document.getElementById('canvas');
        let context = canvas.getContext('2d');
        let capturedPhoto = null;
        let stream = null;
        let faceApiLoaded = false;

        // Load Face API models
        async function loadFaceApiModels() {
            try {
                // await faceapi.nets.tinyFaceDetector.loadFromUri('/models');
                await faceapi.nets.ssdMobilenetv1.loadFromUri('/models');
                await faceapi.nets.faceLandmark68Net.loadFromUri('/models');
                await faceapi.nets.faceRecognitionNet.loadFromUri('/models');
                faceApiLoaded = true;
                console.log('Face API models loaded successfully');
            } catch (error) {
                console.error('Error loading Face API models:', error);
            }
        }

        // Initialize Face API
        loadFaceApiModels();

        // Update current time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('currentTime').textContent = timeString;
        }

        // Update time every second
        setInterval(updateTime, 1000);
        updateTime();

        // Load today's attendance stats
        async function loadTodayStats() {
            try {
                const response = await fetch('/api/attendance/today-stats');
                const data = await response.json();

                if (data.success) {
                    document.getElementById('todayMasuk').textContent = data.masuk;
                    document.getElementById('todayKeluar').textContent = data.keluar;
                    document.getElementById('todayTotal').textContent = data.total;
                }
            } catch (error) {
                console.error('Error loading today stats:', error);
            }
        }

        loadTodayStats();

        // Student selection handler
        document.getElementById('studentSelect').addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];

            if (selectedOption.value) {
                document.getElementById('selectedStudentId').value = selectedOption.value;

                const studentDetails = `
                                                <strong>Nama:</strong> ${selectedOption.dataset.name}<br>
                                                <strong>NIS:</strong> ${selectedOption.dataset.studentId}<br>
                                                <strong>Kelas:</strong> ${selectedOption.dataset.class}<br>
                                                <strong>Tingkat:</strong> ${selectedOption.dataset.grade}
                                            `;

                document.getElementById('studentDetails').innerHTML = studentDetails;
                document.getElementById('studentInfo').style.display = 'block';

                checkFormValidity();
            } else {
                document.getElementById('selectedStudentId').value = '';
                document.getElementById('studentInfo').style.display = 'none';
                checkFormValidity();
            }
        });

        // Start camera
        document.getElementById('startCamera').addEventListener('click', async function () {
            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 640 },
                        height: { ideal: 480 }
                    }
                });
                video.srcObject = stream;

                // Show video, hide preview
                video.style.display = 'block';
                document.getElementById('photoPreview').style.display = 'none';

                this.style.display = 'none';
                document.getElementById('capturePhoto').style.display = 'block';

                Swal.fire({
                    icon: 'success',
                    title: 'Kamera Aktif!',
                    text: 'Posisikan wajah siswa dan klik "Ambil Foto"',
                    timer: 2000,
                    showConfirmButton: false
                });
            } catch (err) {
                console.error('Error accessing camera:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengakses kamera. Pastikan browser memiliki izin kamera.'
                });
            }
        });

        // Capture photo
        document.getElementById('capturePhoto').addEventListener('click', function () {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0);

            capturedPhoto = canvas.toDataURL('image/png');

            // Show captured photo in IMG element and hide video
            const preview = document.getElementById('photoPreview');
            preview.src = capturedPhoto;
            preview.style.display = 'block';
            video.style.display = 'none';
            video.srcObject = null;

            // Stop camera stream
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }

            this.style.display = 'none';
            document.getElementById('retakePhoto').style.display = 'block';

            // Show recognize button if Face API is loaded
            if (faceApiLoaded) {
                document.getElementById('recognizeFace').style.display = 'inline-block';
            }

            checkFormValidity();

            Swal.fire({
                icon: 'success',
                title: 'Foto Berhasil Diambil!',
                text: 'Silakan pilih siswa atau gunakan pengenalan wajah',
                timer: 2000,
                showConfirmButton: false
            });
        });

        // Retake photo
        document.getElementById('retakePhoto').addEventListener('click', function () {
            capturedPhoto = null;
            document.getElementById('photoPreview').style.display = 'none';
            document.getElementById('video').style.display = 'none'; // Will be shown when start camera clicked

            // Immediately restart camera for better UX
            document.getElementById('startCamera').click();

            this.style.display = 'none';
            document.getElementById('recognizeFace').style.display = 'none';
            document.getElementById('recognizeFaceTab').style.display = 'none';
            document.getElementById('startCamera').style.display = 'block';
            checkFormValidity();
        });

        // Face recognition
        document.getElementById('recognizeFace').addEventListener('click', async function () {
            if (!faceApiLoaded) {
                Swal.fire('Error', 'Model belum dimuat', 'error');
                return;
            }

            if (!capturedPhoto) {
                Swal.fire('Error', 'Ambil foto dulu', 'error');
                return;
            }

            const btn = this;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
            btn.disabled = true;

            try {
                // Fetch image from base64
                const img = await faceapi.fetchImage(capturedPhoto);

                // Detect face
                const detection = await faceapi.detectSingleFace(img, new faceapi.SsdMobilenetv1Options())
                    .withFaceLandmarks()
                    .withFaceDescriptor();

                if (detection) {
                    const descriptor = Array.from(detection.descriptor);

                    // Send to backend
                    const response = await fetch('/api/recognize-face', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ face_descriptor: descriptor })
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Auto select student
                        const studentSelect = document.getElementById('studentSelect');
                        if (studentSelect) {
                            studentSelect.value = result.student.id;
                            studentSelect.dispatchEvent(new Event('change'));
                        }

                        // Switch tab
                        const manualTab = document.getElementById('manual-tab');
                        if (manualTab) manualTab.click();

                        Swal.fire({
                            icon: 'success',
                            title: 'Wajah Dikenali!',
                            html: `<strong>${result.student.name}</strong><br>Confidence: ${(result.student.confidence * 100).toFixed(1)}%`,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire('Gagal', 'Wajah tidak dikenali', 'warning');
                    }
                } else {
                    Swal.fire('Gagal', 'Wajah tidak terdeteksi di foto', 'warning');
                }
            } catch (error) {
                console.error(error);
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            } finally {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });

        // Location is now handled via a static dropdown list from admin settings

        // Check form validity
        function checkFormValidity() {
            const studentSelected = document.getElementById('selectedStudentId').value !== '';
            const photoTaken = capturedPhoto !== null;
            const typeSelected = document.getElementById('type').value !== '';

            document.getElementById('submitBtn').disabled = !(studentSelected && photoTaken && typeSelected);
        }

        // Type selection handler
        document.getElementById('type').addEventListener('change', checkFormValidity);

        // Submit form
        document.getElementById('attendanceForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            if (!capturedPhoto) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan!',
                    text: 'Silakan ambil foto terlebih dahulu'
                });
                return;
            }

            const formData = new FormData(this);
            formData.append('photo', capturedPhoto);

            // Show loading
            Swal.fire({
                title: 'Menyimpan...',
                text: 'Sedang memproses absensi siswa',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            try {
                const response = await fetch('{{ route("attendance.store") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        html: `
                                                        <strong>Absensi berhasil disimpan!</strong><br><br>
                                                        <strong>Siswa:</strong> ${result.data.student.name}<br>
                                                        <strong>NIS:</strong> ${result.data.student.student_id}<br>
                                                        <strong>Kelas:</strong> ${result.data.student.class}<br>
                                                        <strong>Jenis:</strong> ${result.data.attendance.type.toUpperCase()}
                                                    `,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // Reset form
                        this.reset();
                        capturedPhoto = null;
                        video.src = '';
                        document.getElementById('retakePhoto').style.display = 'none';
                        document.getElementById('recognizeFace').style.display = 'none';
                        document.getElementById('recognizeFaceTab').style.display = 'none';
                        document.getElementById('startCamera').style.display = 'block';
                        document.getElementById('studentInfo').style.display = 'none';
                        document.getElementById('selectedStudentId').value = '';
                        checkFormValidity();

                        // Reload today's stats
                        loadTodayStats();
                    });
                } else {
                    throw new Error(result.message || 'Terjadi kesalahan');
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: error.message || 'Terjadi kesalahan saat menyimpan absensi'
                });
            }
        });

        // Face recognition tab button (proxy to main button)
        document.getElementById('recognizeFaceTab').addEventListener('click', function () {
            document.getElementById('recognizeFace').click();
        });

        // Barcode Scanner Functions
        document.getElementById('startBarcodeScanner').addEventListener('click', function () {
            startBarcodeScanner();
        });

        document.getElementById('stopBarcodeScanner').addEventListener('click', function () {
            stopBarcodeScanner();
        });

        document.getElementById('submitManualBarcode').addEventListener('click', function () {
            const barcodeData = document.getElementById('manualBarcodeInput').value.trim();
            if (barcodeData) {
                processBarcodeData(barcodeData);
            } else {
                Swal.fire('Peringatan!', 'Masukkan kode barcode', 'warning');
            }
        });

        let html5QrCode = null;

        function startBarcodeScanner() {
            document.getElementById('barcode-controls').style.display = 'none';
            document.getElementById('barcode-scanner').style.display = 'block';

            html5QrCode = new Html5Qrcode("qr-reader");
            const config = { fps: 10, qrbox: { width: 250, height: 250 } };

            html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess)
                .catch(err => {
                    console.error(err);
                    Swal.fire('Error!', 'Tidak dapat mengakses kamera untuk QR Scanner', 'error');
                    stopBarcodeScanner();
                });
        }

        function onScanSuccess(decodedText, decodedResult) {
            if (html5QrCode) {
                processBarcodeData(decodedText);
                stopBarcodeScanner();
            }
        }

        function stopBarcodeScanner() {
            if (html5QrCode) {
                html5QrCode.stop().then(() => {
                    html5QrCode.clear();
                    document.getElementById('barcode-scanner').style.display = 'none';
                    document.getElementById('barcode-controls').style.display = 'block';
                    html5QrCode = null;
                }).catch(err => {
                    console.error("Failed to stop qr scanner", err);
                });
            } else {
                document.getElementById('barcode-scanner').style.display = 'none';
                document.getElementById('barcode-controls').style.display = 'block';
            }
        }

        async function processBarcodeData(barcodeData) {
            try {
                // First, validate the student via QR code
                const response = await fetch('{{ route("barcode.scan") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ barcode_data: barcodeData })
                });

                const result = await response.json();

                if (result.success) {
                    // Update UI with student info
                    const studentDetails = `
                                                    <strong>Nama:</strong> ${result.student.name}<br>
                                                    <strong>NIS:</strong> ${result.student.student_id}<br>
                                                    <strong>Kelas:</strong> ${result.student.class}<br>
                                                    <strong>Tingkat:</strong> ${result.student.grade}
                                                `;
                    document.getElementById('studentDetails').innerHTML = studentDetails;
                    document.getElementById('studentInfo').style.display = 'block';

                    // Select student in dropdown
                    const studentSelect = document.getElementById('studentSelect');
                    if (studentSelect) studentSelect.value = result.student.id;

                    // --- AUTOMATIC ATTENDANCE LOGIC ---
                    const attendanceType = document.getElementById('type').value;

                    if (!attendanceType) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Pilih Jenis Absensi!',
                            text: 'Silakan pilih Masuk atau Keluar terlebih dahulu.',
                            timer: 3000
                        });
                        return; // Stop here if type not selected
                    }

                    // Show local processing loading
                    Swal.fire({
                        title: 'Memproses Absensi...',
                        text: `Mencatat absensi ${attendanceType} untuk ${result.student.name}`,
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });

                    // Prepare payload
                    const payload = {
                        student_id: result.student.id,
                        type: attendanceType,
                        location: document.getElementById('location').value || '',
                        notes: 'Absensi Otomatis via QR Code',
                        // Photo is explicitly skipped for QR quick scan
                        photo: ''
                    };

                    // Send Attendance Store Request
                    const storeResponse = await fetch('{{ route("attendance.store") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    const storeResult = await storeResponse.json();

                    if (storeResult.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Absensi Berhasil!',
                            html: `
                                                            <strong>${storeResult.data.student.name}</strong><br>
                                                            ${storeResult.data.attendance.type.toUpperCase()} - ${new Date().toLocaleTimeString()}
                                                        `,
                            timer: 2000, // Quick close for next scan
                            showConfirmButton: false
                        }).then(() => {
                            // Reset optional UI states but KEEP type selected for rapid scanning
                            document.getElementById('studentInfo').style.display = 'none';
                            document.getElementById('selectedStudentId').value = '';
                            if (studentSelect) studentSelect.value = '';

                            // Refresh Stats
                            loadTodayStats();
                        });
                    } else {
                        // Handle duplicate attendance or other errors
                        Swal.fire({
                            icon: 'warning',
                            title: 'Gagal!',
                            text: storeResult.message,
                            timer: 3000
                        });
                    }

                } else {
                    Swal.fire('Error!', result.message, 'error');
                }
            } catch (error) {
                console.error('Error processing barcode:', error);
                Swal.fire('Error!', 'Terjadi kesalahan saat memproses barcode', 'error');
            }
        }

    </script>
@endsection
```
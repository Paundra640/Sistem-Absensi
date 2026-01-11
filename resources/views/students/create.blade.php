@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Tambah Data Siswa</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data"
                            id="createStudentForm">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="nis" class="form-label">NIS</label>
                                <input type="text" class="form-control" id="nis" name="nis" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kelas</label>
                                <input type="text" class="form-control" name="class" placeholder="Contoh: 12 RPL">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir <small class="text-muted">(Opsional)</small></label>
                                <input type="date" class="form-control" name="tanggal_lahir">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Foto Wajah (untuk Face Recognition) <small
                                        class="text-muted">(Opsional)</small></label>
                                <input type="file" class="form-control" id="photoInput" accept="image/*">
                                <input type="hidden" name="photo" id="photoBase64">
                                <div class="form-text">Upload foto wajah yang jelas (wajah tunggal, pencahayaan baik).</div>

                                <!-- Preview Image -->
                                <div class="mt-3 text-center" style="position: relative;">
                                    <img id="imagePreview"
                                        style="max-width: 100%; max-height: 300px; display: none; border-radius: 8px;"
                                        class="shadow-sm">
                                    <div id="loadingSpinner"
                                        style="display: none; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2 bg-white px-2 rounded">Memproses Wajah...</p>
                                    </div>
                                </div>
                                <div id="faceStatus" class="mt-2 text-center font-weight-bold"></div>
                            </div>

                            <!-- Hidden Field for Descriptor -->
                            <input type="hidden" name="face_descriptor" id="face_descriptor">

                            <button type="button" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save me-1"></i> Simpan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
{{--
<script src="https://unpkg.com/face-api.js@0.22.2/dist/face-api.min.js"></script> --}}
<script>
    let faceApiLoaded = false;

    // Load models
    async function loadModels() {
        const modelPath = '/models'; // Assumes models are in public/models
        try {
            await Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri(modelPath),
                faceapi.nets.faceLandmark68Net.loadFromUri(modelPath),
                faceapi.nets.faceRecognitionNet.loadFromUri(modelPath),
                faceapi.nets.ssdMobilenetv1.loadFromUri(modelPath) // Load SSD for better accuracy on upload
            ]);
            faceApiLoaded = true;
            console.log("FaceAPI Models Loaded");
        } catch (error) {
            console.error("Error loading FaceAPI models:", error);
            document.getElementById('faceStatus').innerHTML = '<span class="text-danger">Gagal memuat model pengenalan wajah. Pastikan folder /models ada di public.</span>';
        }
    }

    // Run on load
    document.addEventListener('DOMContentLoaded', loadModels);

    // Handle File Input
    document.getElementById('photoInput').addEventListener('change', async function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
        const spinner = document.getElementById('loadingSpinner');
        const status = document.getElementById('faceStatus');
        const submitBtn = document.getElementById('submitBtn');
        const descriptorInput = document.getElementById('face_descriptor');

        // Reset
        preview.style.display = 'none';
        submitBtn.disabled = true;
        descriptorInput.value = '';
        status.innerHTML = '';

        if (!faceApiLoaded) {
            status.innerHTML = '<span class="text-warning">Tunggu sebentar, model sedang dimuat...</span>';
            await new Promise(r => setTimeout(r, 1000));
            if (!faceApiLoaded) {
                status.innerHTML = '<span class="text-danger">Model gagal dimuat. Refresh halaman.</span>';
                return;
            }
        }

        if (file) {
            // Convert to Base64 for preview and usage
            const reader = new FileReader();

            reader.onload = async function (e) {
                const imgData = e.target.result;
                preview.src = imgData;
                preview.style.display = 'inline-block';

                // ALWAYS save the photo Base64, regardless of face detection
                document.getElementById('photoBase64').value = imgData;

                spinner.style.display = 'block';
                status.innerHTML = '<span class="text-info">Mendeteksi wajah...</span>';

                try {
                    // Create an HTMLImageElement from the source
                    const img = await faceapi.fetchImage(imgData);

                    // Detect Face
                    const detection = await faceapi.detectSingleFace(img, new faceapi.SsdMobilenetv1Options())
                        .withFaceLandmarks()
                        .withFaceDescriptor();

                    if (detection) {
                        const descriptor = detection.descriptor;
                        const descriptorArray = Array.from(descriptor);

                        // Set Hidden Input for Descriptor
                        descriptorInput.value = JSON.stringify(descriptorArray);

                        spinner.style.display = 'none';
                        status.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Wajah terdeteksi! Foto sudah siap.</span>';
                        submitBtn.disabled = false;
                    } else {
                        spinner.style.display = 'none';
                        status.innerHTML = '<span class="text-warning"><i class="fas fa-exclamation-circle"></i> Wajah tidak terdeteksi. Foto tetap akan disimpan (tanpa face recognition).</span>';
                        submitBtn.disabled = false; // Allow submit even without face detection
                    }

                } catch (err) {
                    console.error(err);
                    spinner.style.display = 'none';
                    status.innerHTML = '<span class="text-warning">Gagal memproses wajah. Foto tetap akan disimpan (tanpa face recognition).</span>';
                    submitBtn.disabled = false; // Allow submit on error
                }
            }

            reader.readAsDataURL(file);
        }
    });

    // Handle Form Submit for Base64 transformation
    document.getElementById('createStudentForm').addEventListener('submit', function (e) {
        // The controller expects 'photo' as a Base64 string?
        // Let's check the controller logic.
        // Step 198: 
        // $imageData = $request->photo;
        // $imageData = str_replace('data:image/png;base64,', '', $imageData);

        // If I submit a FILE input, `$request->photo` will be an instance of UploadedFile, NOT a string.
        // So `str_replace` will fail or give unexpected result.

        // Fix: I should intercept the submit, convert the file to base64, put it in a hidden input, and remove the file input name attribute?
        // OR, I should update the Controller to handle File Uploads properly.

        // Since I already updated the controller for JSON, I should probably check the photo handling there.
        // The controller logic Step 198 is definitely designed for Base64 string (from canvas).

        // Proposed fix: 
        // 1. Change file input name to 'photo_file'.
        // 2. Add hidden input name 'photo'.
        // 3. On file select, populate 'photo' with the Base64 dataURL (which I already have in reader.onload).
    });

    // Handle button click for AJAX submission
    document.getElementById('submitBtn').addEventListener('click', async function() {
        console.log('Submit button clicked');
        
        const formData = {
            name: document.querySelector('input[name="name"]').value,
            nis: document.querySelector('input[name="nis"]').value,
            class: document.querySelector('input[name="class"]').value || '',
            tanggal_lahir: document.querySelector('input[name="tanggal_lahir"]').value || '',
            photo: document.getElementById('photoBase64').value || '',
            face_descriptor: document.getElementById('face_descriptor').value || ''
        };

        // Show loading
        Swal.fire({
            title: 'Menyimpan Data...',
            html: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {
            const response = await fetch('{{ route("students.store") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    html: `
                        <div style="text-align: left;">
                            <p><strong>Data siswa berhasil disimpan!</strong></p>
                            <hr>
                            <p><i class="fas fa-user"></i> <strong>Nama:</strong> ${result.data.nama_siswa}</p>
                            <p><i class="fas fa-id-card"></i> <strong>NIS:</strong> ${result.data.nis}</p>
                            <p><i class="fas fa-school"></i> <strong>Kelas:</strong> ${result.data.kelas || '-'}</p>
                            ${result.data.tanggal_lahir ? `<p><i class="fas fa-calendar"></i> <strong>Tanggal Lahir:</strong> ${result.data.tanggal_lahir}</p>` : ''}
                            ${result.data.photo_path ? '<p><i class="fas fa-camera text-success"></i> Foto tersimpan</p>' : '<p><i class="fas fa-camera text-muted"></i> Tanpa foto</p>'}
                            ${result.data.face_descriptor ? '<p><i class="fas fa-brain text-success"></i> Face recognition aktif</p>' : '<p><i class="fas fa-brain text-muted"></i> Face recognition tidak aktif</p>'}
                        </div>
                    `,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#28a745'
                }).then(() => {
                    window.location.href = '{{ route("students.index") }}';
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: result.message,
                    confirmButtonColor: '#dc3545'
                });
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Terjadi kesalahan saat menyimpan data',
                confirmButtonColor: '#dc3545'
            });
        }
    });
</script>
@endsection
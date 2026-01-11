@extends('layouts.app')

@section('title', 'Manajemen Barcode Siswa')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-qrcode me-2"></i>Manajemen QR Code Siswa</h4>
                        <div>
                            <button type="button" class="btn btn-success btn-sm" id="generateAllBtn">
                                <i class="fas fa-magic me-1"></i>Generate Semua
                            </button>
                            <button type="button" class="btn btn-info btn-sm"
                                onclick="window.open('{{ route('barcode.print-all') }}', '_blank')">
                                <i class="fas fa-print me-1"></i>Cetak Semua
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th>Kelas</th>
                                    <th>Status QR Code</th>
                                    <th>QR Code Preview</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $index => $student)
                                    <tr>
                                        <td>{{ $students->firstItem() + $index }}</td>
                                        <td>{{ $student->nama_siswa }}</td>
                                        <td>{{ $student->nis }}</td>
                                        <td>{{ $student->kelas }}</td>
                                        <td>
                                            @if($student->barcode_data)
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Sudah Ada
                                                </span>
                                            @else
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-times me-1"></i>Belum Ada
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($student->barcode_data)
                                                <img src="{{ asset('storage/barcodes/qrcode_' . $student->nis . '.svg') }}"
                                                    alt="QR Code" style="height: 50px; width: 50px;"
                                                    onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIHZpZXdCb3g9IjAgMCA1MCA1MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIGZpbGw9IiNmOGY5ZmEiLz48dGV4dCB4PSIyNSIgeT0iMjUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSI4IiBmaWxsPSIjNmM3NTdkIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5ObyBRUjwvdGV4dD48L3N2Zz4='">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-primary"
                                                    onclick="generateBarcode({{ $student->id }})">
                                                    <i class="fas fa-magic"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-success"
                                                    onclick="window.open('{{ route('barcode.print-card', $student->id) }}', '_blank')">
                                                    <i class="fas fa-print"></i>
                                                </button>
                                                @if($student->barcode_data)
                                                    <a href="{{ route('barcode.download', $student->id) }}"
                                                        class="btn btn-sm btn-info">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $students->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Barcode Info Modal -->
    <div class="modal fade" id="barcodeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Informasi QR Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div id="barcodeContent">
                        <!-- Barcode content will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function generateBarcode(studentId) {
            Swal.fire({
                title: 'Generate QR Code',
                text: 'Membuat QR Code untuk siswa ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Generate!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Generating...',
                        text: 'Sedang membuat QR Code',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    fetch(`/barcode/generate/${studentId}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: data.message,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error!', data.message, 'error');
                            }
                        })
                        .catch(error => {
                            Swal.fire('Error!', 'Terjadi kesalahan saat generate barcode', 'error');
                        });
                }
            });
        }

        document.getElementById('generateAllBtn').addEventListener('click', function () {
            Swal.fire({
                title: 'Generate Semua QR Code',
                text: 'Ini akan membuat QR Code untuk semua siswa. Lanjutkan?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Generate Semua!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Generating...',
                        text: 'Sedang membuat QR Code untuk semua siswa',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    fetch('/barcode/generate-all', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: data.message,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error!', data.message, 'error');
                            }
                        })
                        .catch(error => {
                            Swal.fire('Error!', 'Terjadi kesalahan saat generate barcode', 'error');
                        });
                }
            });
        });
    </script>
@endsection
@extends('layouts.app')

@section('title', 'Riwayat Absensi')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Absensi</h4>
                        <a href="{{ route('attendance.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus me-1"></i>Absensi Baru
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <form method="GET" action="{{ route('attendance.history') }}" class="row g-3">
                                <div class="col-md-3">
                                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date"
                                        value="{{ request('start_date') }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="end_date" class="form-label">Tanggal Akhir</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date"
                                        value="{{ request('end_date') }}">
                                </div>
                                <div class="col-md-2">
                                    <label for="type" class="form-label">Jenis</label>
                                    <select class="form-select" id="type" name="type">
                                        <option value="">Semua</option>
                                        <option value="masuk" {{ request('type') == 'masuk' ? 'selected' : '' }}>Masuk
                                        </option>
                                        <option value="keluar" {{ request('type') == 'keluar' ? 'selected' : '' }}>Keluar
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="search" class="form-label">Cari Nama</label>
                                    <input type="text" class="form-control" id="search" name="search" placeholder="Nama..."
                                        value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search me-1"></i>Filter
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Export Buttons -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('attendance.export', request()->query()) }}"
                                        class="btn btn-success btn-sm">
                                        <i class="fas fa-file-excel me-1"></i>Export Excel
                                    </a>
                                    @if(request()->hasAny(['start_date', 'end_date', 'type', 'search']))
                                        <a href="{{ route('attendance.history') }}" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-times me-1"></i>Reset Filter
                                        </a>
                                    @endif
                                </div>
                                <div class="d-flex gap-2" id="bulkActions" style="display: none !important;">
                                    <button type="button" class="btn btn-danger btn-sm" id="bulkDeleteBtn">
                                        <i class="fas fa-trash me-1"></i>Hapus Terpilih
                                    </button>
                                    <button type="button" class="btn btn-info btn-sm" id="bulkExportBtn">
                                        <i class="fas fa-download me-1"></i>Export Terpilih
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($attendances->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>
                                            <input type="checkbox" id="selectAll" class="form-check-input">
                                        </th>
                                        <th>No</th>
                                        <th>Foto</th>
                                        <th>Nama</th>
                                        <th>ID Karyawan</th>
                                        <th>Jenis</th>
                                        <th>Waktu</th>
                                        <th>Lokasi</th>
                                        <th>Catatan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attendances as $index => $attendance)
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="form-check-input attendance-checkbox"
                                                    value="{{ $attendance->id }}">
                                            </td>
                                            <td>{{ $attendances->firstItem() + $index }}</td>
                                            <td>
                                                <img src="{{ asset('storage/' . $attendance->photo_path) }}" alt="Foto Absensi"
                                                    class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;"
                                                    data-bs-toggle="modal" data-bs-target="#photoModal{{ $attendance->id }}"
                                                    role="button">
                                            </td>
                                            <td>{{ $attendance->name }}</td>
                                            <td>{{ $attendance->employee_id ?? '-' }}</td>
                                            <td>
                                                <span class="badge {{ $attendance->type == 'masuk' ? 'bg-success' : 'bg-danger' }}">
                                                    <i
                                                        class="fas {{ $attendance->type == 'masuk' ? 'fa-sign-in-alt' : 'fa-sign-out-alt' }} me-1"></i>
                                                    {{ ucfirst($attendance->type) }}
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $attendance->clock_time->format('d/m/Y') }}<br>
                                                    {{ $attendance->clock_time->format('H:i:s') }}
                                                </small>
                                            </td>
                                            <td>{{ $attendance->location ?? '-' }}</td>
                                            <td>{{ $attendance->notes ?? '-' }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                                        data-bs-toggle="modal" data-bs-target="#photoModal{{ $attendance->id }}">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                                        onclick="deleteAttendance({{ $attendance->id }})">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Photo Modal -->
                                        <div class="modal fade" id="photoModal{{ $attendance->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Foto Absensi - {{ $attendance->name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <img src="{{ asset('storage/' . $attendance->photo_path) }}"
                                                            alt="Foto Absensi" class="img-fluid rounded">
                                                        <div class="mt-3">
                                                            <p class="mb-1"><strong>Waktu:</strong>
                                                                {{ $attendance->clock_time->format('d/m/Y H:i:s') }}</p>
                                                            <p class="mb-1"><strong>Jenis:</strong> {{ ucfirst($attendance->type) }}
                                                            </p>
                                                            @if($attendance->location)
                                                                <p class="mb-0"><strong>Lokasi:</strong> {{ $attendance->location }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $attendances->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">
                                @if(request()->hasAny(['start_date', 'end_date', 'type', 'search']))
                                    Tidak ada data absensi sesuai filter
                                @else
                                    Belum ada data absensi
                                @endif
                            </h5>
                            <p class="text-muted">
                                @if(request()->hasAny(['start_date', 'end_date', 'type', 'search']))
                                    Coba ubah filter pencarian Anda
                                @else
                                    Silakan lakukan absensi pertama Anda
                                @endif
                            </p>
                            @if(!request()->hasAny(['start_date', 'end_date', 'type', 'search']))
                                <a href="{{ route('attendance.index') }}" class="btn btn-primary">
                                    <i class="fas fa-camera me-2"></i>Mulai Absensi
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    @if($attendances->count() > 0)
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-sign-in-alt fa-2x mb-2"></i>
                        <h4>{{ $summary['masuk'] }}</h4>
                        <p class="mb-0">Total Masuk</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-sign-out-alt fa-2x mb-2"></i>
                        <h4>{{ $summary['keluar'] }}</h4>
                        <p class="mb-0">Total Keluar</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-day fa-2x mb-2"></i>
                        <h4>{{ $summary['today'] }}</h4>
                        <p class="mb-0">Hari Ini</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line fa-2x mb-2"></i>
                        <h4>{{ $attendances->total() }}</h4>
                        <p class="mb-0">Total Absensi</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
    <script>
        // Bulk actions functionality
        document.getElementById('selectAll').addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('.attendance-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            toggleBulkActions();
        });

        document.querySelectorAll('.attendance-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', toggleBulkActions);
        });

        function toggleBulkActions() {
            const checkedBoxes = document.querySelectorAll('.attendance-checkbox:checked');
            const bulkActions = document.getElementById('bulkActions');

            if (checkedBoxes.length > 0) {
                bulkActions.style.display = 'flex';
            } else {
                bulkActions.style.display = 'none';
            }
        }

        // Delete single attendance
        function deleteAttendance(id) {
            Swal.fire({
                title: 'Hapus Absensi?',
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/attendance/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Dihapus!', data.message, 'success').then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error!', data.message, 'error');
                            }
                        })
                        .catch(error => {
                            Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data', 'error');
                        });
                }
            });
        }

        // Bulk delete
        document.getElementById('bulkDeleteBtn').addEventListener('click', function () {
            const checkedBoxes = document.querySelectorAll('.attendance-checkbox:checked');
            const ids = Array.from(checkedBoxes).map(cb => cb.value);

            Swal.fire({
                title: `Hapus ${ids.length} Absensi?`,
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus Semua!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('/attendance/bulk-delete', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ ids: ids })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Dihapus!', data.message, 'success').then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error!', data.message, 'error');
                            }
                        })
                        .catch(error => {
                            Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data', 'error');
                        });
                }
            });
        });

        // Bulk export
        document.getElementById('bulkExportBtn').addEventListener('click', function () {
            const checkedBoxes = document.querySelectorAll('.attendance-checkbox:checked');
            const ids = Array.from(checkedBoxes).map(cb => cb.value);

            if (ids.length > 0) {
                const params = new URLSearchParams(window.location.search);
                params.set('ids', ids.join(','));

                window.location.href = '{{ route("attendance.export") }}?' + params.toString();
            }
        });
    </script>
@endsection
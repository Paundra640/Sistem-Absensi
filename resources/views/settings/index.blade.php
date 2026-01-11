@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-cog me-2"></i>Pengaturan Sistem</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- General Settings -->
                    <div class="col-md-6">
                        <h5 class="mb-3"><i class="fas fa-sliders-h me-2"></i>Pengaturan Umum</h5>
                        <form action="{{ route('settings.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label for="app_name" class="form-label">Nama Aplikasi</label>
                                <input type="text" class="form-control" id="app_name" name="app_name" 
                                       value="{{ $settings['app_name'] }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="kiosk_location" class="form-label">Lokasi Kiosk (Untuk Absensi Otomatis)</label>
                                <input type="text" class="form-control" id="kiosk_location" name="kiosk_location" 
                                       placeholder="Contoh: Gerbang Sekolah, Lab Komputer"
                                       value="{{ $settings['kiosk_location'] }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="available_locations" class="form-label">Daftar Lokasi (Pisahkan dengan koma)</label>
                                <textarea class="form-control" id="available_locations" name="available_locations" 
                                          rows="2" placeholder="Gerbang Sekolah, Aula, Lab Komputer">{{ $settings['available_locations'] }}</textarea>
                                <small class="text-muted">Gunakan daftar ini untuk pilihan lokasi di halaman absensi manual.</small>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="working_hours_start" class="form-label">Jam Kerja Mulai</label>
                                        <input type="time" class="form-control" id="working_hours_start" 
                                               name="working_hours_start" value="{{ $settings['working_hours_start'] }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="working_hours_end" class="form-label">Jam Kerja Selesai</label>
                                        <input type="time" class="form-control" id="working_hours_end" 
                                               name="working_hours_end" value="{{ $settings['working_hours_end'] }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="max_photo_size" class="form-label">Ukuran Maksimal Foto</label>
                                <select class="form-select" id="max_photo_size" name="max_photo_size" required>
                                    <option value="1MB" {{ $settings['max_photo_size'] == '1MB' ? 'selected' : '' }}>1 MB</option>
                                    <option value="2MB" {{ $settings['max_photo_size'] == '2MB' ? 'selected' : '' }}>2 MB</option>
                                    <option value="5MB" {{ $settings['max_photo_size'] == '5MB' ? 'selected' : '' }}>5 MB</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="backup_retention_days" class="form-label">Lama Penyimpanan Backup (Hari)</label>
                                <input type="number" class="form-control" id="backup_retention_days" 
                                       name="backup_retention_days" value="{{ $settings['backup_retention_days'] }}" 
                                       min="1" max="365" required>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="auto_backup_enabled" 
                                           name="auto_backup_enabled" value="1" 
                                           {{ $settings['auto_backup_enabled'] ? 'checked' : '' }}>
                                    <label class="form-check-label" for="auto_backup_enabled">
                                        Aktifkan Backup Otomatis Harian
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Pengaturan
                            </button>
                        </form>
                    </div>

                    <!-- System Tools -->
                    <div class="col-md-6">
                        <h5 class="mb-3"><i class="fas fa-tools me-2"></i>Tools Sistem</h5>
                        
                        <!-- Backup Section -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-database me-2"></i>Backup Database</h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">Buat backup database untuk keamanan data.</p>
                                <button type="button" class="btn btn-success btn-sm" id="createBackupBtn">
                                    <i class="fas fa-download me-1"></i>Buat Backup
                                </button>
                                <button type="button" class="btn btn-info btn-sm" id="listBackupsBtn">
                                    <i class="fas fa-list me-1"></i>Lihat Backup
                                </button>
                            </div>
                        </div>

                        <!-- Cache Section -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-memory me-2"></i>Cache Sistem</h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">Bersihkan cache untuk meningkatkan performa.</p>
                                <button type="button" class="btn btn-warning btn-sm" id="clearCacheBtn">
                                    <i class="fas fa-broom me-1"></i>Bersihkan Cache
                                </button>
                            </div>
                        </div>

                        <!-- System Info -->
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Sistem</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <td>Laravel Version</td>
                                        <td>{{ app()->version() }}</td>
                                    </tr>
                                    <tr>
                                        <td>PHP Version</td>
                                        <td>{{ PHP_VERSION }}</td>
                                    </tr>
                                    <tr>
                                        <td>Database</td>
                                        <td>{{ config('database.default') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Storage Path</td>
                                        <td>{{ storage_path() }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Backup List Modal -->
<div class="modal fade" id="backupModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Daftar Backup Database</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="backupList">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p>Memuat daftar backup...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Create backup
document.getElementById('createBackupBtn').addEventListener('click', function() {
    const btn = this;
    const originalText = btn.innerHTML;
    
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Membuat Backup...';
    btn.disabled = true;
    
    fetch('{{ route("settings.backup") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Berhasil!', data.message, 'success');
        } else {
            Swal.fire('Error!', data.message, 'error');
        }
    })
    .catch(error => {
        Swal.fire('Error!', 'Terjadi kesalahan saat membuat backup', 'error');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
});

// List backups
document.getElementById('listBackupsBtn').addEventListener('click', function() {
    const modal = new bootstrap.Modal(document.getElementById('backupModal'));
    modal.show();
    
    fetch('{{ route("settings.backups") }}')
    .then(response => response.json())
    .then(data => {
        let html = '';
        
        if (data.length > 0) {
            html = '<div class="table-responsive"><table class="table table-hover"><thead><tr><th>Nama File</th><th>Ukuran</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>';
            
            data.forEach(backup => {
                html += `
                    <tr>
                        <td>${backup.filename}</td>
                        <td>${backup.size}</td>
                        <td>${backup.created_at}</td>
                        <td>
                            <a href="/settings/backup/download/${backup.filename}" class="btn btn-sm btn-primary">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
        } else {
            html = '<div class="text-center text-muted"><i class="fas fa-inbox fa-3x mb-3"></i><p>Belum ada backup yang tersedia</p></div>';
        }
        
        document.getElementById('backupList').innerHTML = html;
    })
    .catch(error => {
        document.getElementById('backupList').innerHTML = '<div class="alert alert-danger">Gagal memuat daftar backup</div>';
    });
});

// Clear cache
document.getElementById('clearCacheBtn').addEventListener('click', function() {
    const btn = this;
    const originalText = btn.innerHTML;
    
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Membersihkan...';
    btn.disabled = true;
    
    fetch('{{ route("settings.clear-cache") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Berhasil!', data.message, 'success');
        } else {
            Swal.fire('Error!', data.message, 'error');
        }
    })
    .catch(error => {
        Swal.fire('Error!', 'Terjadi kesalahan saat membersihkan cache', 'error');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
});
</script>
@endsection
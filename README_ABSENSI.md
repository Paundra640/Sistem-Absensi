# Sistem Absensi dengan Webcam

Aplikasi web untuk melakukan absensi menggunakan webcam yang dibangun dengan Laravel.

## Fitur

- ✅ **Absensi dengan Webcam** - Capture foto real-time
- ✅ **Absensi dengan Barcode** - Scan barcode siswa untuk absensi otomatis
- ✅ **Pengenalan Wajah** - Face recognition untuk identifikasi siswa
- ✅ **Dashboard Admin** - Statistik dan grafik absensi
- ✅ **Riwayat Absensi** - Dengan filter dan pencarian
- ✅ **Export Excel** - Laporan absensi dalam format Excel
- ✅ **REST API** - Untuk integrasi dengan aplikasi lain
- ✅ **Manajemen Barcode** - Generate dan cetak kartu ID siswa
- ✅ **Form Lengkap** - Data siswa, jenis absensi, lokasi, catatan
- ✅ **Tampilan Responsif** - Bootstrap 5 dengan design modern
- ✅ **Statistik Real-time** - Grafik dan chart interaktif
- ✅ **Modal Preview** - Preview foto absensi

## Teknologi

- **Backend**: Laravel 12
- **Frontend**: Bootstrap 5, JavaScript (Webcam API), Chart.js
- **Barcode**: Picqer PHP Barcode Generator (SVG format)
- **Barcode Scanner**: Quagga.js untuk scanning barcode
- **Face Recognition**: Face-api.js untuk pengenalan wajah
- **Database**: MySQL
- **Storage**: Local Storage untuk foto dan barcode
- **Export**: Maatwebsite Excel

## Halaman & Fitur

### 1. Dashboard Admin (`/dashboard`)
- Statistik total absensi
- Grafik absensi 7 hari terakhir
- Chart jenis absensi (masuk/keluar)
- Daftar absensi terbaru

### 2. Halaman Absensi (`/`)
- Interface webcam real-time
- Form absensi lengkap
- Validasi client-side dan server-side
- Real-time clock display

### 3. Riwayat Absensi (`/history`)
- Tabel riwayat dengan foto
- Filter berdasarkan tanggal, jenis, nama
- Export ke Excel
- Pagination dan statistik
- Modal detail foto

### 4. Manajemen Barcode (`/barcode`)
- Generate barcode untuk siswa
- Cetak kartu ID individual atau massal
- Download barcode dalam format SVG
- Preview barcode di tabel manajemen

### 5. REST API (`/api/attendance`)
- `GET /api/attendance` - List absensi dengan filter
- `POST /api/attendance` - Simpan absensi baru
- `GET /api/attendance/{id}` - Detail absensi
- `GET /api/attendance/statistics` - Statistik absensi
- `POST /barcode/scan` - Scan barcode untuk identifikasi siswa

## Instalasi

1. Clone atau download project
2. Install dependencies:
   ```bash
   composer install
   composer require picqer/php-barcode-generator
   ```

3. Setup environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Konfigurasi database di file `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database
   DB_USERNAME=username
   DB_PASSWORD=password
   ```

5. Jalankan migrasi:
   ```bash
   php artisan migrate
   ```

6. Buat symbolic link untuk storage:
   ```bash
   php artisan storage:link
   ```

7. Jalankan server:
   ```bash
   php artisan serve
   ```

8. Akses aplikasi di: http://127.0.0.1:8000

## Cara Penggunaan

### Dashboard Admin
1. Akses `/dashboard` untuk melihat statistik
2. Lihat grafik absensi harian dan bulanan
3. Monitor absensi terbaru

### Melakukan Absensi
1. Buka halaman utama aplikasi (`/`)
2. Pilih metode absensi:
   - **Manual**: Pilih siswa dari dropdown
   - **Barcode**: Scan barcode kartu siswa atau input manual
   - **Face Recognition**: Gunakan pengenalan wajah otomatis
3. Klik "Nyalakan Kamera" untuk mengaktifkan webcam
4. Posisikan wajah dan klik "Ambil Foto"
5. Isi form absensi lengkap
6. Klik "Simpan Absensi"

### Mengelola Barcode Siswa
1. Akses `/barcode` untuk manajemen barcode
2. Klik "Generate" untuk membuat barcode individual
3. Klik "Generate Semua" untuk membuat barcode semua siswa
4. Klik "Cetak" untuk mencetak kartu ID siswa
5. Klik "Download" untuk mengunduh file barcode SVG

### Melihat Riwayat
1. Klik menu "Riwayat" di navbar
2. Gunakan filter untuk mencari data spesifik
3. Klik "Export Excel" untuk download laporan
4. Klik foto untuk melihat detail dalam modal

### Menggunakan API
```bash
# Get all attendances
curl -X GET http://localhost:8000/api/attendance

# Get attendances with filter
curl -X GET "http://localhost:8000/api/attendance?start_date=2024-01-01&type=masuk"

# Create new attendance
curl -X POST http://localhost:8000/api/attendance \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "employee_id": "EMP001",
    "type": "masuk",
    "photo": "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAA...",
    "location": "Kantor Pusat"
  }'

# Get statistics
curl -X GET http://localhost:8000/api/attendance/statistics
```

## Struktur Database

### Tabel `users` (Siswa)

| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| username | varchar(255) | Username siswa |
| nama_siswa | varchar(255) | Nama lengkap siswa |
| nis | varchar(255) | Nomor Induk Siswa |
| kelas | varchar(255) | Kelas siswa |
| tahun_ajaran | varchar(255) | Tahun ajaran |
| role | varchar(255) | Role (siswa/admin) |
| barcode_data | varchar(255) | Data barcode unik siswa |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diupdate |

### Tabel `attendances`

| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | Foreign key ke tabel users |
| name | varchar(255) | Nama lengkap |
| employee_id | varchar(255) | ID karyawan (nullable) |
| type | enum('masuk','keluar') | Jenis absensi |
| photo_path | varchar(255) | Path foto absensi |
| clock_time | timestamp | Waktu absensi |
| location | varchar(255) | Lokasi (nullable) |
| notes | text | Catatan (nullable) |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diupdate |

## Fitur Export Excel

Export laporan absensi dalam format Excel dengan fitur:
- Filter berdasarkan tanggal, jenis absensi
- Header yang rapi dan terformat
- Data lengkap termasuk foto path
- Nama file otomatis dengan timestamp

## API Documentation

### Authentication
Saat ini API tidak memerlukan authentication, namun bisa ditambahkan Laravel Sanctum untuk production.

### Response Format
```json
{
  "success": true,
  "message": "Success message",
  "data": {
    // response data
  }
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error message",
  "errors": {
    // validation errors
  }
}
```

## Fitur Barcode System

### Generate Barcode
- Format barcode: CODE_128
- Data format: `SCH_{NIS}_{HASH}`
- File format: SVG (tidak memerlukan GD extension)
- Auto-generate untuk semua siswa
- Unique hash berdasarkan NIS + nama + app key

### Kartu ID Siswa
- Desain kartu ID profesional
- Ukuran standar: 85.6mm x 53.98mm
- Informasi lengkap: nama, NIS, kelas, tahun ajaran
- Barcode terintegrasi untuk scanning
- Print-ready format

### Barcode Scanner
- Menggunakan Quagga.js library
- Support multiple barcode formats
- Real-time camera scanning
- Manual input barcode option
- Auto-select siswa setelah scan berhasil

## Fitur Webcam

- Menggunakan `navigator.mediaDevices.getUserMedia()` API
- Resolusi optimal: 640x480
- Format foto: PNG (base64)
- Auto-stop camera setelah capture
- Fitur retake foto
- Error handling untuk akses kamera

## Browser Support

- Chrome 53+
- Firefox 36+
- Safari 11+
- Edge 12+

**Note**: Webcam memerlukan HTTPS untuk production atau localhost untuk development.

## Keamanan

- CSRF protection pada semua form
- Validasi input server-side dan client-side
- Sanitasi nama file foto
- Storage foto di folder terproteksi
- API rate limiting (bisa ditambahkan)

## Customization

### Mengubah Resolusi Webcam
Edit di `resources/views/attendance/index.blade.php`:
```javascript
stream = await navigator.mediaDevices.getUserMedia({ 
    video: { 
        width: { ideal: 1280 },
        height: { ideal: 720 }
    } 
});
```

### Menambah Field Database
1. Buat migrasi baru
2. Update model Attendance
3. Update form dan validasi
4. Update API controller

### Mengubah Theme Dashboard
Edit CSS di `resources/views/layouts/app.blade.php` untuk mengubah warna dan style.

## Troubleshooting

### Kamera tidak bisa diakses
- Pastikan browser memiliki permission untuk camera
- Gunakan HTTPS atau localhost
- Cek apakah kamera sedang digunakan aplikasi lain

### Foto tidak tersimpan
- Pastikan folder `storage/app/public/attendance_photos` ada
- Jalankan `php artisan storage:link`
- Cek permission folder storage

### Error database
- Pastikan konfigurasi database benar
- Jalankan `php artisan migrate`
- Cek apakah tabel `attendances` sudah ada

### Export Excel error
- Pastikan package `maatwebsite/excel` terinstall
- Cek permission folder storage
- Pastikan PHP extension `zip` aktif

## Performance Tips

1. **Optimasi Foto**: Kompres foto sebelum disimpan
2. **Database Index**: Tambah index pada kolom yang sering diquery
3. **Caching**: Gunakan Redis untuk cache statistik
4. **CDN**: Gunakan CDN untuk asset static

## License

Open source - silakan digunakan dan dimodifikasi sesuai kebutuhan.
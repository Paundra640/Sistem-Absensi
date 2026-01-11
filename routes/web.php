<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\StudentController;

Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
Route::get('/kiosk', function () {
    return view('attendance.kiosk');
})->name('attendance.kiosk');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
Route::get('/history', [AttendanceController::class, 'history'])->name('attendance.history');
Route::get('/export', [AttendanceController::class, 'export'])->name('attendance.export');
Route::delete('/attendance/{id}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
Route::post('/attendance/bulk-delete', [AttendanceController::class, 'bulkDelete'])->name('attendance.bulk-delete');
Route::post('/attendance/recognize-face', [AttendanceController::class, 'getStudentByFace'])->name('attendance.recognize-face');

// API routes for attendance stats
Route::get('/api/attendance/today-stats', [AttendanceController::class, 'getTodayStats'])->name('api.attendance.today-stats');

// Settings routes
Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
Route::post('/settings/backup', [SettingsController::class, 'backup'])->name('settings.backup');
Route::get('/settings/backups', [SettingsController::class, 'listBackups'])->name('settings.backups');
Route::get('/settings/backup/download/{filename}', [SettingsController::class, 'downloadBackup'])->name('settings.backup.download');
Route::post('/settings/clear-cache', [SettingsController::class, 'clearCache'])->name('settings.clear-cache');

// Barcode/QR Code routes
Route::get('/barcode', [QrCodeController::class, 'index'])->name('barcode.index');
Route::post('/barcode/generate/{student}', [QrCodeController::class, 'generate'])->name('barcode.generate');
Route::post('/barcode/generate-all', [QrCodeController::class, 'generateAll'])->name('barcode.generate-all');
Route::get('/barcode/print-card/{student}', [QrCodeController::class, 'printCard'])->name('barcode.print-card');
Route::get('/barcode/print-all', [QrCodeController::class, 'printAll'])->name('barcode.print-all');
Route::post('/barcode/scan', [QrCodeController::class, 'scan'])->name('barcode.scan');
Route::get('/barcode/download/{student}', [QrCodeController::class, 'downloadBarcode'])->name('barcode.download');

// Test route for debugging
Route::get('/test-barcode', function () {
    try {
        $student = App\Models\User::where('role', 'siswa')->first();
        if (!$student) {
            return 'No student found';
        }

        $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
        $barcodeData = 'SCH_' . $student->nis . '_TEST123';
        $barcode = $generator->getBarcode($barcodeData, $generator::TYPE_CODE_128);

        return response($barcode)->header('Content-Type', 'image/svg+xml');
    } catch (Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// Student routes
// CRUD Students
Route::resource('students', StudentController::class);

// Kiosk Mode Route
Route::get('/kiosk', function () {
    return view('attendance.kiosk');
})->name('attendance.kiosk');

// API Routes for Kiosk (Placed here for convenience)
Route::get('/api/students/descriptors', function () {
    return \App\Models\User::where('role', 'siswa')
        ->whereNotNull('face_descriptor')
        ->select('id', 'nis', 'nama_siswa', 'face_descriptor')
        ->get();
});
Route::post('/api/attendance/smart-submit', [AttendanceController::class, 'smartSubmit'])->name('attendance.smart-submit');

// API routes for face recognition
Route::get('/api/students', [StudentController::class, 'getAllStudents'])->name('api.students');
Route::post('/api/recognize-face', [StudentController::class, 'recognizeFace'])->name('api.recognize-face');

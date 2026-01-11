<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class SettingsController extends Controller
{
    public function index()
    {
        $dbSettings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();

        $settings = [
            'app_name' => $dbSettings['app_name'] ?? config('app.name'),
            'working_hours_start' => $dbSettings['working_hours_start'] ?? '07:00',
            'working_hours_end' => $dbSettings['working_hours_end'] ?? '18:00',
            'max_photo_size' => $dbSettings['max_photo_size'] ?? '2MB',
            'backup_retention_days' => $dbSettings['backup_retention_days'] ?? 30,
            'auto_backup_enabled' => isset($dbSettings['auto_backup_enabled']) ? (bool) $dbSettings['auto_backup_enabled'] : true,
            'kiosk_location' => $dbSettings['kiosk_location'] ?? 'Kiosk',
            'available_locations' => $dbSettings['available_locations'] ?? 'Gerbang Sekolah,Aula,Lab Komputer,Kantor'
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'working_hours_start' => 'required|date_format:H:i',
            'working_hours_end' => 'required|date_format:H:i',
            'max_photo_size' => 'required|string',
            'backup_retention_days' => 'required|integer|min:1|max:365',
            'auto_backup_enabled' => 'nullable|boolean',
            'kiosk_location' => 'required|string|max:255',
            'available_locations' => 'nullable|string'
        ]);

        foreach ($validated as $key => $value) {
            \App\Models\Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan!');
    }

    public function backup()
    {
        try {
            Artisan::call('backup:database');
            $output = Artisan::output();

            return response()->json([
                'success' => true,
                'message' => 'Backup database berhasil dibuat!',
                'output' => $output
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat backup: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadBackup($filename)
    {
        $path = storage_path('app/backups/' . $filename);

        if (!file_exists($path)) {
            abort(404, 'File backup tidak ditemukan');
        }

        return response()->download($path);
    }

    public function listBackups()
    {
        $backupPath = storage_path('app/backups');
        $backups = [];

        if (is_dir($backupPath)) {
            $files = glob($backupPath . '/backup_absensi_*.sql');

            foreach ($files as $file) {
                $backups[] = [
                    'filename' => basename($file),
                    'size' => $this->formatBytes(filesize($file)),
                    'created_at' => Carbon::createFromTimestamp(filemtime($file))->format('d/m/Y H:i:s')
                ];
            }

            // Sort by creation time (newest first)
            usort($backups, function ($a, $b) {
                return strcmp($b['created_at'], $a['created_at']);
            });
        }

        return response()->json($backups);
    }

    private function formatBytes($size, $precision = 2)
    {
        $base = log($size, 1024);
        $suffixes = array('B', 'KB', 'MB', 'GB', 'TB');

        return round(pow(1024, $base - floor($base)), $precision) . ' ' . $suffixes[floor($base)];
    }

    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');

            return response()->json([
                'success' => true,
                'message' => 'Cache berhasil dibersihkan!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membersihkan cache: ' . $e->getMessage()
            ], 500);
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class QrCodeController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'siswa')
            ->whereNotNull('nis')
            ->orderBy('nama_siswa')
            ->paginate(20);

        return view('barcode.index', compact('students'));
    }

    public function generate($studentId)
    {
        try {
            $student = User::findOrFail($studentId);

            if ($student->role !== 'siswa') {
                return response()->json([
                    'success' => false,
                    'message' => 'User bukan siswa'
                ], 400);
            }

            // Generate unique QR code data
            $qrData = $this->generateQrData($student);

            // Update student with barcode data (reusing column)
            $student->update([
                'barcode_data' => $qrData
            ]);

            // Generate QR Code SVG
            $qrCode = QrCode::format('svg')
                ->size(300)
                ->margin(1)
                ->generate($qrData);

            // Save as SVG
            $filename = 'qrcode_' . $student->nis . '.svg';
            Storage::disk('public')->put('barcodes/' . $filename, $qrCode);

            return response()->json([
                'success' => true,
                'message' => 'QR Code berhasil dibuat',
                'barcode_url' => asset('storage/barcodes/' . $filename), // Frontend logic might still expect 'barcode_url'
                'barcode_data' => $qrData,
                'barcode_svg' => (string) $qrCode
            ]);
        } catch (\Exception $e) {
            \Log::error('QR Code generation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function generateAll()
    {
        $students = User::where('role', 'siswa')
            ->whereNotNull('nis')
            ->get();

        $generated = 0;

        foreach ($students as $student) {
            $qrData = $this->generateQrData($student);

            $student->update([
                'barcode_data' => $qrData
            ]);

            $qrCode = QrCode::format('svg')
                ->size(300)
                ->margin(1)
                ->generate($qrData);

            $filename = 'qrcode_' . $student->nis . '.svg';
            Storage::disk('public')->put('barcodes/' . $filename, $qrCode);

            $generated++;
        }

        return response()->json([
            'success' => true,
            'message' => "Berhasil generate {$generated} QR Code siswa"
        ]);
    }

    public function printCard($studentId)
    {
        $student = User::findOrFail($studentId);

        if ($student->role !== 'siswa') {
            abort(404);
        }

        // Generate QR if not exists
        if (!$student->barcode_data) {
            $qrData = $this->generateQrData($student);
            $student->update(['barcode_data' => $qrData]);

            $qrCode = QrCode::format('svg')->size(300)->margin(1)->generate($qrData);
            $filename = 'qrcode_' . $student->nis . '.svg';
            Storage::disk('public')->put('barcodes/' . $filename, $qrCode);
        }
        // Ensure file exists even if DB has data (e.g. file deleted)
        else {
            $filename = 'qrcode_' . $student->nis . '.svg';
            if (!Storage::disk('public')->exists('barcodes/' . $filename)) {
                $qrCode = QrCode::format('svg')->size(300)->margin(1)->generate($student->barcode_data);
                Storage::disk('public')->put('barcodes/' . $filename, $qrCode);
            }
        }

        return view('barcode.print-card', compact('student'));
    }

    public function printAll()
    {
        $students = User::where('role', 'siswa')
            ->whereNotNull('nis')
            ->orderBy('kelas')
            ->orderBy('nama_siswa')
            ->get();

        foreach ($students as $student) {
            if (!$student->barcode_data) {
                $qrData = $this->generateQrData($student);
                $student->update(['barcode_data' => $qrData]);

                $qrCode = QrCode::format('svg')->size(300)->margin(1)->generate($qrData);
                $filename = 'qrcode_' . $student->nis . '.svg';
                Storage::disk('public')->put('barcodes/' . $filename, $qrCode);
            } else {
                $filename = 'qrcode_' . $student->nis . '.svg';
                if (!Storage::disk('public')->exists('barcodes/' . $filename)) {
                    $qrCode = QrCode::format('svg')->size(300)->margin(1)->generate($student->barcode_data);
                    Storage::disk('public')->put('barcodes/' . $filename, $qrCode);
                }
            }
        }

        return view('barcode.print-all', compact('students'));
    }

    public function scan(Request $request)
    {
        $request->validate([
            'barcode_data' => 'required|string'
        ]);

        $student = User::where('role', 'siswa')
            ->where(function ($query) use ($request) {
                $query->where('barcode_data', $request->barcode_data)
                    ->orWhere('nis', $request->barcode_data)
                    ->orWhere('username', $request->barcode_data);
            })
            ->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa tidak ditemukan (Kode tidak valid)'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'student' => [
                'id' => $student->id,
                'name' => $student->nama_siswa,
                'student_id' => $student->nis,
                'class' => $student->kelas,
                'grade' => $student->tahun_ajaran
            ]
        ]);
    }

    private function generateQrData($student)
    {
        // Format: SCHOOL_STUDENTID_HASH
        // Keep same format to handle both or transition cleanly.
        // Or we can just use the NIS if security isn't paramount, but Hash is good.
        $appKey = config('app.key') ?: 'default_key_for_barcode';
        $studentId = $student->nis ?: $student->id;
        $studentName = $student->nama_siswa ?: $student->username;

        $hash = substr(md5($studentId . $studentName . $appKey), 0, 8);
        return 'SCH_' . $studentId . '_' . strtoupper($hash);
    }

    public function downloadBarcode($studentId)
    {
        $student = User::findOrFail($studentId);

        if ($student->role !== 'siswa') {
            abort(404);
        }

        $filename = 'qrcode_' . $student->nis . '.svg';
        $path = storage_path('app/public/barcodes/' . $filename);

        if (!file_exists($path)) {
            $qrData = $student->barcode_data ?: $this->generateQrData($student);

            if (!$student->barcode_data) {
                $student->update(['barcode_data' => $qrData]);
            }

            $qrCode = QrCode::format('svg')->size(300)->margin(1)->generate($qrData);
            Storage::disk('public')->put('barcodes/' . $filename, $qrCode);
        }

        return response()->download($path, $filename);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use App\Exports\AttendanceExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'siswa')->orderBy('nama_siswa')->get();
        $locations = \App\Models\Setting::where('key', 'available_locations')->first()->value ?? 'Gerbang Sekolah,Aula,Lab Komputer,Kantor';
        $locationList = array_map('trim', explode(',', $locations));

        return view('attendance.index', compact('students', 'locationList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'type' => 'required|in:masuk,keluar',
            'photo' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        $student = User::findOrFail($request->student_id);

        // Check if student already has attendance today for the same type
        $today = Carbon::today();
        $existingAttendance = Attendance::where('user_id', $student->id)
            ->where('type', $request->type)
            ->whereDate('clock_time', $today)
            ->first();

        if ($existingAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa sudah melakukan absensi ' . $request->type . ' hari ini!'
            ], 422);
        }

        $imageName = null;
        if ($request->photo) {
            // Decode base64 image
            $imageData = $request->photo;
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $imageName = 'attendance_' . $student->nis . '_' . time() . '_' . uniqid() . '.png';

            // Save image to storage
            Storage::disk('public')->put('attendance_photos/' . $imageName, base64_decode($imageData));
            $imageName = 'attendance_photos/' . $imageName;
        }

        // Create attendance record
        $attendance = Attendance::create([
            'user_id' => $student->id,
            'name' => $student->nama_siswa,
            'employee_id' => $student->nis,
            'type' => $request->type,
            'photo_path' => $imageName,
            'clock_time' => Carbon::now(),
            'location' => $request->location,
            'notes' => $request->notes
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil disimpan!',
            'data' => [
                'attendance' => $attendance,
                'student' => [
                    'name' => $student->nama_siswa,
                    'student_id' => $student->nis,
                    'class' => $student->kelas,
                    'grade' => $student->tahun_ajaran
                ]
            ]
        ]);
    }

    public function history(Request $request)
    {
        $query = Attendance::with('user');

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('clock_time', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('clock_time', '<=', $request->end_date);
        }

        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        // Filter by class
        if ($request->has('class') && $request->class) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('kelas', $request->class);
            });
        }

        // Filter by name or student ID
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('employee_id', 'like', '%' . $request->search . '%');
            });
        }

        // Calculate summary stats based on current filter
        $summary = [
            'masuk' => (clone $query)->where('type', 'masuk')->count(),
            'keluar' => (clone $query)->where('type', 'keluar')->count(),
            'today' => (clone $query)->whereDate('clock_time', Carbon::today())->count(),
        ];

        $attendances = $query->orderBy('clock_time', 'desc')->paginate(10);

        // Get all classes for filter dropdown
        $classes = User::where('role', 'siswa')
            ->whereNotNull('kelas')
            ->distinct()
            ->pluck('kelas')
            ->sort();

        return view('attendance.history', compact('attendances', 'classes', 'summary'));
    }

    public function export(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $type = $request->get('type');
        $class = $request->get('class');

        $filename = 'laporan_absensi_siswa_' . date('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(new AttendanceExport($startDate, $endDate, $type, $class), $filename);
    }

    public function getStudentByFace(Request $request)
    {
        try {
            $request->validate([
                'face_descriptor' => 'required|array'
            ]);

            $inputDescriptor = $request->face_descriptor;

            // Ensure input descriptor is valid size (usually 128 float values)
            if (count($inputDescriptor) !== 128) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format data wajah tidak valid'
                ]);
            }

            $students = User::where('role', 'siswa')
                ->whereNotNull('face_descriptor') // Only get students with face data
                ->get();

            $bestMatch = null;
            $minDistance = 0.5; // Stricter threshold (0.5 is better than 0.6)

            foreach ($students as $student) {
                if (empty($student->face_descriptor))
                    continue;

                $storedDescriptor = json_decode($student->face_descriptor, true);

                // Skip if stored descriptor is invalid
                if (!is_array($storedDescriptor) || count($storedDescriptor) !== 128)
                    continue;

                $distance = $this->calculateEuclideanDistance($inputDescriptor, $storedDescriptor);

                if ($distance < $minDistance) {
                    $minDistance = $distance;
                    $bestMatch = $student;
                }
            }

            if ($bestMatch) {
                return response()->json([
                    'success' => true,
                    'student' => [
                        'id' => $bestMatch->id,
                        'name' => $bestMatch->nama_siswa,
                        'student_id' => $bestMatch->nis,
                        'class' => $bestMatch->kelas,
                        'grade' => $bestMatch->tahun_ajaran ?? '-',
                        'confidence' => round((1 - $minDistance) * 100, 1) / 100 // Normalized confidence
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Wajah tidak cocok dengan siswa manapun'
            ]);

        } catch (\Exception $e) {
            \Log::error('Face recognition error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }

    private function calculateEuclideanDistance($desc1, $desc2)
    {
        if (count($desc1) !== count($desc2))
            return 1.0; // Return max distance if incompatible

        $sum = 0;
        for ($i = 0; $i < count($desc1); $i++) {
            $diff = floatval($desc1[$i]) - floatval($desc2[$i]);
            $sum += $diff * $diff;
        }
        return sqrt($sum);
    }

    public function getTodayStats()
    {
        $today = Carbon::today();

        $masuk = Attendance::whereDate('clock_time', $today)
            ->where('type', 'masuk')
            ->count();

        $keluar = Attendance::whereDate('clock_time', $today)
            ->where('type', 'keluar')
            ->count();

        $total = $masuk + $keluar;

        return response()->json([
            'success' => true,
            'masuk' => $masuk,
            'keluar' => $keluar,
            'total' => $total
        ]);
    }

    public function smartSubmit(Request $request)
    {
        $request->validate([
            'identifier' => 'required', // NIS or QR content
            'method' => 'required|in:qr,face',
            'type' => 'required|in:masuk,keluar'
        ]);

        // Find student by NIS, Username, or Barcode Data
        $student = User::where('role', 'siswa')
            ->where(function ($query) use ($request) {
                $query->where('nis', $request->identifier)
                    ->orWhere('username', $request->identifier)
                    ->orWhere('barcode_data', $request->identifier);
            })
            ->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa tidak ditemukan'
            ]);
        }

        // Check duplicate attendance
        $today = Carbon::today();
        $existing = Attendance::where('user_id', $student->id)
            ->where('type', $request->type)
            ->whereDate('clock_time', $today)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Sudah absen ' . $request->type . ' hari ini'
            ]);
        }

        $kioskLocation = \App\Models\Setting::where('key', 'kiosk_location')->first()->value ?? 'Kiosk';

        // Create Attendance
        $attendance = Attendance::create([
            'user_id' => $student->id,
            'name' => $student->nama_siswa,
            'employee_id' => $student->nis,
            'type' => $request->type,
            'photo_path' => null, // No photo stored for efficiency in auto-mode, or redundant
            'clock_time' => Carbon::now(),
            'location' => $kioskLocation,
            'notes' => 'Auto Attendance via ' . strtoupper($request->input('method'))
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'attendance' => $attendance,
                'student' => [
                    'name' => $student->nama_siswa,
                    'student_id' => $student->nis,
                    'class' => $student->kelas,
                    'photo_url' => $student->photo_path ? asset('storage/' . $student->photo_path) : null
                ]
            ]
        ]);
    }

    public function destroy($id)
    {
        try {
            $attendance = Attendance::findOrFail($id);

            // Delete photo file
            if (Storage::disk('public')->exists($attendance->photo_path)) {
                Storage::disk('public')->delete($attendance->photo_path);
            }

            $attendance->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data absensi berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data'
            ], 500);
        }
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:attendances,id'
        ]);

        try {
            $attendances = Attendance::whereIn('id', $request->ids)->get();

            foreach ($attendances as $attendance) {
                // Delete photo file if exists
                if ($attendance->photo_path) {
                    try {
                        if (Storage::disk('public')->exists($attendance->photo_path)) {
                            Storage::disk('public')->delete($attendance->photo_path);
                        }
                    } catch (\Exception $e) {
                        \Log::warning('Failed to delete photo: ' . $attendance->photo_path . ' Error: ' . $e->getMessage());
                    }
                }
                $attendance->delete();
            }

            return response()->json([
                'success' => true,
                'message' => count($request->ids) . ' data absensi berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            \Log::error('Bulk delete failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}

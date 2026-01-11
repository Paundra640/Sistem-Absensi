<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AttendanceApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::query();
        
        // Filter by date range
        if ($request->has('start_date')) {
            $query->whereDate('clock_time', '>=', $request->start_date);
        }
        
        if ($request->has('end_date')) {
            $query->whereDate('clock_time', '<=', $request->end_date);
        }
        
        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        
        // Filter by employee_id
        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        
        $attendances = $query->orderBy('clock_time', 'desc')
                           ->paginate($request->get('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => $attendances,
            'message' => 'Data absensi berhasil diambil'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'employee_id' => 'nullable|string|max:255',
            'type' => 'required|in:masuk,keluar',
            'photo' => 'required|string',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Decode base64 image
            $imageData = $request->photo;
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $imageName = 'attendance_' . time() . '_' . uniqid() . '.png';
            
            // Save image to storage
            Storage::disk('public')->put('attendance_photos/' . $imageName, base64_decode($imageData));

            // Create attendance record
            $attendance = Attendance::create([
                'user_id' => 1,
                'name' => $request->name,
                'employee_id' => $request->employee_id,
                'type' => $request->type,
                'photo_path' => 'attendance_photos/' . $imageName,
                'clock_time' => Carbon::now(),
                'location' => $request->location,
                'notes' => $request->notes
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil disimpan!',
                'data' => $attendance
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan absensi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $attendance = Attendance::find($id);
        
        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'Data absensi tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $attendance,
            'message' => 'Data absensi berhasil diambil'
        ]);
    }

    public function statistics(Request $request)
    {
        $query = Attendance::query();
        
        // Filter by date range if provided
        if ($request->has('start_date')) {
            $query->whereDate('clock_time', '>=', $request->start_date);
        }
        
        if ($request->has('end_date')) {
            $query->whereDate('clock_time', '<=', $request->end_date);
        }
        
        $totalAttendance = $query->count();
        $totalMasuk = $query->where('type', 'masuk')->count();
        $totalKeluar = $query->where('type', 'keluar')->count();
        $todayAttendance = Attendance::whereDate('clock_time', today())->count();
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_attendance' => $totalAttendance,
                'total_masuk' => $totalMasuk,
                'total_keluar' => $totalKeluar,
                'today_attendance' => $todayAttendance
            ],
            'message' => 'Statistik absensi berhasil diambil'
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class StudentManagementController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'student')
                       ->orderBy('name')
                       ->paginate(15);
        
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'student_id' => 'required|string|unique:users,student_id',
            'email' => 'required|email|unique:users,email',
            'class' => 'required|string|max:255',
            'grade' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'photo' => 'nullable|string',
            'face_descriptor' => 'nullable|array'
        ]);

        $photoPath = null;
        if ($request->photo) {
            // Decode base64 image
            $imageData = $request->photo;
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $imageName = 'student_' . $request->student_id . '_' . time() . '.png';
            
            // Save image to storage
            Storage::disk('public')->put('student_photos/' . $imageName, base64_decode($imageData));
            $photoPath = 'student_photos/' . $imageName;
        }

        // Create student record
        $student = User::create([
            'name' => $request->name,
            'student_id' => $request->student_id,
            'email' => $request->email,
            'password' => Hash::make($request->student_id), // Default password is student_id
            'class' => $request->class,
            'grade' => $request->grade,
            'phone' => $request->phone,
            'address' => $request->address,
            'photo_path' => $photoPath,
            'face_descriptor' => $request->face_descriptor ? json_encode($request->face_descriptor) : null,
            'role' => 'student',
            'is_active' => true
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data siswa berhasil disimpan!',
                'data' => $student
            ]);
        }

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function show(User $student)
    {
        if ($student->role !== 'student') {
            abort(404);
        }

        $attendances = $student->attendances()
                              ->orderBy('clock_time', 'desc')
                              ->limit(10)
                              ->get();

        return view('students.show', compact('student', 'attendances'));
    }

    public function edit(User $student)
    {
        if ($student->role !== 'student') {
            abort(404);
        }

        return view('students.edit', compact('student'));
    }

    public function update(Request $request, User $student)
    {
        if ($student->role !== 'student') {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'student_id' => 'required|string|unique:users,student_id,' . $student->id,
            'email' => 'required|email|unique:users,email,' . $student->id,
            'class' => 'required|string|max:255',
            'grade' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'photo' => 'nullable|string',
            'face_descriptor' => 'nullable|array',
            'is_active' => 'boolean'
        ]);

        $photoPath = $student->photo_path;
        if ($request->photo) {
            // Delete old photo if exists
            if ($student->photo_path) {
                Storage::disk('public')->delete($student->photo_path);
            }

            // Save new photo
            $imageData = $request->photo;
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $imageName = 'student_' . $request->student_id . '_' . time() . '.png';
            
            Storage::disk('public')->put('student_photos/' . $imageName, base64_decode($imageData));
            $photoPath = 'student_photos/' . $imageName;
        }

        $student->update([
            'name' => $request->name,
            'student_id' => $request->student_id,
            'email' => $request->email,
            'class' => $request->class,
            'grade' => $request->grade,
            'phone' => $request->phone,
            'address' => $request->address,
            'photo_path' => $photoPath,
            'face_descriptor' => $request->face_descriptor ? json_encode($request->face_descriptor) : $student->face_descriptor,
            'is_active' => $request->has('is_active') ? $request->is_active : $student->is_active
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data siswa berhasil diperbarui!',
                'data' => $student
            ]);
        }

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(User $student)
    {
        if ($student->role !== 'student') {
            abort(404);
        }

        // Delete photo if exists
        if ($student->photo_path) {
            Storage::disk('public')->delete($student->photo_path);
        }

        $student->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil dihapus!'
        ]);
    }

    public function getAllStudents()
    {
        $students = User::where('role', 'student')
                       ->where('is_active', true)
                       ->select('id', 'name', 'student_id', 'class', 'grade', 'face_descriptor')
                       ->orderBy('name')
                       ->get();
        
        return response()->json($students);
    }

    public function toggleStatus(User $student)
    {
        if ($student->role !== 'student') {
            abort(404);
        }

        $student->update([
            'is_active' => !$student->is_active
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status siswa berhasil diubah!',
            'is_active' => $student->is_active
        ]);
    }
}
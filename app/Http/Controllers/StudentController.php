<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'siswa')
            ->orderBy('nama_siswa')
            ->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        // Pre-process face_descriptor if it's a JSON string
        if ($request->has('face_descriptor') && is_string($request->face_descriptor)) {
            $decoded = json_decode($request->face_descriptor, true);
            if (is_array($decoded)) {
                $request->merge(['face_descriptor' => $decoded]);
            }
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|string|unique:users,nis',
            'class' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'photo' => 'nullable|string',
            'face_descriptor' => 'nullable|array'
        ]);

        try {
            $imageName = null;
            if ($request->filled('photo')) {
                // Decode base64 image
                $imageData = $request->photo;
                if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                    $imageData = substr($imageData, strpos($imageData, ',') + 1);
                    $type = strtolower($type[1]); // jpg, png, gif

                    if (!in_array($type, ['jpg', 'jpeg', 'gif', 'png'])) {
                        throw new \Exception('Invalid image type');
                    }
                    $imageData = str_replace(' ', '+', $imageData);
                    $imageData = base64_decode($imageData);

                    if ($imageData === false) {
                        throw new \Exception('Base64 decode failed');
                    }
                } else {
                    throw new \Exception('Invalid did not match data URI with image data');
                }

                $imageName = 'student_' . $request->nis . '_' . time() . '.png';

                // Save image to storage
                Storage::disk('public')->put('student_photos/' . $imageName, $imageData);
                $imageName = 'student_photos/' . $imageName;
            }

            // Create student record as User
            $student = User::create([
                'nama_siswa' => $request->name,
                'username' => $request->nis, // Use NIS as username
                'nis' => $request->nis,
                'kelas' => $request->class,
                'tanggal_lahir' => $request->tanggal_lahir,
                'photo_path' => $imageName,
                'face_descriptor' => $request->face_descriptor,
                'role' => 'siswa',
                'password' => Hash::make($request->nis), // Default password is NIS
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data siswa berhasil disimpan!',
                'data' => $student
            ]);
        } catch (\Exception $e) {
            \Log::error('Error storing student: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function edit($id)
    {
        $student = User::where('role', 'siswa')->findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = User::where('role', 'siswa')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'nis' => ['required', 'string', Rule::unique('users', 'nis')->ignore($student->id)],
            'class' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
        ]);

        try {
            $student->update([
                'nama_siswa' => $request->name,
                'username' => $request->nis,
                'nis' => $request->nis,
                'kelas' => $request->class,
                'tanggal_lahir' => $request->tanggal_lahir,
            ]);

            return redirect()->route('students.index')
                ->with('success', 'Data siswa berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $student = User::where('role', 'siswa')->findOrFail($id);

            // Delete photo if exists
            if ($student->photo_path && Storage::disk('public')->exists($student->photo_path)) {
                Storage::disk('public')->delete($student->photo_path);
            }

            $student->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data siswa berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getAllStudents()
    {
        $students = User::where('role', 'siswa')
            ->select('id', 'nama_siswa as name', 'nis', 'kelas as class', 'face_descriptor')
            ->get();

        $students->transform(function ($student) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'nis' => $student->nis,
                'class' => $student->class,
                'face_descriptor' => $student->face_descriptor
            ];
        });

        return response()->json($students);
    }

    public function recognizeFace(Request $request)
    {
        $request->validate([
            'face_descriptor' => 'required|array'
        ]);

        $inputDescriptor = $request->face_descriptor;
        $students = User::where('role', 'siswa')->get();

        $bestMatch = null;
        $minDistance = 0.6; // Threshold untuk face recognition

        foreach ($students as $student) {
            if ($student->face_descriptor) {
                $storedDescriptor = $student->face_descriptor;

                if (is_string($storedDescriptor)) {
                    $storedDescriptor = json_decode($storedDescriptor, true);
                }

                if (is_array($storedDescriptor)) {
                    $distance = $this->calculateEuclideanDistance($inputDescriptor, $storedDescriptor);

                    if ($distance < $minDistance) {
                        $minDistance = $distance;
                        $bestMatch = $student;
                    }
                }
            }
        }

        if ($bestMatch) {
            return response()->json([
                'success' => true,
                'student' => [
                    'id' => $bestMatch->id,
                    'name' => $bestMatch->nama_siswa,
                    'nis' => $bestMatch->nis,
                    'class' => $bestMatch->kelas,
                    'confidence' => 1 - $minDistance
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Wajah tidak dikenali'
        ]);
    }

    private function calculateEuclideanDistance($desc1, $desc2)
    {
        if (count($desc1) !== count($desc2))
            return 100;

        $sum = 0;
        for ($i = 0; $i < count($desc1); $i++) {
            $sum += pow($desc1[$i] - $desc2[$i], 2);
        }
        return sqrt($sum);
    }
}

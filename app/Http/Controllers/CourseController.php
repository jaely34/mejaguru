<?php

namespace App\Http\Controllers;

use App\Models\Course;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        // Tambahkan withCount agar variabel $course->students_count tersedia
        $courses = Course::withCount('students')->get();

        return view('user.courses.index', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'grade' => 'required|string|max:50',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        // Tambahkan user_id dari user yang sedang login
        $validated['user_id'] = auth()->id(); 

        Course::create($validated);

        return redirect()->route('courses.index')->with('success', 'Kelas baru berhasil ditambahkan!');
    }

    public function show(Course $course) // Gunakan Model Course sebagai parameter
    {
        $course->loadCount('students');
        $students = $course->students()->orderBy('name', 'asc')->get();

        return view('user.courses.show', compact('course', 'students'));
    }

    public function addStudent(Request $request, $courseId)
    {
        $course = Course::findOrFail($courseId);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nis'  => 'required|string|max:20', // Wajib ada
            'nisn' => 'required|string|max:20',
        ]);

        // Bagian ini yang krusial:
        $student = \App\Models\Student::firstOrCreate(
            ['nisn' => $validated['nisn']], // Cari berdasarkan NISN
            [
                'name' => $validated['name'],
                'nis'  => $validated['nis']  // Pastikan NIS dimasukkan di sini!
            ]
        );

        $course->students()->syncWithoutDetaching([$student->id]);

        return redirect()->back()->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        
        // 1. Putuskan hubungan dengan siswa di tabel pivot (opsional tapi disarankan)
        $course->students()->detach();
        
        // 2. Hapus data kelasnya
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Kelas berhasil dihapus!');
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'grade' => 'required|string|max:50',
            'semester' => 'required|string',
        ]);

        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'Kelas berhasil diubah!');
    }
}

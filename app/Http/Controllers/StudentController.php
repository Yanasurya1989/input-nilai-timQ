<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Student;
use App\Models\Homeroom;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        // memuat relasi supaya di view bisa tampil nama kelas/kelompok/guru
        $students = Student::with(['schoolClass', 'group.teacher', 'teacher'])->paginate(15);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        // ambil data untuk dropdown
        $classes = SchoolClass::orderBy('name')->get();
        $groups  = Group::with('teacher')->orderBy('name')->get();
        $homerooms = Homeroom::with('teacher', 'schoolClass')->get();

        return view('students.create', compact('classes', 'groups', 'homerooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'no_induk' => 'required|unique:students',
            'nama_siswa' => 'required|string|max:255',
            'kelas_id' => 'required|exists:classes,id',
            'jenis_kelamin' => 'required|in:L,P',
            'group_id' => 'required|exists:groups,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'tempat' => 'nullable|string|max:255',
            'wali_kelas' => 'nullable|string|max:255',
        ]);

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan');
    }


    public function edit(Student $student)
    {
        $classes = SchoolClass::orderBy('name')->get();
        $groups  = Group::with('teacher')->orderBy('name')->get();

        return view('students.edit', compact('student', 'classes', 'groups'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'no_induk' => 'required|unique:students,no_induk,' . $student->id,
            'nama_siswa' => 'required|string|max:255',
            'kelas_id' => 'required|exists:classes,id',
            'jenis_kelamin' => 'required|in:L,P',
            'group_id' => 'required|exists:groups,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'tempat' => 'nullable|string|max:255',
            'wali_kelas' => 'nullable|string|max:255',
        ]);

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus');
    }

    public function byClass(Request $request)
    {
        $classes = SchoolClass::all();
        $students = collect(); // kosong dulu

        if ($request->kelas_id) {
            $students = Student::with(['group', 'teacher'])
                ->where('kelas_id', $request->kelas_id)
                ->get();
        }

        return view('students.by-class', compact('students', 'classes'));
    }

    public function show($id)
    {
        $student = Student::with(['schoolClass', 'group', 'teacher'])->findOrFail($id);
        return view('students.show', compact('student'));
    }
}

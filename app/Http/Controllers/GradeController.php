<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GradesExport;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $query = Grade::with('student');

        // filter berdasarkan student
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        // filter berdasarkan tingkat hal
        if ($request->filled('hal')) {
            $query->where('hal', 'like', '%' . $request->hal . '%');
        }

        $grades = $query->paginate(10);
        $students = Student::all();

        return view('grades.index', compact('grades', 'students'));
    }

    public function create()
    {
        $students = Student::all();
        return view('grades.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
        ]);

        Grade::create($request->all());
        return redirect()->route('grades.index')->with('success', 'Nilai berhasil ditambahkan');
    }

    public function edit(Grade $grade)
    {
        $students = Student::all();
        return view('grades.edit', compact('grade', 'students'));
    }

    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
        ]);

        $grade->update($request->all());
        return redirect()->route('grades.index')->with('success', 'Nilai berhasil diupdate');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('success', 'Nilai berhasil dihapus');
    }

    public function export()
    {
        return Excel::download(new GradesExport, 'grades.xlsx');
    }
}

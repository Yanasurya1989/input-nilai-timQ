<?php

namespace App\Http\Controllers;

use App\Models\Homeroom;
use App\Models\Teacher;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class HomeroomController extends Controller
{
    public function index()
    {
        $homerooms = Homeroom::with(['teacher', 'class'])->get();
        return view('homerooms.index', compact('homerooms'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        $classes  = SchoolClass::all(); // ambil data kelas
        return view('homerooms.create', compact('teachers', 'classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id'   => 'required|exists:classes,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        Homeroom::create($request->all());

        return redirect()->route('homerooms.index')->with('success', 'Wali kelas berhasil ditambahkan.');
    }

    public function edit(Homeroom $homeroom)
    {
        $teachers = Teacher::all();
        $classes  = SchoolClass::all();
        return view('homerooms.edit', compact('homeroom', 'teachers', 'classes'));
    }

    public function update(Request $request, Homeroom $homeroom)
    {
        $request->validate([
            'class_id'   => 'required|exists:classes,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $homeroom->update($request->all());

        return redirect()->route('homerooms.index')->with('success', 'Wali kelas berhasil diperbarui.');
    }

    public function destroy(Homeroom $homeroom)
    {
        $homeroom->delete();
        return redirect()->route('homerooms.index')->with('success', 'Wali kelas berhasil dihapus.');
    }
}

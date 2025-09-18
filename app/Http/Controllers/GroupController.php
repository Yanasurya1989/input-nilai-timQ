<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Teacher;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::with('teacher')->paginate(10);
        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        return view('groups.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        Group::create($request->all());
        return redirect()->route('groups.index')->with('success', 'Kelompok berhasil ditambahkan');
    }

    public function edit(Group $group)
    {
        $teachers = Teacher::all();
        return view('groups.edit', compact('group', 'teachers'));
    }

    public function update(Request $request, Group $group)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $group->update($request->all());
        return redirect()->route('groups.index')->with('success', 'Kelompok berhasil diupdate');
    }

    public function destroy(Group $group)
    {
        $group->delete();
        return redirect()->route('groups.index')->with('success', 'Kelompok berhasil dihapus');
    }
}

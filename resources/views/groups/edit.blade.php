@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Kelompok</h2>
        <form action="{{ route('groups.update', $group->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label>Nama Kelompok</label>
                <input type="text" name="name" class="form-control" value="{{ $group->name }}" required>
            </div>
            <div class="mb-3">
                <label>Pilih Guru</label>
                <select name="teacher_id" class="form-select" required>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ $teacher->id == $group->teacher_id ? 'selected' : '' }}>
                            {{ $teacher->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('groups.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection

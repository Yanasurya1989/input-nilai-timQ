@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Kelas</h2>

        <form action="{{ route('classes.update', $class->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Kelas</label>
                <input type="text" name="name" class="form-control" value="{{ $class->name }}" required>
            </div>

            <div class="mb-3">
                <label>Wali Kelas</label>
                <select name="teacher_id" class="form-select">
                    <option value="">-- Pilih Wali Kelas --</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ $class->teacher_id == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('classes.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection

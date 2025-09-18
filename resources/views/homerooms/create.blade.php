@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Tambah Homeroom</h2>

        <form action="{{ route('homerooms.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Kelas</label>
                <select name="class_id" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Wali Kelas (Guru)</label>
                <select name="teacher_id" class="form-select" required>
                    <option value="">-- Pilih Guru --</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('homerooms.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection

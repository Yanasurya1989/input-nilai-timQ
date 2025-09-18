@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Tambah Kelompok</h2>
        <form action="{{ route('groups.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama Kelompok</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Pilih Guru</label>
                <select name="teacher_id" class="form-select" required>
                    <option value="">-- Pilih Guru --</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('groups.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection

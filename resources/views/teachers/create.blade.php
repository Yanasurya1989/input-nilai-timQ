@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Tambah Guru</h2>

        <form action="{{ route('teachers.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama Guru</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Mata Pelajaran</label>
                <input type="text" name="subject" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection

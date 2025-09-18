@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Guru</h2>

        <form action="{{ route('teachers.update', $teacher->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Guru</label>
                <input type="text" name="name" class="form-control" value="{{ $teacher->name }}" required>
            </div>

            <div class="mb-3">
                <label>Mata Pelajaran</label>
                <input type="text" name="subject" class="form-control" value="{{ $teacher->subject }}">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection

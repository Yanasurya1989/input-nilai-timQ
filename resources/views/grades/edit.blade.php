@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Nilai - {{ $grade->student->nama_siswa }}</h2>
        <form action="{{ route('grades.update', $grade) }}" method="POST">
            @csrf @method('PUT')
            @include('grades._form')
            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Tambah Nilai</h2>
        <form action="{{ route('grades.store') }}" method="POST">
            @csrf
            @include('grades._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
@endsection

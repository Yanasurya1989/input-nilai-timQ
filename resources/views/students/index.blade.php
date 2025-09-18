@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Data Siswa</h2>
        <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Tambah Siswa</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No Induk</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>L/P</th>
                    <th>Kelompok</th>
                    <th>Guru</th>
                    <th>Tempat</th>
                    <th>Wali Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $s)
                    <tr>
                        <td>{{ $s->no_induk }}</td>
                        <td>{{ $s->nama_siswa }}</td>
                        {{-- Ambil dari relasi SchoolClass --}}
                        <td>{{ $s->schoolClass?->name }}</td>
                        <td>{{ $s->jenis_kelamin }}</td>
                        {{-- Ambil dari relasi Group --}}
                        <td>{{ $s->group?->name }}</td>
                        {{-- Ambil dari relasi Teacher --}}
                        <td>{{ $s->teacher?->name }}</td>
                        <td>{{ $s->tempat }}</td>
                        <td>{{ $s->wali_kelas }}</td>
                        <td>
                            <a href="{{ route('students.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('students.destroy', $s->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Daftar Homeroom</h2>
        <a href="{{ route('homerooms.create') }}" class="btn btn-success mb-3">➕ Tambah Homeroom</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kelas</th>
                    <th>Wali Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($homerooms as $homeroom)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $homeroom->class->name ?? '-' }}</td>
                        <td>{{ $homeroom->teacher->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('homerooms.edit', $homeroom->id) }}" class="btn btn-warning btn-sm">✏ Edit</a>
                            <form action="{{ route('homerooms.destroy', $homeroom->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">🗑 Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data homeroom</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

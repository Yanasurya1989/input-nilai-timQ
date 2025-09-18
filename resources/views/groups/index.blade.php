@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Data Kelompok</h2>
        <a href="{{ route('groups.create') }}" class="btn btn-primary mb-3">+ Tambah Kelompok</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Kelompok</th>
                    <th>Guru</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($groups as $group)
                    <tr>
                        <td>{{ $group->name }}</td>
                        <td>{{ $group->teacher->name }}</td>
                        <td>
                            <a href="{{ route('groups.edit', $group->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('groups.destroy', $group->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Yakin?')" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $groups->links() }}
    </div>
@endsection

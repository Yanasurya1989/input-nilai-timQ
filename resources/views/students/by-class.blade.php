@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Daftar Siswa per Kelas</h2>

        {{-- Filter Kelas --}}
        <form method="GET" action="{{ route('students.byClass') }}" class="row mb-4">
            <div class="col-md-4">
                <select name="kelas_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ request('kelas_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>L/P</th>
                    <th>Kelompok</th>
                    <th>Guru</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $s)
                    <tr>
                        <td>{{ $s->nama_siswa }}</td>
                        <td>{{ $s->jenis_kelamin }}</td>
                        <td>{{ $s->group?->name }}</td>
                        <td>{{ $s->teacher?->name }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada siswa</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Daftar Nilai</h2>

        <form method="GET" action="{{ route('grades.index') }}" class="row mb-3">
            <div class="col-md-4">
                <select name="student_id" class="form-control">
                    <option value="">-- Filter Siswa --</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->nama_siswa }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="hal" class="form-control" placeholder="Cari Hal"
                    value="{{ request('hal') }}">
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary">Filter</button>
                <a href="{{ route('grades.index') }}" class="btn btn-secondary">Reset</a>
                <a href="{{ route('grades.export') }}" class="btn btn-success">Export Excel</a>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Hal</th>
                    <th>PSTS Tahsin</th>
                    <th>PSTS Tahfizh</th>
                    <th>PSTS Hafalan</th>
                    <th>PSTS Tasmi</th>
                    <th>PSTS Matan</th>
                    <th>PSAS Tahsin</th>
                    <th>PSAS Tahfizh</th>
                    <th>PSAS Hafalan</th>
                    <th>PSAS Tasmi</th>
                    <th>PSAS Matan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grades as $grade)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $grade->student->nama_siswa ?? '-' }}</td>
                        <td>{{ $grade->hal }}</td>
                        <td>{{ $grade->psts_tahsin }}</td>
                        <td>{{ $grade->psts_tahfizh }}</td>
                        <td>{{ $grade->psts_hafalan }}</td>
                        <td>{{ $grade->psts_tasmi }}</td>
                        <td>{{ $grade->psts_matan }}</td>
                        <td>{{ $grade->psas_tahsin }}</td>
                        <td>{{ $grade->psas_tahfizh }}</td>
                        <td>{{ $grade->psas_hafalan }}</td>
                        <td>{{ $grade->psas_tasmi }}</td>
                        <td>{{ $grade->psas_matan }}</td>
                        <td>
                            <a href="{{ route('grades.edit', $grade) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('grades.destroy', $grade) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Yakin hapus?')"
                                    class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $grades->links() }}
    </div>
@endsection

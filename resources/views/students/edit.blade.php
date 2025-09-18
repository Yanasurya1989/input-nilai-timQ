@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Data Siswa</h2>
        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>No Induk</label>
                <input type="text" name="no_induk" value="{{ $student->no_induk }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Nama Siswa</label>
                <input type="text" name="nama_siswa" value="{{ $student->nama_siswa }}" class="form-control" required>
            </div>

            {{-- Kelas dari tabel classes --}}
            <div class="mb-3">
                <label>Kelas</label>
                <select name="kelas_id" id="kelas" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ $student->kelas_id == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="L" {{ $student->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                    <option value="P" {{ $student->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            {{-- Kelompok dari tabel groups --}}
            <div class="mb-3">
                <label>Kelompok</label>
                <select name="group_id" id="kelompok" class="form-select" required>
                    <option value="">-- Pilih Kelompok --</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" {{ $student->group_id == $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Guru otomatis berdasarkan kelompok --}}
            <div class="mb-3">
                <label>Guru</label>
                <input type="text" id="guru" class="form-control" value="{{ $student->teacher?->name }}" readonly>
                <input type="hidden" name="teacher_id" id="teacher_id" value="{{ $student->teacher_id }}">
            </div>

            <div class="mb-3">
                <label>Tempat</label>
                <input type="text" name="tempat" value="{{ $student->tempat }}" class="form-control">
            </div>

            {{-- Wali Kelas otomatis berdasarkan kelas --}}
            <div class="mb-3">
                <label>Wali Kelas</label>
                <input type="text" id="wali_kelas" class="form-control" value="{{ $student->wali_kelas }}" readonly>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // ambil guru otomatis dari group
        document.getElementById('kelompok').addEventListener('change', function() {
            let groupId = this.value;
            if (groupId) {
                fetch('/api/groups/' + groupId)
                    .then(res => res.json())
                    .then(data => {
                        if (data.teacher) {
                            document.getElementById('guru').value = data.teacher.name;
                            document.getElementById('teacher_id').value = data.teacher.id;
                        } else {
                            document.getElementById('guru').value = '';
                            document.getElementById('teacher_id').value = '';
                        }
                    });
            }
        });

        // ambil wali kelas otomatis dari class
        document.getElementById('kelas').addEventListener('change', function() {
            let classId = this.value;
            if (classId) {
                fetch('/api/homerooms/' + classId)
                    .then(res => res.json())
                    .then(data => {
                        if (data.teacher) {
                            document.getElementById('wali_kelas').value = data.teacher.name;
                        } else {
                            document.getElementById('wali_kelas').value = '';
                        }
                    });
            }
        });
    </script>
@endpush

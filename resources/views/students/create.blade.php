@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Tambah Data Siswa</h2>
        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>No Induk</label>
                <input type="text" name="no_induk" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Nama Siswa</label>
                <input type="text" name="nama_siswa" class="form-control" required>
            </div>

            {{-- Kelas dari tabel classes --}}
            <div class="mb-3">
                <label>Kelas</label>
                <select name="kelas_id" id="kelas" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="L">Laki-Laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>

            {{-- Kelompok dari tabel groups --}}
            <div class="mb-3">
                <label>Kelompok</label>
                <select name="group_id" id="kelompok" class="form-select" required>
                    <option value="">-- Pilih Kelompok --</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Guru otomatis berdasarkan kelompok --}}
            <div class="mb-3">
                <label>Guru</label>
                <input type="text" id="guru" class="form-control" readonly>
                <input type="hidden" name="teacher_id" id="teacher_id">
            </div>

            <div class="mb-3">
                <label>Tempat</label>
                <input type="text" name="tempat" class="form-control">
            </div>

            {{-- Wali Kelas otomatis berdasarkan kelas --}}
            <div class="mb-3">
                <label>Wali Kelas</label>
                <input type="text" id="wali_kelas" class="form-control" readonly>
                <input type="hidden" name="wali_kelas" id="wali_kelas_hidden">
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // Event pilih kelompok → guru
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
            } else {
                document.getElementById('guru').value = '';
                document.getElementById('teacher_id').value = '';
            }
        });

        // Event pilih kelas → wali kelas
        document.getElementById('kelas').addEventListener('change', function() {
            let classId = this.value;
            if (classId) {
                fetch('/api/classes/' + classId + '/homeroom')
                    .then(res => res.json())
                    .then(data => {
                        if (data.teacher) {
                            document.getElementById('wali_kelas').value = data.teacher.name;
                            document.getElementById('wali_kelas_hidden').value = data.teacher.name;
                        } else {
                            document.getElementById('wali_kelas').value = '';
                            document.getElementById('wali_kelas_hidden').value = '';
                        }
                    });
            } else {
                document.getElementById('wali_kelas').value = '';
                document.getElementById('wali_kelas_hidden').value = '';
            }
        });
    </script>
@endpush

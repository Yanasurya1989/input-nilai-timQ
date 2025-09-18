<div class="mb-3">
    <label>Siswa</label>
    <select name="student_id" class="form-control" required>
        <option value="">-- Pilih Siswa --</option>
        @foreach ($students as $student)
            <option value="{{ $student->id }}"
                {{ old('student_id', $grade->student_id ?? '') == $student->id ? 'selected' : '' }}>
                {{ $student->nama_siswa }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Hal</label>
    <input type="text" name="hal" value="{{ old('hal', $grade->hal ?? '') }}" class="form-control">
</div>

<h5>NILAI PSTS</h5>
@foreach (['tahsin', 'tahfizh', 'hafalan', 'tasmi', 'matan'] as $field)
    <div class="mb-3">
        <label>{{ strtoupper($field) }}</label>
        <input type="text" name="psts_{{ $field }}"
            value="{{ old('psts_' . $field, $grade->{'psts_' . $field} ?? '') }}" class="form-control">
    </div>
@endforeach

<h5>NILAI PSAS</h5>
@foreach (['tahsin', 'tahfizh', 'hafalan', 'tasmi', 'matan'] as $field)
    <div class="mb-3">
        <label>{{ strtoupper($field) }}</label>
        <input type="text" name="psas_{{ $field }}"
            value="{{ old('psas_' . $field, $grade->{'psas_' . $field} ?? '') }}" class="form-control">
    </div>
@endforeach

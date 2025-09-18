<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_induk',
        'nama_siswa',
        'kelas_id',
        'jenis_kelamin',
        'group_id',
        'teacher_id',
        'tempat',
        'wali_kelas',
    ];

    // Relasi ke kelas
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'kelas_id');
    }

    // Relasi ke kelompok
    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    // Relasi ke guru
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}

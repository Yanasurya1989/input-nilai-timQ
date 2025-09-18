<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'teacher_id'];

    // Relasi ke guru
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    // Relasi ke siswa (optional tapi berguna)
    public function students()
    {
        return $this->hasMany(Student::class, 'group_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'hal',
        'psts_tahsin',
        'psts_tahfizh',
        'psts_hafalan',
        'psts_tasmi',
        'psts_matan',
        'psas_tahsin',
        'psas_tahfizh',
        'psas_hafalan',
        'psas_tasmi',
        'psas_matan',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}

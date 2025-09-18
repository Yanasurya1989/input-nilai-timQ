<?php

namespace App\Exports;

use App\Models\Grade;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GradesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Grade::with('student')->get()->map(function ($grade) {
            return [
                'id' => $grade->id,
                'nama_siswa' => $grade->student->nama_siswa ?? '-',
                'hal' => $grade->hal,
                'psts_tahsin' => $grade->psts_tahsin,
                'psts_tahfizh' => $grade->psts_tahfizh,
                'psts_hafalan' => $grade->psts_hafalan,
                'psts_tasmi' => $grade->psts_tasmi,
                'psts_matan' => $grade->psts_matan,
                'psas_tahsin' => $grade->psas_tahsin,
                'psas_tahfizh' => $grade->psas_tahfizh,
                'psas_hafalan' => $grade->psas_hafalan,
                'psas_tasmi' => $grade->psas_tasmi,
                'psas_matan' => $grade->psas_matan,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Siswa',
            'Hal',
            'PSTS Tahsin',
            'PSTS Tahfizh',
            'PSTS Hafalan',
            'PSTS Tasmi',
            'PSTS Matan',
            'PSAS Tahsin',
            'PSAS Tahfizh',
            'PSAS Hafalan',
            'PSAS Tasmi',
            'PSAS Matan',
        ];
    }
}

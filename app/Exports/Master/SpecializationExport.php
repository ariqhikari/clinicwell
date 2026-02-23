<?php

namespace App\Exports\Master;

use App\Models\Master\Specialization;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SpecializationExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(public $specializations) {}

    public function collection()
    {
        return $this->specializations;
    }

    public function headings(): array
    {
        return [
            'Kode',
            'Nama Spesialisasi',
            'Jumlah Dokter',
            'Status',
            'Deskripsi',
        ];
    }

    public function map($specialization): array
    {
        return [
            $specialization->code,
            $specialization->name,
            $specialization->is_active ? 'Aktif' : 'Tidak Aktif',
            $specialization->doctors_count,
            $specialization->description,
        ];
    }
}

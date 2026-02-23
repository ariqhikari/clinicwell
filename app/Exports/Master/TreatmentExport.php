<?php

namespace App\Exports\Master;

use App\Models\Master\Treatment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TreatmentExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(public $treatments) {}

    public function collection()
    {
        return $this->treatments;
    }

    public function headings(): array
    {
        return [
            'Kode Tindakan',
            'Nama Tindakan',
            'Spesialisasi',
            'Biaya',
            'deskripsi',
        ];
    }

    public function map($treatment): array
    {
        return [
            $treatment->code,
            $treatment->name,
            $treatment->specialization?->name,
            $treatment->price,
            $treatment->description,
        ];
    }
}

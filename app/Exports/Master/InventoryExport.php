<?php

namespace App\Exports\Master;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventoryExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(public $patients) {}

    public function collection()
    {
        return $this->patients;
    }

    public function headings(): array
    {
        return [
            'Kode Barang',
            'Nama Barang',
            'Total Mutasi',
            'Keterangan'
        ];
    }

    public function map($doctor): array
    {
        return [
            $doctor->product->code,
            $doctor->product->name,
            $doctor->qty,
            $doctor->type,
        ];
    }
}

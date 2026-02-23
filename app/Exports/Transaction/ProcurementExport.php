<?php

namespace App\Exports\Transaction;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProcurementExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(public $procurements) {}

    public function collection()
    {
        return $this->procurements;
    }

    public function headings(): array
    {
        return [
            'Kode',
            'Total Barang',
            'Total Qty',
            'Total Pengeluaran',
            'Tanggal Pengajuan',
            'Status'
        ];
    }

    public function map($item): array
    {
        return [
            $item->code,
            $item->items_count,
            $item->total_qty,
            $item->total_price,
            $item->created_at->format('Y-m-d'),
            $item->status,
        ];
    }
}

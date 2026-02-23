<?php

namespace App\Exports\Reports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    protected $type;

    protected $items;

    public function __construct($type, $items) {
        $this->type = $type;
        $this->items = $items;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->items;
    }

    public function headings(): array
    {
        switch ($this->type) {
            case 'services':
                return [
                    'Nama Dokter',
                    'Total Jadwal',
                    'Total Pelayanan',
                    'Total Biaya Pelayanan',
                ];
            case 'costs':
                return [
                    'Nama Spesialisasi',
                    'Total Pelayanan',
                    'Total Biaya Pelayanan',
                ];
            case 'inventories':
                return [
                    'Nama Produk',
                    'Total Barang Masuk',
                    'Total Barang Keluar',
                    'Stok Saat Ini'
                ];
            default:
                return [
                    'Bulan',
                    'Keuntungan',
                    'Pengeluaran',
                    'Selisih'
                ];
        }
    }

    public function map($item): array
    {
        switch ($this->type) {
            case 'services':
                return [
                    $item->doctor_name,
                    $item->total_schedules ?? 0,
                    $item->total_appointments ?? 0,
                    $item->total_price ?? 0,
                ];
            case 'costs':
                return [
                    $item->specialization_name,
                    $item->total_appointments ?? 0,
                    $item->total_price ?? 0,
                ];
            case 'inventories':
                return [
                    $item->product_name,
                    $item->total_in ?? 0,
                    $item->total_out ?? 0,
                    $item->product_stock ?? 0,
                ];
            case 'income':
                return [
                    $item['month'],
                    $item['revenue'] ?? 0,
                    $item['expense'] ?? 0,
                    $item['deviation'] ?? 0,
                ];
        }
    }
}

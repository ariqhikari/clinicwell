<?php

namespace App\Exports\Master;

use App\Models\Master\Product;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockProductExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function query()
    {
        return Product::query();
    }

    public function headings(): array
    {
        return [
            'Kode',
            'Nama Produk',
            'Stok',
        ];
    }

    public function map($product): array
    {
        return [
            $product->code,
            $product->name,
            0,
        ];
    }
}

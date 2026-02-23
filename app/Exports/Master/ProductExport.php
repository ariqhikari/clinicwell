<?php

namespace App\Exports\Master;

use App\Models\Master\Product;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(public $products) {}

    public function collection()
    {
        return $this->products;
    }

    public function headings(): array
    {
        return [
            'Kode Barang',
            'Nama Barang',
            'Minimum Stok',
            'Stok Saat Ini',
            'Deskripsi',
        ];
    }

    public function map($product): array
    {
        return [
            $product->code,
            $product->name,
            $product->min_stock,
            $product->stock,
            $product->description,
        ];
    }
}

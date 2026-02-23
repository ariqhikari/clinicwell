<?php

namespace App\Imports\Master;

use App\Models\Master\Inventory;
use App\Models\Master\Product;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;

class StockProductsImport implements ToCollection, WithStartRow
{
    public $type;

    public function __construct($type) {
        $this->type = $type;
    }

    /**
     * @return int
     */
    public function startRow(): int
    {
        return 2;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Support\Collection|null
    */
    public function collection(Collection $rows)
    {
        try {
            DB::beginTransaction();
            foreach ($rows as $row) {
                if($row[0]) {
                    $product = Product::query()
                        ->where('code', $row[0])
                        ->first();

                    $currentStock = $product->stock;
                    switch ($this->type) {
                        case 'in':
                            $currentStock = $product->stock + intval($row[2]);
                            break;
                        case 'out':
                            $currentStock = $product->stock - intval($row[2]);
                            break;
                        default:
                            $currentStock = intval($row[2]);
                            break;
                    }

                    $product->update([
                        'stock' => $currentStock
                    ]);

                    if(in_array($this->type, ['in', 'out'])) {
                        Inventory::create([
                            'product_id' => $product->id,
                            'type' => $this->type,
                            'qty' => intval($row[2])
                        ]);
                    }
                }
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}

<?php

namespace App\Imports\Transaction;

use App\Models\Master\Product;
use Exception;
use App\Models\Pharmacy\Medicine;
use App\Models\Transaction\Procurement;
use App\Models\Transaction\ProcurementItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ProcurementsImport implements ToCollection, WithStartRow
{
    /**
     * @return int
     */
    public function startRow(): int
    {
        return 2;
    }

    // public function model(array $row)
    // {
    //     $item = Medicine::firstOrCreate(
    //         ['name' => $row[1]],
    //         ['is_active' => true]
    //     );

    //     return new Procurement([
    //         'name' => $row[0],
    //         'specialization_id' => $specialization->id,
    //         'price' => $row[2],
    //         'description' => $row[3],
    //     ]);
    // }

    /**
     * @param array $row
     *
     * @return \Illuminate\Support\Collection|null
     */
    public function collection(Collection $rows)
    {
        try {
            DB::beginTransaction();

            if (count($rows) > 0) {
                $procurement = Procurement::query()
                    ->create([
                        'status' => 'pending'
                    ]);
            }

            foreach ($rows as $row) {
                if ($row[0]) {
                    $item = Product::query()
                        ->where('code', $row[0])
                        ->first();

                    if (isset($item)) {
                        ProcurementItem::query()
                            ->create([
                                'procurement_id' => $procurement->id,
                                'item_id' => $item->id,
                                'qty' => (int) $row[2],
                                'price' => (int) $item->price,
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

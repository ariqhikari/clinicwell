<?php

namespace App\Imports\Master;

use App\Models\Master\Specialization;
use App\Models\Master\Treatment;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class TreatmentsImport implements ToModel, WithStartRow
{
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
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $specialization = Specialization::firstOrCreate(
            ['name' => $row[1]],
            ['is_active' => true]
        );

        return new Treatment([
            'name' => $row[0],
            'specialization_id' => $specialization->id,
            'price' => $row[2],
            'description' => $row[3],
        ]);
    }
}

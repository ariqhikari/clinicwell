<?php

namespace App\Imports\Master;

use App\Models\Master\Specialization;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class SpecializationsImport implements ToModel, WithStartRow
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
        return new Specialization([
            'name' => $row[0],
            'description' => $row[1],
            'is_active' => true
        ]);
    }
}

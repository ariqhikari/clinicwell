<?php

namespace App\Imports\Master;

use App\Models\Master\Patient;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class PatientsImport implements ToModel, WithStartRow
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
        if(isset($row[0])) {
            return new Patient([
                'name' => $row[0],
                'id_number' => $row[1],
                'birth_date' => \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row[2]),
                'email' => $row[3],
                'gender' => $row[4] == 'Laki-Laki' ? 'male' : 'female',
                'handphone' => $row[5],
                'address' => $row[6],
            ]);
        }
    }
}

<?php

namespace App\Imports\Auth;

use App\Models\Auth\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class UsersImport implements ToModel, WithStartRow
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
        if(isset($row[0]))
        {
            $role = 'admin';
            switch ($row[1]) {
                case 'Kasir':
                    $role = 'cashier';
                case 'Dokter':
                    $role = 'doctor';
                case 'Admin':
                    $role = 'admin';
            }

            return new User([
                'name' => $row[0],
                'role' => $role,
                'email' => $row[2],
                'password' => Hash::make($row[3]),
                'handphone' => $row[4],
                'address' => $row[5],
                'is_active' => true,
            ]);
        }
    }
}

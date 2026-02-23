<?php

namespace App\Imports\Master;

use App\Enums\DoctorType;
use App\Models\Auth\User;
use App\Models\Master\Doctor;
use App\Models\Master\Specialization;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class DoctorsImport implements ToModel, WithStartRow
{
    public $type;

    public function __construct(string $type) {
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
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        switch ($this->type) {
            case DoctorType::DOCTOR:
                $specialization = Specialization::firstOrCreate(
                    ['name' => $row[4]],
                    ['is_active' => true]
                );

                $user = User::firstOrCreate(
                    ['email' => $row[1]],
                    [
                        'role' => DoctorType::DOCTOR,
                        'name' => $row[0],
                        'email' => $row[1],
                        'password' => Hash::make($row[3]),
                        'address' => $row[10],
                        'handphone' => $row[5],
                        'is_active' => true,
                    ]
                );

                return new Doctor([
                    'user_id' => $user->id,
                    'specialization_id' => $specialization ? $specialization->id : null,
                    'doctor_license' => $row[2],
                    'date_started_work' => Carbon::createFromFormat('m-d-Y', $row[6]),
                    'job_title' => $row[7],
                    'practice_license' => $row[8],
                    'speciality' => $row[9],
                    'type' => DoctorType::DOCTOR
                ]);
            case DoctorType::NURSE:
                $user = User::firstOrCreate(
                    ['email' => $row[1]],
                    [
                        'role' => DoctorType::NURSE,
                        'name' => $row[0],
                        'email' => $row[1],
                        'password' => Hash::make($row[3]),
                        'address' => $row[9],
                        'handphone' => $row[4],
                        'is_active' => true,
                    ]
                );

                return new Doctor([
                    'user_id' => $user->id,
                    'specialization_id' => null,
                    'doctor_license' => $row[2],
                    'date_started_work' => Carbon::createFromFormat('m-d-Y', $row[5]),
                    'job_title' => $row[6],
                    'practice_license' => $row[7],
                    'speciality' => $row[8],
                    'type' => DoctorType::NURSE
                ]);
            case DoctorType::STAFF:
                $user = User::firstOrCreate(
                    ['email' => $row[1]],
                    [
                        'role' => DoctorType::STAFF,
                        'name' => $row[0],
                        'email' => $row[1],
                        'password' => Hash::make($row[2]),
                        'address' => $row[8],
                        'handphone' => $row[3],
                        'is_active' => true,
                    ]
                );

                return new Doctor([
                    'user_id' => $user->id,
                    'specialization_id' => null,
                    'doctor_license' => null,
                    'date_started_work' => Carbon::createFromFormat('m-d-Y', $row[4]),
                    'job_title' => $row[5],
                    'practice_license' => $row[6],
                    'speciality' => $row[7],
                    'type' => DoctorType::STAFF
                ]);
        }
    }
}

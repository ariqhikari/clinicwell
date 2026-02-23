<?php

namespace App\Exports\Master;

use App\Models\Master\Patient;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PatientExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(public $patients) {}

    public function collection()
    {
        return $this->patients;
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Email',
            'Kode Pasien',
            'No. Rekam Medis',
            'No. Telepon/HP',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Alamat',
        ];
    }

    public function map($doctor): array
    {
        return [
            $doctor->name,
            $doctor->email,
            $doctor->unique_id,
            $doctor->medical_record_no,
            $doctor->handphone,
            $doctor->birth_date,
            $doctor->gender,
            $doctor->address,
        ];
    }
}

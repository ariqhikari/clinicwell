<?php

namespace App\Exports\Master;

use App\Models\Master\Doctor;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DoctorExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(public $doctors) {}

    public function collection()
    {
        return $this->doctors;
    }

    public function headings(): array
    {
        return [
            'Nama Dokter',
            'Spesialisasi',
            'No. Surat Izin Praktek',
            'Status',
        ];
    }

    public function map($doctor): array
    {
        return [
            $doctor->user->name,
            $doctor->specialization ? $doctor->specialization->name : '-',
            $doctor->doctor_license,
            $doctor->user->is_active ? 'Aktif' : 'Tidak Aktif',
        ];
    }
}

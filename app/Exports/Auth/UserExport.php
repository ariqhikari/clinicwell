<?php

namespace App\Exports\Auth;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(public $users) {}

    public function collection()
    {
        return $this->users;
    }

    public function headings(): array
    {
        return [
            'Nama Lengkap',
            'Email',
            'Role',
            'No. Telepon/Handphone',
            'Alamat',
            'Status',
        ];
    }

    public function map($doctor): array
    {
        return [
            $doctor->name,
            $doctor->email,
            $doctor->role,
            $doctor->handphone,
            $doctor->address,
            $doctor->is_active ? 'Aktif' : 'Tidak Aktif',
        ];
    }
}

<?php

namespace App\Exports\Transaction;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;


class AppointmentExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public $appoinments;

    public function __construct($appoinments) {
        $this->appoinments = $appoinments;
    }

    public function collection()
    {
        return $this->appoinments;
    }

    public function headings(): array
    {
        return [
            'No. Pemeriksaan',
            'Nama Pasien',
            'No. Rekam Medis',
            'Nama Dokter',
            'Layanan',
            'Tanggal',
            'Jam Mulai',
            'Jam Akhir',
            'Catatan',
            'Status',
        ];
    }

    public function map($row): array
    {
        $treatments = [];
        if($row->medicalCheckup && $row->medicalCheckup->treatments) {
            foreach ($row->medicalCheckup->treatments as $value) {
                $treatments[] = $value->treatment->name;
            }
        }

        return [
            $row->code,
            $row->patient->name,
            $row->patient->medical_record_no,
            $row->doctor->user->name,
            implode(',', $treatments),
            $row->date,
            $row?->doctorScheduleTime?->start_time,
            $row?->doctorScheduleTime?->end_time,
            $row->note,
            $row->booking_status ? 'Aktif' : 'Tidak Aktif',
        ];
    }
}

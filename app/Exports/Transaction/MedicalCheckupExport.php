<?php

namespace App\Exports\Transaction;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MedicalCheckupExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(public $checkups) {}

    public function collection()
    {
        return $this->checkups;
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

    public function map($medicalCheckup): array
    {
        $treatments = [];
        if($medicalCheckup->treatments) {
            foreach ($medicalCheckup->treatments as $value) {
                $treatments[] = $value->treatment->name;
            }
        }

        return [
            $medicalCheckup->appointment->code,
            $medicalCheckup->appointment->patient->name,
            $medicalCheckup->appointment->patient->medical_record_no,
            $medicalCheckup->appointment->doctor->user->name,
            implode(',', $treatments),
            $medicalCheckup->appointment->date,
            $medicalCheckup->appointment?->doctorScheduleTime?->start_time,
            $medicalCheckup->appointment?->doctorScheduleTime?->end_time,
            $medicalCheckup->appointment->note,
            $medicalCheckup->appointment->booking_status ? 'Aktif' : 'Tidak Aktif',
        ];
    }
}

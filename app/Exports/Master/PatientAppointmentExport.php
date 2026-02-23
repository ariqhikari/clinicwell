<?php

namespace App\Exports\Master;

use App\Models\Master\Patient;
use App\Models\Transaction\Appointment;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PatientAppointmentExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public Patient $patient;

    public function __construct(Patient $patient) {
        $this->patient = $patient;
    }

    public function query()
    {
        return Appointment::query()
            ->with([
                'doctor.user',
                'doctorScheduleTime',
                'medicalCheckup.treatment'
            ])
            ->where('patient_id', $this->patient->id);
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
        return [
            $row->code,
            $this->patient->name,
            $this->patient->medical_record_no,
            $row->doctor->user->name,
            $row->medicalCheckup?->treatment?->name,
            $row->date,
            $row?->doctorScheduleTime?->start_time,
            $row?->doctorScheduleTime?->end_time,
            $row->note,
            $row->booking_status ? 'Aktif' : 'Tidak Aktif',
        ];
    }
}

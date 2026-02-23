<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LogExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(public $logs, public string $type) {}

    public function collection()
    {
        return $this->logs;
    }

    public function headings(): array
    {
        if ($this->type == 'excel') {
            return [
                'Aktivitas',
                'Resource',
                'Pengguna',
                'Tanggal',
            ];
        } else {
            return [
                'Aktivitas',
                'Resource',
                'Resource Id',
                'Pengguna',
                'Tanggal',
            ];
        }
    }

    public function map($log): array
    {
        if ($this->type == 'excel') {
            return [
                $log->description,
                count($log->properties) > 0 ? $log->properties['module'] : null,
                $log->subject_id,
                $log->causer->name,
                $log->created_at,
            ];
        } else {
            return [
                $log->description,
                $log->subject_type,
                $log->subject_id,
                $log->causer->name,
                $log->created_at,
            ];
        }
    }
}

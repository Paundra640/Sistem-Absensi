<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $startDate;
    protected $endDate;
    protected $type;
    protected $class;

    public function __construct($startDate = null, $endDate = null, $type = null, $class = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->type = $type;
        $this->class = $class;
    }

    public function collection()
    {
        $query = Attendance::with('user');

        if ($this->startDate) {
            $query->whereDate('clock_time', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('clock_time', '<=', $this->endDate);
        }

        if ($this->type) {
            $query->where('type', $this->type);
        }

        if ($this->class) {
            $query->whereHas('user', function($q) {
                $q->where('class', $this->class);
            });
        }

        return $query->orderBy('clock_time', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'NIS',
            'Kelas',
            'Tingkat',
            'Jenis Absensi',
            'Tanggal',
            'Waktu',
            'Lokasi',
            'Catatan'
        ];
    }

    public function map($attendance): array
    {
        static $no = 1;
        
        return [
            $no++,
            $attendance->name,
            $attendance->employee_id ?? '-',
            $attendance->user->class ?? '-',
            $attendance->user->grade ?? '-',
            ucfirst($attendance->type),
            $attendance->clock_time->format('d/m/Y'),
            $attendance->clock_time->format('H:i:s'),
            $attendance->location ?? '-',
            $attendance->notes ?? '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
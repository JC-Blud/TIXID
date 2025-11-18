<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class ScheduleExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Schedule::with(['cinema', 'movie'])->get();
    }
    public function headings(): array
    {
        return ['No', 'Cinema', 'Film', 'Waktu', 'Harga'];
    }
public function map($schedule): array
{
    return [
        ++$this->rowNumber,
        $schedule->cinema ? $schedule->cinema->name : '',
        $schedule->movie ? $schedule->movie->title : '',
        is_array($schedule->hours) ? implode(', ', $schedule->hours) : $schedule->hours,
        'Rp ' . number_format($schedule->price, 0, ',', '.'),
    ];
}
}

<?php

namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class PromoExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Promo::all();
    }
    public function headings(): array
    {
        return ['No', 'Kode promo', 'Total Potongan', 'Tipe'];
    }
    public function map($promo): array
    {
        return [
            ++$this->rowNumber,
            $promo->promo_code,
            $promo->type === 'percent'? $promo->discount . '%': 'Rp.' . number_format($promo->discount, 0, ',', '.'),
            $promo->type,
    ];
    }
}

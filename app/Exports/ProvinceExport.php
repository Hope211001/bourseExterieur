<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class ProvinceExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $regions;

    public function __construct($regions)
    {
        $this->regions = $regions;
    }

    public function collection()
    {
        return $this->regions;
    }

    public function headings(): array
    {
        return [
            'Numéro',
            'province',
        ];
    }

    public function map($regions): array
    {
        return [
            $regions->id,
            $regions->PROVINCE,
        ];
    }
}

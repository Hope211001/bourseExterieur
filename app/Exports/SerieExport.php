<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

class SerieExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $series;

    public function __construct($series)
    {
        $this->series = $series;
    }

    public function collection()
    {
        return $this->series;
    }

    public function headings(): array
    {
        return [
            'Numéro',
            'serie',
            'type',
        ];
    }

    public function map($series): array
    {
        return [
            $series->id,
            $series->SERIE,
            $series->TYPE,
        ];
    }
}

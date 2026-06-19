<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class PaysExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $pays;

    public function __construct($pays)
    {
        $this->pays = $pays;
    }

    public function collection()
    {
        return $this->pays;
    }

    public function headings(): array
    {
        return [
            'Numéro',
            'Pays',
        ];
    }

    public function map($pays): array
    {
        return [
            $pays->id,
            $pays->PAYS,
        ];
    }
}

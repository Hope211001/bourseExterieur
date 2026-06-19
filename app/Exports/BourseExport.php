<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class BourseExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $bourses;

    public function __construct($bourses)
    {
        $this->bourses = $bourses;
    }

    public function collection()
    {
        return $this->bourses;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nom',
            'FILIERE',
            'DIPLOME',
            'LANGUES',
            'AGE',
            'pays_id', 
        ];
    }

    public function map($bourse): array
    {
        return [
            $bourse->id,
            $bourse->NOM,
            $bourse->FILIERE,
            $bourse->DIPLOME,
            $bourse->LANGUES,
            $bourse->AGE,
            $bourse->pays->PAYS, 
        ];
    }
}

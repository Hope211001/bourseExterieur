<?php

namespace App\Exports;

use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class ValideJaune implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    private $contenirs;

    public function __construct($contenirs)
    {
        $this->contenirs = $contenirs;
    }

    public function collection()
    {
        return $this->contenirs->map(function ($contenir) {
            $formation = $contenir->demande->candidat->formations->first();
            $serie = $formation ? $formation->serie->SERIE : null;
            $mention = $formation ? $formation->MENTION : null;
            $annee = $formation ? $formation->pivot->ANNEE : null;
            $MG = $formation ? $formation->MG : null;

            $created_at = Carbon::parse($contenir->demande->created_at)->format('d/m/Y');

            return [
                'Pays' => $contenir->bourse->pays->PAYS,
                'specialité' => $contenir->SPECIALITE,
                'ID' => $contenir->demande->matricule,
                'crée le' => $created_at,
                'Nom' => $contenir->demande->candidat->NOM,
                'Prénom' => $contenir->demande->candidat->PRENOM,
                'Région' => $contenir->demande->candidat->province->PROVINCE,
                'serie' => $serie,
                'mention' => $mention,
                'annee' => $annee,
                'MG' => $MG
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Pays',
            'spécialités',
            'numéro',
            'crée le',
            'Nom',
            'Prénom',
            'Région',
            'Bacc Série',
            'Mention',
            'Année du BAC',
            'Moyenne générale',
        ];
    }
}

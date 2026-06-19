<?php

namespace App\Exports;

use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ConfirmeJaune implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    private $demandes;

    public function __construct($demandes)
    {
        $this->demandes = $demandes;
    }

    public function collection()
    {
        return $this->demandes->map(function ($demande) {
            $bourses = $demande->bourses;
            $specialites = $bourses->pluck('pivot.SPECIALITE')->unique()->implode('-');
            $pays = $bourses->pluck('pays.PAYS')->unique()->implode('-');

            $created_at = Carbon::parse($demande->created_at)->format('d/m/Y');

            $formation = $demande->candidat->formations->first();
            $serie = $formation ? $formation->serie->SERIE : '';
            $mention = $formation ? $formation->MENTION : '';
            $annee = $formation ? $formation->pivot->ANNEE : '';
            $MG = $formation ? $formation->MG : '';

            return [
                'ID' => $demande->matricule,
                'crée le' => $created_at,
                'Nom' => $demande->candidat->NOM,
                'Prénom' => $demande->candidat->PRENOM,
                'Région' => $demande->candidat->province->PROVINCE,
                'série' => $serie,
                'mention' => $mention,
                'année' => $annee,
                'MG' => $MG,
                'Pays' => $pays,
                'spécialité' => $specialites
            ];
        });
    }

    public function headings(): array
    {
        return [
            'numéro',
            'crée le',
            'Nom',
            'Prénom',
            'Région',
            'Bacc Série',
            'Mention',
            'Année du BAC',
            'Moyenne générale',
            'Pays',
            'spécialités',
        ];
    }
}

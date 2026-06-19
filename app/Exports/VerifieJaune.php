<?php

namespace App\Exports;

use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VerifieJaune implements FromCollection, WithHeadings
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
            $bourses = $demande->bourses()->get();
            $specialites = [];
            $paysNames = [];
            $serie = '';
            $mention = '';
            $annee = '';
            $MG = '';

            foreach ($bourses as $bourse) {
                $specialites[] = $bourse->pivot->SPECIALITE;
                $paysNames[] = $bourse->pays->PAYS;
            }

            $specialite2 = implode('-', $specialites);
            $paysNames = implode('-', $paysNames);

            $created_at = Carbon::parse($demande->created_at)->format('d/m/Y');

            if ($demande->candidat->relationLoaded('formations')) {
                $formation = $demande->candidat->formations->first();
                if ($formation) {
                    $serie = $formation->serie->SERIE;
                    $mention = $formation->MENTION;
                    $annee = $formation->pivot->ANNEE;
                    $MG = $formation->MG;
                }
            }
            return [
                'ID' => $demande->matricule,
                'crée le' => $created_at,
                'Nom' => $demande->candidat->NOM,
                'Prénom' => $demande->candidat->PRENOM,
                'Région' => $demande->candidat->province->PROVINCE,
                'serie' => $serie,
                'mention' => $mention,
                'annee' => $annee,
                'MG' => $MG,
                'Pays' => $paysNames,
                'specialité' => $specialite2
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

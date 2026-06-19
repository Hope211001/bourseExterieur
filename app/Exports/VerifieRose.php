<?php

namespace App\Exports;

use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class VerifieRose implements FromCollection,WithHeadings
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
            $filiere = '';
            $mention = '';
            $annee = '';
            $diplome = '';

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
                    $filiere = $formation->filiere->FILIERE;
                    $mention = $formation->MENTION;
                    $annee = $formation->pivot->ANNEE;
                    $diplome = $formation->diplome->DIPLOME;
                }
            }
            return [
                'ID' => $demande->matricule,
                'crée le' => $created_at,
                'Nom' => $demande->candidat->NOM,
                'Prénom' => $demande->candidat->PRENOM,
                'Région' => $demande->candidat->province->PROVINCE,
                'filiere' => $filiere,
                'diplome' => $diplome,
                'annee' => $annee,
                'mention' => $mention,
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
            'filiere',
            'diplome',
            'année',
            'Mention',
            'Pays',
            'spécialités',
        ];
    }
}

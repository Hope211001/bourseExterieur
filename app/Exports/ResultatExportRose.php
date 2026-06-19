<?php

namespace App\Exports;

use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class ResultatExportRose implements FromCollection,WithHeadings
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
            $bourses = $demande->bourses()->wherePivot('CONFIRMER', true)->get();
            foreach ($bourses as $bourse) {
                $specialite = $bourse->pivot->SPECIALITE;
            }

            $paysNames = $bourses->pluck('pays.PAYS')->implode('-');
            $updatedAt = Carbon::parse($demande->updated_at)->format('d/m/Y');
            if ($demande->candidat->relationLoaded('formations')) {
                foreach ($demande->candidat->formations as $formation) {
                    $diplome = $formation->diplome->DIPLOME;
                    $mention =$formation->MENTION;
                    $annee = $formation->pivot->ANNEE;
                    $filiere = $formation->filiere->FILIERE;
                }
            };
            
            return [
                'ID' => $demande->matricule,
                'Updated_At' => $updatedAt,
                'Nom' => $demande->candidat->NOM,
                'Prénom' => $demande->candidat->PRENOM,
                'Région' => $demande->candidat->province->PROVINCE,
                'diplome' => $diplome,                    
                'mention' => $mention,                    
                'annee' => $annee,                    
                'filiere' => $filiere,              
                'Pays' => $paysNames,
                'specialité' => $specialite
            ];
        });
        
    }

    public function headings(): array
    {
        return [
            'numéro',
            'confirmé le',
            'Nom',
            'Prénom',
            'Région',
            'Bacc Série',
            'Mention',
            'Année du BAC',
            'Moyenne générale',
            'Pays',
            'spécialité',
        ];
    }
}

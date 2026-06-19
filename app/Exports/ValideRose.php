<?php

namespace App\Exports;

use App\Models\Contenir;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class ValideRose implements FromCollection, WithHeadings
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
            $diplome = $formation ? $formation->diplome->DIPLOME : null;
            $mention = $formation ? $formation->MENTION : null;
            $annee = $formation ? $formation->pivot->ANNEE : null;
            $filiere = $formation ? $formation->filiere->FILIERE : null;

            $created_at = Carbon::parse( $contenir->demande->created_at)->format('d/m/Y');

            return [
                'Pays' => $contenir->bourse->pays->PAYS,
                'specialité' =>  $contenir->SPECIALITE,
                'crée le' =>  $created_at,
                'ID' => $contenir->demande->matricule,
                'Nom' =>  $contenir->demande->candidat->NOM,
                'Prénom' =>  $contenir->demande->candidat->PRENOM,
                'Région' =>  $contenir->demande->candidat->province->PROVINCE,
                'diplome' => $diplome,
                'mention' => $mention,
                'annee' => $annee,
                'filiere' => $filiere
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Pays',
            'spécialités',
            'crée le',
            'numéro',
            'Nom',
            'Prénom',
            'Région',
            'diplome',
            'Mention',
            'Année du diplome',
            'filiere',
        ];
    }
}

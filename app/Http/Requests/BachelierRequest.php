<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BachelierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            /**
             * candidat
             */
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'DN' => 'required|date',
            'LN' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telc' => 'required|string|max:20',
            'telu' => 'nullable|string|max:20',
            'adresseu' => 'nullable|string|max:255',
            'sexe' => 'required|in:MASCULIN,FEMININ', // Exemple d'une validation avec des valeurs prédéfinies
            'SF' => 'required|string|max:255',
            'nationalite' => 'required|string|max:255',
            'age' => 'required|integer|min:10',
            'province' => 'required|exists:provinces,id', // Vérifie que l'ID de la province existe dans la table 'provinces'
            'photo_candidat' => 'required|file|mimes:jpeg,png,jpg',
            /**
             * bachelier
             */
            'nomP' => 'nullable|string|max:255',
            'nbrfs' => 'nullable|string|max:255',
            'profP' => 'nullable|string|min:2|max:255',
            'profM' => 'nullable|string|min:2|max:255',
            'profT' => 'nullable|string|min:2|max:255',
            'nomT' => 'nullable|string|min:2|max:255',
            'nomM' => 'nullable|string|min:2|max:255',

            /**
             * bacc
             */
            'baccalaureat' => 'required', // Exemple de règle : champ requis
            'bacc_annee' => 'required|date_format:Y', // Année sous forme YYYY
            'bacc_lieu' => 'required|string|max:255',
            'generale' => 'nullable|exists:series,id',
            'technique' => 'nullable|exists:series,id',
            'bacc_mention' => 'required',
            'moyenne_generale' => 'required|string|min:2|max:255',
            /**
             * formation
             */
            'seconde' => 'nullable|string|max:255',
            'premiere' => 'nullable|string|max:255',
            'licence1' => 'nullable|string|max:255',
            'licence2' => 'nullable|string|max:255',
            'classe1_annee' => 'nullable|string|max:255',
            'classe1_lieu' => 'nullable|string|max:255',
            'classe2_annee' => 'nullable|string|max:255',
            'classe2_lieu' => 'nullable|string|max:255',
            /**
             * autre formation
             */
            'autre_formation.*' => 'nullable|string|max:255',
            'duree_formation.*' => 'nullable|string|max:255',
            'lieu_formation.*' => 'nullable|string|max:255',
            'type_formation.*' => 'nullable|string|max:255',
            /**
             * langue
             */
            'francais_comprendre' => 'required|string|max:255',
            'francais_ecrire' => 'required|string|max:255',
            'francais_parler' => 'required|string|min:2|max:255',
            'francais_lire' => 'required|string|min:2|max:255',
            'anglais_comprendre' => 'required|string|min:2|max:255',
            'anglais_ecrire' => 'required|string|min:2|max:255',
            'anglais_parler' => 'required|string|min:2|max:255',
            'anglais_lire' => 'required|string|min:2|max:255',
            'autre_langues.*' => 'nullable|string|max:255',
            /**
             * piece
             */
            'photo_diplome' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            'photo_releve' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            'photo_bulletin1' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            'photo_bulletin2' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            'photo_copie' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            'photo_candidat' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            'autre_img.*' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            /**
             * bourses
             */
            'bourse_id' => 'nullable|exists:bourses,id', // Valider que l'ID de la bourse existe dans la table "bourses"
            'specialite_id' => 'nullable|string|max:255', // Valider que l'ID de la spécialité existe dans la table "specialites"
            'bourse.*' => 'nullable|exists:bourses,id', // Valider que chaque ID de bourse existe dans la table "bourses"
            'specialite.*' => 'nullable|string|max:255', // Valider que chaque spécialité est une chaîne de caractères de 255 caractères max

            // /**
            //  * bacc
            //  */
            //  'pieces_files.*' => 'required|file|mimes:jpeg,png,jpg,jpg',



        ];
    }
}

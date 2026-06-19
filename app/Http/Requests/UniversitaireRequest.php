<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UniversitaireRequest extends FormRequest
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
             * bourses
             */
            'bourse_id' => 'nullable|exists:bourses,id', // Valider que l'ID de la bourse existe dans la table "bourses"
            'specialite_id' => 'nullable|string|max:255', // Valider que l'ID de la spécialité existe dans la table "specialites"
            'bourse.*' => 'nullable|exists:bourses,id', // Valider que chaque ID de bourse existe dans la table "bourses"
            'specialite.*' => 'nullable|string|max:255', // Valider que chaque spécialité est une chaîne de caractères de 255 caractères max
        ];
    }
}

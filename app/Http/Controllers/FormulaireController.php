<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Pays;
use App\Models\Piece;
use App\Models\Serie;
use App\Mail\TestMail;
use App\Models\Bourse;
use App\Models\Langue;
use App\Models\Demande;
use App\Models\Diplome;
use App\Models\Filiere;
use App\Models\Sejours;
use App\Models\Candidat;
use App\Models\Province;
use App\Models\Bachelier;
use App\Models\Formation;
use App\Models\Profession;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\PosteUniversitaire;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use App\Http\Requests\BachelierRequest;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class FormulaireController extends Controller
{

    // Ouvrir la page pour enregistrer la demande bachelier
    public function formulaireBachelier(Request $request)
    {
        $bachelier_id = $request->bachelier_id;
        $bachelier_pays = $request->bachelier_pays;
        $bachelier_diplome = $request->bachelier_diplome;
        $bachelier_filiere = $request->bachelier_filiere;
        $bachelier_age = $request->bachelier_age;
        $langues = Langue::all();
        $bourseBachelier = Bourse::where('FICHE', false)->get();
        $provinces = Province::all();
        $generale = Serie::where('TYPE', 'GENERALE')->get();
        $technique = Serie::where('TYPE', 'TECHNIQUE')->get();
        $licence1 = Diplome::where('TYPE', 'LICENCE1')->first();
        $licence2 = Diplome::where('TYPE', 'LICENCE2')->first();
        $premiere = Diplome::where('TYPE', 'PREMIERE')->first();
        $seconde = Diplome::where('TYPE', 'SECONDE')->first();
        $francais = Langue::where('LANGUE', 'LIKE', '%francais%')->first();
        $anglais = Langue::where('LANGUE', 'LIKE', '%anglais%')->first();
        $baccalaureat = Diplome::where('TYPE', 'BACC')->first();
        return view('formulaire.bachelier', compact(
            'bachelier_id',
            'bachelier_pays',
            'bachelier_diplome',
            'bachelier_filiere',
            'bachelier_age',
            'langues',
            'bourseBachelier',
            'provinces',
            'generale',
            'technique',
            'licence1',
            'licence2',
            'premiere',
            'seconde',
            'baccalaureat',
            'francais',
            'anglais',
        ));
    }


    public function seulBourse(Request $request, $id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
            $bourse = Bourse::with('pays')->findOrFail($decryptedId)->first();

            if ($bourse) {
                return view('client.seulBourse', compact('bourse'));
            } else {
                return back()->withErrors(['La bourse demandée n\'existe pas.']);
            }
        } catch (DecryptException $e) {
            return back()->withErrors([$e->getMessage()]);
        }
    }



    // Ouvrir la page pour enregistrer la demande universitaire
    public function formulaireUniversitaire(Request $request)
    {
        $universitaire_id = $request->universitaire_id;
        $universitaire_pays = $request->universitaire_pays;
        $universitaire_diplome = $request->universitaire_diplome;
        $universitaire_filiere = $request->universitaire_filiere;
        $universitaire_age = $request->universitaire_age;
        $langues = Langue::all();
        $bourseUniversitaire = Bourse::where('FICHE', true)->get();
        $provinces = Province::all();
        $generale = Serie::where('TYPE', 'GENERALE')->get();
        $technique = Serie::where('TYPE', 'TECHNIQUE')->get();
        $diplome = Diplome::where('TYPE', 'UNIVERSITAIRE')->get();
        $francais = Langue::where('LANGUE', 'LIKE', '%francais%')->first();
        $anglais = Langue::where('LANGUE', 'LIKE', '%anglais%')->first();
        $baccalaureat = Diplome::where('TYPE', 'BACC')->first();
        return view('formulaire.universitaire', compact(
            'universitaire_id',
            'universitaire_pays',
            'universitaire_diplome',
            'universitaire_filiere',
            'universitaire_age',
            'langues',
            'bourseUniversitaire',
            'provinces',
            'generale',
            'technique',
            'diplome',
            'baccalaureat',
            'francais',
            'anglais',
        ));
    }


    //formulaire fiche rose
    public function UniversitaireStore(Request $request)
    {
        DB::beginTransaction();
        try {

            $emailCandidat = $request->input('email');
            $dateSeuil = Carbon::now()->subYears(2)->toDateString();
            $bourse_autre = $request->input('bourse_id');
            $bourseIds = $request->input('bourse', []);

            $demandesQuery = Demande::where('created_at', '>=', $dateSeuil);

            //verifier dans une seule bourse
            if (!empty($bourse_autre) && !empty($emailCandidat)) {
                $demandes = $demandesQuery->whereHas('bourses', function ($query) use ($bourse_autre) {
                    $query->where('id', $bourse_autre);
                })
                    ->whereHas('candidat', function ($query) use ($emailCandidat) {
                        $query->where('email', $emailCandidat);
                    })
                    ->exists();

                if ($demandes) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Vous avez déjà demandé cette bourse. Validée pendant 2 ans.');
                }
            }

            //verifer dans plusieur bourse
            if (!empty($bourseIds) && !empty($emailCandidat)) {
                foreach ($bourseIds as $bourseId) {
                    $demandes = $demandesQuery->whereHas('bourses', function ($query) use ($bourseId) {
                        $query->where('id', $bourseId);
                    })
                        ->whereHas('candidat', function ($query) use ($emailCandidat) {
                            $query->where('email', $emailCandidat);
                        })
                        ->exists();

                    if ($demandes) {
                        DB::rollBack();
                        return redirect()->back()->with('error', 'Vous avez déjà demandé cette bourse. Validée pendant 2 ans.');
                    }
                }
            }


            // // Récupérer l'email saisi par le candidat depuis la requête
            // $emailCandidat = $request->input('email');

            // // Récupérer la date seuil il y a deux ans
            // $dateSeuil = Carbon::now()->subYears(2)->toDateString();

            // // Si le candidat existe
            // if ($emailCandidat) {
            //     $doublantDemande = Candidat::where('EMAIL', $emailCandidat)
            //         ->where('created_at', '>=', $dateSeuil)
            //         ->exists();

            //     if ($doublantDemande) {
            //         DB::rollBack();
            //         Session::flash('error', 'Vous avez déjà effectué une demande de bourse. Valider pendant 2 ans');
            //         return redirect()->route('client');
            //     }
            // }

            /**
             * piece
             */
            function uploadFile2($request, $fileInputName)
            {
                if ($request->hasFile($fileInputName)) {
                    $file = $request->file($fileInputName);
                    $originalName = $file->getClientOriginalName();
                    $fileName = uniqid() . '_' . $originalName;
                    return $file->storeAs('', $fileName, 'public');
                }
                return null;
            }
            // Utilisation de la fonction pour téléverser différents types de fichiers
            $photo_diplome = uploadFile2($request, 'photo_diplome');
            $photo_releve = uploadFile2($request, 'photo_releve');
            $photo_bulletin1 = uploadFile2($request, 'photo_bulletin1');
            $photo_bulletin2 = uploadFile2($request, 'photo_bulletin2');
            $photo_copie = uploadFile2($request, 'photo_copie');
            $img_candidat =  uploadFile2($request, 'photo_candidat');


            // autre piece
            $autreImages = $request->file('autre_img');
            $result = [];
            if (!empty($autreImages)) {
                foreach ($autreImages as $key => $image) {
                    $fileName = uniqid() . '_' . $image->getClientOriginalName();
                    $autre2 = $image->storeAs('', $fileName, 'public'); // Stocker les images dans le dossier 'public/images'
                    $result[] = $autre2;
                }
            }
            // Convertir le tableau en chaîne JSON si tu veux stocker plusieurs chemins d'images dans un seul champ
            $autreImagesJSON = json_encode($result);

            $piece = Piece::create([
                'DIPLOME' => $photo_diplome,
                'RELEVE' => $photo_releve,
                "BULLETIN1" => $photo_bulletin1,
                "BULLETIN2" => $photo_bulletin2,
                "COPIE" => $photo_copie,
                "AUTRES" => $autreImagesJSON,
            ]);


            /*
             * Numero matricule
             * */
            $latest = Demande::withTrashed()
                ->orderBy('id', 'desc')
                ->first();
            // Déterminez le préfixe en fonction du sexe
            $sexe = strtoupper($request->input('sexe'));
            $prefix = ($sexe === 'MASCULIN') ? 'M' : 'F';

            // Générer le nouvel identifiant
            if ($latest) {
                // Extraire le numéro de séquence de l'identifiant
                $lastId = intval(substr($latest->matricule, strlen($prefix))); // Ignorer le préfixe et convertir le reste en entier
                $lastId++; // Incrémenter l'ID pour obtenir le prochain

                // Déterminer le nombre de zéros à ajouter en fonction de la longueur de l'ID
                $zeroCount = 5 - strlen($lastId); // Calculer le nombre de zéros nécessaires
                $zeros = str_repeat('0', max(0, $zeroCount)); // Créer une chaîne de zéros

                $newId = $prefix . $zeros . $lastId; // Créer le nouvel identifiant complet
            } else {
                $newId = $prefix . '00001'; // Si c'est le premier enregistrement
            }

            // Vérifier si le matricule généré existe déjà
            while (Demande::where('matricule', $newId)->exists()) {
                // Incrémenter l'ID jusqu'à ce qu'il soit unique
                $lastId++;
                $zeroCount = 5 - strlen($lastId); // Calculer le nombre de zéros nécessaires
                $zeros = str_repeat('0', max(0, $zeroCount)); // Créer une chaîne de zéros
                $newId = $prefix . $zeros . $lastId;
            }

            //Enrregistremen du candidat
            $candidat = Candidat::create([
                "NOM" => $request->input('nom'),
                "PRENOM" => $request->input('prenom'),
                "DATE_NAISSANCE" => $request->input('DN'),
                "LIEU_NAISSANCE" => $request->input('LN'),
                "ADRESSE" => $request->input('adresse'),
                "EMAIL" => $request->input('email'),
                "TELC" => $request->input('telc'),
                "TELU" => $request->input('telu'),
                "ADRU" => $request->input('adresseu'),
                "SEXE" => $request->input('sexe'),
                "SITUATION_FAMILIALE" => $request->input('SF'),
                "NATIONALITE" => $request->input('nationalite'),
                "AGE" => $request->input('age'),
                "PHOTO" => $img_candidat,
                "province_id" => $request["province"],

            ]);

            /*
             * UNIVERSITAIRE
             * */
            PosteUniversitaire::create([
                "candidat_id" => $candidat->id,
                "NOMC" => $request->input('nomC'),
                "ADRESSEC" => $request->input('adresseC'),
                "NBRENF" => $request->input('nbrenf'),
                "ACHARGE" => $request->input('acharge'),
                "DONT" => $request->input('dont'),
                "RECHERCHE" => $request->input('recherche'),
            ]);


            /*
             * FORMATION
             * */
            $autres_formations = $request->input('autre_formation');
            $durees_formations = $request->input('duree_formation');
            $lieux_formations = $request->input('lieu_formation');
            $type_formation = $request->input('type_formation');
            //autre formation
            if (
                is_array($autres_formations) &&
                is_array($durees_formations) &&
                is_array($lieux_formations)
            ) {
                foreach ($autres_formations as $key => $autreFormation) {
                    if (
                        isset($autreFormation) && isset($durees_formations[$key]) && isset($lieux_formations[$key]) &&
                        !empty($autres_formations) &&
                        !empty($durees_formations) &&
                        !empty($lieux_formations)
                    ) {
                        $diplome_format = strtolower($autreFormation);
                        $diplome = Diplome::firstOrCreate([
                            'DIPLOME' => $diplome_format,
                            'TYPE' => $type_formation,
                        ]);
                        $formation = Formation::create([
                            'diplome_id' => $diplome->id,
                        ]);
                        $annee = $durees_formations[$key];
                        $lieu = $lieux_formations[$key];
                        $candidat->formations()->attach($formation->id, [
                            'ANNEE' => $annee,
                            'LIEU' => $lieu,
                        ]);
                    }
                }
            }

            // bacc
            $generale = $request->input('generale');
            $technique = $request->input('technique');
            if (!empty($generale)) {
                $bacc_generale = Formation::create([
                    'diplome_id' => $request->input('baccalaureat'),
                    'serie_id' => $generale,
                    'MENTION' => $request->input('bacc_mention'),
                    'MG' => $request->input('moyenne_generale'),
                ]);

                $candidat->formations()->attach($bacc_generale->id, [
                    'ANNEE' => $request->input('bacc_annee'),
                    'LIEU' =>  $request->input('bacc_lieu'),
                ]);
            }

            if (!empty($technique)) {
                $bacc_technique = Formation::create([
                    'diplome_id' => $request->input('baccalaureat'),
                    'serie_id' => $technique,
                    'MENTION' => $request->input('bacc_mention'),
                    'MG' => $request->input('moyenne_generale'),
                ]);

                $candidat->formations()->attach($bacc_technique->id, [
                    'ANNEE' => $request->input('bacc_annee'),
                    'LIEU' =>  $request->input('bacc_lieu'),
                ]);
            }

            // derner_diplome apart bacc
            $filiere = $request->input('filiere_dernier_diplome');
            if (!empty($filiere)) {
                $verified_filiere = strtolower($filiere);
                $filiere_id = Filiere::firstOrCreate([
                    'FILIERE' => $verified_filiere,
                ]);
                $formation_dernier_diplom = Formation::create([
                    'diplome_id' => $request->input('dernier_diplome'),
                    'MENTION' => $request->input('diplome_mention'),
                    'filiere_id' => $filiere_id->id,
                ]);
                $candidat->formations()->attach($formation_dernier_diplom->id, [
                    'ANNEE' => $request->input('annee_dernier_diplome'),
                    'LIEU' =>  $request->input('etablissement_dernier_diplome'),
                ]);
            }

            /*
             * LANGUES
             * */

            // francais
            $francais = $request->input('francais');
            if (!empty($francais)) {
                $candidat->langues()->attach($francais, [
                    'COMPRENDRE' => $request->input('francais_comprendre'),
                    'ECRIRE' => $request->input('francais_ecrire'),
                    'PARLER' => $request->input('francais_parler'),
                    'LIRE' => $request->input('francais_lire'),
                ]);
            }

            // Anglais
            $anglais = $request->input('anglais');
            if (!empty($anglais)) {
                $candidat->langues()->attach($anglais, [
                    'COMPRENDRE' => $request->input('anglais_comprendre'),
                    'ECRIRE' => $request->input('anglais_ecrire'),
                    'PARLER' => $request->input('anglais_parler'),
                    'LIRE' => $request->input('anglais_lire'),
                ]);
            }

            //autre langues
            $autre_comprendre = $request->input('autre_comprendre');
            $autre_parler = $request->input('autre_parler');
            $autre_lire = $request->input('autre_lire');
            $autre_ecrire = $request->input('autre_ecrire');
            $autre_langues = $request->input('autre_langues');

            if (
                is_array($autre_langues) &&
                is_array($autre_parler) &&
                is_array($autre_ecrire) &&
                is_array($autre_lire) &&
                is_array($autre_comprendre)
            ) {
                foreach ($autre_langues as $key => $langue) {
                    if (
                        isset($autre_comprendre[$key], $autre_parler[$key], $autre_ecrire[$key], $autre_lire[$key], $autre_langues[$key]) &&
                        !empty($autre_comprendre[$key]) &&
                        !empty($autre_parler[$key]) &&
                        !empty($autre_ecrire[$key]) &&
                        !empty($autre_lire[$key]) &&
                        !empty($autre_langues[$key])
                    ) {
                        $langues_value = strtolower($langue);
                        $langues = Langue::firstOrCreate([
                            'LANGUE' => $langues_value,
                        ]);

                        $candidat->langues()->attach($langues->id, [
                            'COMPRENDRE' => $autre_comprendre[$key],
                            'ECRIRE' => $autre_ecrire[$key],
                            'PARLER' => $autre_parler[$key],
                            'LIRE' => $autre_lire[$key],
                        ]);
                    }
                }
            }
            /**
             * demande
             */
            $demande = Demande::create([
                "matricule" => $newId,
                "candidat_id" => $candidat->id,
            ]);


            /**
             * Contenir
             */
            // $bourse_autre = $request->input('bourse_id');
            $specialite_autre = $request->input('specialite_id');
            // $bourseIds = $request->input('bourse', []);
            $specialites = $request->input('specialite', []);

            if (!empty($bourse_autre) && !empty($specialite_autre)) {
                $demande->bourses()->attach($bourse_autre, ['SPECIALITE' => $specialite_autre, 'piece_id' => $piece->id]);
            } else {
                // Parcourir les bourses et leurs spécialités associées
                foreach ($bourseIds as $index => $bourseId) {
                    // Vérifier si l'index existe dans le tableau des spécialités
                    if (array_key_exists($index, $specialites)) {
                        $specialite = trim($specialites[$index]); // Récupérer la spécialité correspondante
                        if (!empty($specialite)) {
                            // Attacher la bourse avec la spécialité à la demande
                            $demande->bourses()->attach($bourseId, ['SPECIALITE' => $specialite, 'piece_id' => $piece->id]);
                        }
                    }
                }
            }

            /**
             * PROFESSION
             */
            $type_activite = $request->input('type');
            $fonction = $request->input('fonction');
            $responsabilite = $request->input('responsabilite');
            $lieu_activite = $request->input('lieu_activite');
            $date_debut_activite = $request->input('date_debut_activite');
            $date_fin_activite = $request->input('date_debut_activite');
            if (!empty($fonction)) {
                $fonction_values = strtolower($fonction);
                $profession = Profession::firstOrCreate([
                    'FONCTION' => $fonction_values,
                ]);
                $candidat->professions()->attach($profession->id, [
                    "RESPONSABILITE" => $responsabilite,
                    "LIEU" => $lieu_activite,
                    "TYPE_ACTIVITE" => $type_activite,
                    "DATE_DEBUT" => $date_debut_activite,
                    "DATE_FIN" => $date_fin_activite,
                ]);
            }

            //autre activite
            $autre_type_activite = $request->input('autre_type');
            $autres_fonctions = $request->input('autre_fonction');
            $autre_responsabilite = $request->input('autre_responsabilite');
            $autre_lieu_activite = $request->input('autre_lieu_activite');
            $autre_date_debut_activite = $request->input('autre_date_debut_activite');
            $autre_date_fin_activite = $request->input('autre_date_debut_activite');

            if (
                is_array($autres_fonctions)
            ) {
                foreach ($autres_fonctions as $key => $autre_fonction) {
                    if (isset($autre_fonction[$key]) && !empty($autre_fonction[$key])) {
                        $autre_fonction_values = strtolower($autre_fonction);
                        $autre_profession = Profession::firstOrCreate([
                            'FONCTION' => $autre_fonction_values,
                        ]);
                        $candidat->professions()->attach($autre_profession->id, [
                            "RESPONSABILITE" =>  $autre_responsabilite[$key],
                            "LIEU" => $autre_lieu_activite[$key],
                            "TYPE_ACTIVITE" => $autre_type_activite[$key],
                            "DATE_DEBUT" => $autre_date_debut_activite[$key],
                            "DATE_FIN" => $autre_date_fin_activite[$key],
                        ]);
                    }
                }
            }

            /**
             * SEJOURS
             */
            $bourse_financement = $request->input('bourse_financement');
            $annee_sejours = $request->input('annee_sejours');
            $nature_sejours = $request->input('nature_sejours');
            $organisme_accueil = $request->input('organisme_accueil');

            if (
                !empty($annee_sejours) &&
                !empty($nature_sejours) &&
                !empty($organisme_accueil)
            ) {
                Sejours::create([
                    "candidat_id" => $candidat->id,
                    "SEJOURS_ANNEE" => $annee_sejours,
                    "NATURE" => $nature_sejours,
                    "ORGANISME_ACCUEIL" => $organisme_accueil,
                    "BOURSE_FINANCEMENT" => $bourse_financement ?? null,
                ]);
            }

            //autre sejours
            $autre_bourse_financement = $request->input('autre_bourse_financement');
            $autre_annee_sejours = $request->input('autre_annee_sejours');
            $autre_nature_sejours = $request->input('autre_nature_sejours');
            $autre_organisme_accueil = $request->input('autre_organisme_accueil');

            if (
                is_array($autre_annee_sejours) && !empty($autre_annee_sejours) &&
                is_array($autre_nature_sejours) && !empty($autre_nature_sejours) &&
                is_array($autre_organisme_accueil) && !empty($autre_organisme_accueil)
            ) {
                for ($i = 0; $i < count($autre_annee_sejours); $i++) {
                    if (
                        isset($autre_annee_sejours[$i]) && !empty($autre_annee_sejours[$i]) &&
                        isset($autre_nature_sejours[$i]) && !empty($autre_nature_sejours[$i]) &&
                        isset($autre_organisme_accueil[$i]) && !empty($autre_organism_accueil[$i])
                    ) {
                        Sejours::create([
                            "candidat_id" => $candidat->id,
                            "SEJOURS_ANNEE" => $autre_annee_sejours[$i],
                            "NATURE" => $autre_nature_sejours[$i],
                            "ORGANISME_ACCUEIL" => $autre_organisme_accueil[$i],
                            "BOURSE_FINANCEMENT" => isset($autre_bourse_financement[$i]) ? $autre_bourse_financement[$i] : null,
                        ]);
                    }
                }
            }


             //envoyer d'email
            Mail::to($candidat->EMAIL)->send(new TestMail($candidat, $demande));

            DB::commit();
            return redirect()->back()->with('success', 'Votre demande a été enregistrée avec succès. Vous recevrez une confirmation par e-mail.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        } 
    }


    //formulaire pour fiche rose         
    public function bachelierStore(BachelierRequest $request)
    {

        DB::beginTransaction();

        try {

            $emailCandidat = $request->input('email');
            $dateSeuil = Carbon::now()->subYears(2)->toDateString();
            $bourse_autre = $request->input('bourse_id');
            $bourseIds = $request->input('bourse', []);

            $demandesQuery = Demande::where('created_at', '>=', $dateSeuil);

            //verifier email avec une seule bourse
            if (!empty($bourse_autre) && !empty($emailCandidat)) {
                $demandes = $demandesQuery->whereHas('bourses', function ($query) use ($bourse_autre) {
                    $query->where('id', $bourse_autre);
                })
                    ->whereHas('candidat', function ($query) use ($emailCandidat) {
                        $query->where('email', $emailCandidat);
                    })
                    ->exists();

                if ($demandes) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Vous avez déjà demandé cette bourse. Validée pendant 2 ans.');
                }
            }

            //verifier email avec plusieur bourse
            if (!empty($bourseIds) && !empty($emailCandidat)) {
                foreach ($bourseIds as $bourseId) {
                    $demandes = $demandesQuery->whereHas('bourses', function ($query) use ($bourseId) {
                        $query->where('id', $bourseId);
                    })
                        ->whereHas('candidat', function ($query) use ($emailCandidat) {
                            $query->where('email', $emailCandidat);
                        })
                        ->exists();

                    if ($demandes) {
                        DB::rollBack();
                        return redirect()->back()->with('error', 'Vous avez déjà effectué une demande de bourse. Validée pendant 2 ans.');
                    }
                }
            }


            /**
             * piece
             */
            function uploadFile($request, $fileInputName)
            {
                if ($request->hasFile($fileInputName)) {
                    $file = $request->file($fileInputName);
                    $originalName = $file->getClientOriginalName();
                    $fileName = uniqid() . '_' . $originalName;
                    return $file->storeAs('', $fileName, 'public');
                }
                return null;
            }
            // Utilisation de la fonction pour téléverser différents types de fichiers
            $photo_diplome = uploadFile($request, 'photo_diplome');
            $photo_releve = uploadFile($request, 'photo_releve');
            $photo_bulletin1 = uploadFile($request, 'photo_bulletin1');
            $photo_bulletin2 = uploadFile($request, 'photo_bulletin2');
            $photo_copie = uploadFile($request, 'photo_copie');
            $img_candidat =  uploadFile($request, 'photo_candidat');


            // autre piece
            $autreImages = $request->file('autre_img');
            $result = [];
            if (!empty($autreImages)) {
                foreach ($autreImages as $key => $image) {
                    $fileName = uniqid() . '_' . $image->getClientOriginalName();
                    $autre2 = $image->storeAs('', $fileName, 'public'); // Stocker les images dans le dossier 'public/images'
                    $result[] = $autre2;
                }
            }

            // Convertir le tableau en chaîne JSON si tu veux stocker plusieurs chemins d'images dans un seul champ
            $autreImagesJSON = json_encode($result);

            $piece = Piece::create([
                'DIPLOME' => $photo_diplome,
                'RELEVE' => $photo_releve,
                "BULLETIN1" => $photo_bulletin1,
                "BULLETIN2" => $photo_bulletin2,
                "COPIE" => $photo_copie,
                "AUTRES" => $autreImagesJSON,
            ]);

            /*
             * Numero matricule
             * */
            $latest = Demande::withTrashed()
                ->orderBy('id', 'desc')
                ->first();


            // Déterminez le préfixe en fonction du sexe
            $sexe = strtoupper($request->input('sexe'));
            $prefix = ($sexe === 'MASCULIN') ? 'M' : 'F';

            // Générer le nouvel identifiant
            if ($latest) {
                // Extraire le numéro de séquence de l'identifiant
                $lastId = intval(substr($latest->matricule, strlen($prefix))); // Ignorer le préfixe et convertir le reste en entier
                $lastId++; // Incrémenter l'ID pour obtenir le prochain

                // Déterminer le nombre de zéros à ajouter en fonction de la longueur de l'ID
                $zeroCount = 5 - strlen($lastId); // Calculer le nombre de zéros nécessaires
                $zeros = str_repeat('0', max(0, $zeroCount)); // Créer une chaîne de zéros

                $newId = $prefix . $zeros . $lastId; // Créer le nouvel identifiant complet
            } else {
                $newId = $prefix . '00001'; // Si c'est le premier enregistrement
            }

            // Vérifier si le matricule généré existe déjà
            while (Demande::where('matricule', $newId)->exists()) {
                // Incrémenter l'ID jusqu'à ce qu'il soit unique
                $lastId++;
                $zeroCount = 5 - strlen($lastId); // Calculer le nombre de zéros nécessaires
                $zeros = str_repeat('0', max(0, $zeroCount)); // Créer une chaîne de zéros
                $newId = $prefix . $zeros . $lastId;
            }



            /*
             * CANDIDAT
             * */
            //Enrregistremen du candidat
            $candidat = Candidat::create([
                "NOM" => $request->input('nom'),
                "PRENOM" => $request->input('prenom'),
                "DATE_NAISSANCE" => $request->input('DN'),
                "LIEU_NAISSANCE" => $request->input('LN'),
                "ADRESSE" => $request->input('adresse'),
                "EMAIL" => $emailCandidat,
                "TELC" => $request->input('telc'),
                "TELU" => $request->input('telu'),
                "ADRU" => $request->input('adresseu'),
                "SEXE" => $request->input('sexe'),
                "SITUATION_FAMILIALE" => $request->input('SF'),
                "NATIONALITE" => $request->input('nationalite'),
                "AGE" => $request->input('age'),
                "PHOTO" => $img_candidat,
                "province_id" => $request->input('province'),

            ]);

            // Enregistrement du bachelier
            Bachelier::create([
                "candidat_id" => $candidat->id,
                "NOMM" => $request->input('nomM'),
                "NOMP" => $request->input('nomP'),
                "NOMT" => $request->input('nomT'),
                "PROFP" => $request->input('profP'),
                "PROM" => $request->input('profM'),
                "PROFT" => $request->input('profT'),
                "NBRFS" => $request->input('nbrsf'),
            ]);

            /*
             * FORMATION
             * */
            $autres_formations = $request->input('autre_formation');
            $durees_formations = $request->input('duree_formation');
            $lieux_formations = $request->input('lieu_formation');
            $type_formation = $request->input('type_formation');

            // Autre formation
            if (
                is_array($autres_formations) &&
                is_array($durees_formations) &&
                is_array($lieux_formations)
            ) {
                foreach ($autres_formations as $key => $autreFormation) {
                    if (
                        isset($autreFormation[$key]) &&
                        isset($durees_formations[$key]) &&
                        isset($lieux_formations[$key]) &&
                        !empty($autres_formations[$key]) &&
                        !empty($durees_formations[$key]) &&
                        !empty($lieux_formations[$key])
                    ) {
                        $diplome_format = strtolower($autreFormation);
                        $diplome = Diplome::firstOrCreate([
                            'DIPLOME' => $diplome_format,
                            'TYPE' => $type_formation,
                        ]);
                        $formation = Formation::create([
                            'diplome_id' => $diplome->id,
                        ]);
                        $annee = $durees_formations[$key];
                        $lieu = $lieux_formations[$key];
                        $candidat->formations()->attach($formation->id, [
                            'ANNEE' => $annee,
                            'LIEU' => $lieu,
                        ]);
                    }
                }
            }

            // baccalaureat
            $generale = $request->input('generale');
            $technique = $request->input('technique');
            //generale
            if (!empty($generale)) {
                $bacc_generale = Formation::create([
                    'diplome_id' => $request->input('baccalaureat'),
                    'serie_id' => $generale,
                    'MENTION' => $request->input('bacc_mention'),
                    'MG' => $request->input('moyenne_generale'),
                ]);

                $candidat->formations()->attach($bacc_generale->id, [
                    'ANNEE' => $request->input('bacc_annee'),
                    'LIEU' =>  $request->input('bacc_lieu'),
                ]);
            }
            //technique
            if (!empty($technique)) {
                $bacc_technique = Formation::create([
                    'diplome_id' => $request->input('baccalaureat'),
                    'serie_id' => $technique,
                    'MENTION' => $request->input('bacc_mention'),
                    'MG' => $request->input('moyenne_generale'),
                ]);

                $candidat->formations()->attach($bacc_technique->id, [
                    'ANNEE' => $request->input('bacc_annee'),
                    'LIEU' =>  $request->input('bacc_lieu'),
                ]);
            }

            // enregistrer classe seconde premiere licence1 licence2
            $seconde = $request->input('seconde');
            $premiere = $request->input('premiere');
            $licence1 = $request->input('licence1');
            $licence2 = $request->input('licence2');
            //seconde
            if (!empty($seconde)) {
                $classe_seconde = Formation::create([
                    'diplome_id' => $seconde,
                ]);
                $candidat->formations()->attach($classe_seconde->id, [
                    'ANNEE' => $request->input('classe1_annee'),
                    'LIEU' => $request->input('classe1_lieu'),
                ]);
            }
            //premiere
            if (!empty($premiere)) {
                $classe_premiere = Formation::create([
                    'diplome_id' => $premiere,
                ]);
                $candidat->formations()->attach($classe_premiere->id, [
                    'ANNEE' => $request->input('classe2_annee'),
                    'LIEU' => $request->input('classe2_lieu'),
                ]);
            }
            //licence1
            if (!empty($licence1)) {
                $classe_licence1 = Formation::create([
                    'diplome_id' => $licence1,
                ]);
                $candidat->formations()->attach($classe_licence1->id, [
                    'ANNEE' => $request->input('classe1_annee'),
                    'LIEU' => $request->input('classe1_lieu'),
                ]);
            }
            //licence2
            if (!empty($licence2)) {
                $classe_licence2 = Formation::create([
                    'diplome_id' => $licence2,
                ]);
                $candidat->formations()->attach($classe_licence2->id, [
                    'ANNEE' => $request->input('classe2_annee'),
                    'LIEU' => $request->input('classe2_lieu'),
                ]);
            }

            /*
             * LANGUES
             * */

            // francais
            $francais = $request->input('francais');
            if (!empty($francais)) {
                $candidat->langues()->attach($francais, [
                    'COMPRENDRE' => $request->input('francais_comprendre'),
                    'ECRIRE' => $request->input('francais_ecrire'),
                    'PARLER' => $request->input('francais_parler'),
                    'LIRE' => $request->input('francais_lire'),
                ]);
            }

            // Anglais
            $anglais = $request->input('anglais');
            if (!empty($anglais)) {
                $candidat->langues()->attach($anglais, [
                    'COMPRENDRE' => $request->input('anglais_comprendre'),
                    'ECRIRE' => $request->input('anglais_ecrire'),
                    'PARLER' => $request->input('anglais_parler'),
                    'LIRE' => $request->input('anglais_lire'),
                ]);
            }

            //autre langues
            $autre_comprendre = $request->input('autre_comprendre');
            $autre_parler = $request->input('autre_parler');
            $autre_lire = $request->input('autre_lire');
            $autre_ecrire = $request->input('autre_ecrire');
            $autre_langues = $request->input('autre_langues');

            if (
                is_array($autre_langues) &&
                is_array($autre_parler) &&
                is_array($autre_ecrire) &&
                is_array($autre_lire) &&
                is_array($autre_comprendre)
            ) {
                foreach ($autre_langues as $key => $langue) {
                    if (
                        isset($autre_comprendre[$key], $autre_parler[$key], $autre_ecrire[$key], $autre_lire[$key], $autre_langues[$key]) &&
                        !empty($autre_comprendre[$key]) &&
                        !empty($autre_parler[$key]) &&
                        !empty($autre_ecrire[$key]) &&
                        !empty($autre_lire[$key]) &&
                        !empty($autre_langues[$key])
                    ) {
                        $langues_value = strtolower($langue);
                        $langues = Langue::firstOrCreate([
                            'LANGUE' => $langues_value,
                        ]);

                        $candidat->langues()->attach($langues->id, [
                            'COMPRENDRE' => $autre_comprendre[$key],
                            'ECRIRE' => $autre_ecrire[$key],
                            'PARLER' => $autre_parler[$key],
                            'LIRE' => $autre_lire[$key],
                        ]);
                    }
                }
            }




            /**
             * demande
             */
            $demande = Demande::create([
                "matricule" => $newId,
                "candidat_id" => $candidat->id,
            ]);

            /**
             * Contenir
             */
            $specialite_autre = $request->input('specialite_id');
            $specialites = $request->input('specialite', []);
            if ($bourse_autre && $specialite_autre) {
                $demande->bourses()->attach($bourse_autre, ['SPECIALITE' => $specialite_autre, 'piece_id' => $piece->id]);
            } else {
                // Parcourir les bourses et leurs spécialités associées
                foreach ($bourseIds as $index => $bourseId) {
                    // Vérifier si l'index existe dans le tableau des spécialités
                    if (array_key_exists($index, $specialites)) {
                        $specialite = trim($specialites[$index]); // Récupérer la spécialité correspondante

                        if (!empty($specialite)) {
                            // Attacher la bourse avec la spécialité à la demande
                            $demande->bourses()->attach($bourseId, ['SPECIALITE' => $specialite, 'piece_id' => $piece->id]);
                        }
                    }
                }
            }

            // envoyer d'email
            Mail::to($candidat->EMAIL)->send(new TestMail($candidat, $demande));

            DB::commit();
            // Notification Flash pour indiquer que la demande a été soumise avec succès
            // Session::flash('success', 'Votre demande a été soumise avec succès. Vous recevrez une confirmation par e-mail.');
            // return redirect()->route('client');
            return redirect()->back()->with('success', 'Votre demande a été enregistrée avec succès. Vous recevrez une confirmation par e-mail.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Une erreur de connexion Internet s\'est produite. Veuillez vérifier votre connexion réseau et réessayer.');
        }
    }



    public function bachelierErreur()
    {
        return view('pageErreur.index');
    }
}

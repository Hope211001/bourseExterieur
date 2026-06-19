<?php

namespace App\Http\Controllers;

use App\Models\Piece;
use App\Models\Demande;
use App\Models\Sejours;
use App\Models\Candidat;
use App\Models\Province;
use App\Models\Formation;
use App\Models\Profession;
use App\Exports\VerifieRose;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Response;


class PosteUniversitaireController extends Controller
{

    //UNIVERSITAIRE
    /**
     * afficher tout les demande universitaire
     */

    public function indexVerifierUniversitaire(Request $request)
    {

        //supprimer le demande plus de 2 ans
        $dateSeuil = Carbon::now()->subYears(2)->toDateString();
        Demande::whereDate('created_at', '<=', $dateSeuil)
            ->where('COMMISSION', false)
            ->delete();


        //calcul age du candidat
        $age = Candidat::all();
        foreach ($age as $candidate) {
            $candidate->AGE = Carbon::parse($candidate->DATE_NAISSANCE)->diffInYears(Carbon::now());
            $candidate->save();
        }

        //afficher demanda dans le post universitaire
        $demandes = Demande::has('candidat.universitaire')
            ->with(['candidat.formations' => function ($query) {
                $query->whereNotNull('filiere_id')->with('filiere', 'diplome');
            }]);

        //recherche
        $id = $request->id;
        $nom = $request->nom;
        $sexe = $request->sexe;
        $age = $request->age;
        $diplome = $request->diplome;
        $annee = $request->dip_annee;
        $mention = $request->mention;
        $filiere = $request->filiere;
        $province = $request->province;
        $verifier = $request->verifier;
        $dateDebut = $request->date_debut;
        $dateFin = $request->date_fin;

        if ($id) {
            $demandes->where('matricule', $id);
        }

        if ($verifier) {
            if ($verifier === 'oui') {
                $demandes->where('verification', true);
            } elseif ($verifier === 'non') {
                $demandes->where('verification', false);
            }
        }


        if ($nom) {
            $demandes->whereHas('candidat', function ($query) use ($nom) {
                $query->where('NOM', 'LIKE', "%$nom%");
            });
        }

        if ($age) {
            $demandes->whereHas('candidat', function ($query) use ($age) {
                $query->where('AGE', $age);
            });
        }

        if ($sexe) {
            $demandes->whereHas('candidat', function ($query) use ($sexe) {
                if ($sexe === 'M') {
                    $query->where('SEXE', 'MASCULIN');
                } elseif ($sexe === 'F') {
                    $query->where('SEXE', 'FEMININ');
                }
            });
        }

        if ($province) {
            $demandes->whereHas('candidat.province', function ($query) use ($province) {
                $query->where('id', $province);
            });
        }

        if ($diplome) {
            $demandes->whereHas('candidat.formations.diplome', function ($query) use ($diplome) {
                if ($diplome === 'L') {
                    $query->where('DIPLOME', 'LICENCE');
                } elseif ($diplome === 'M') {
                    $query->where('DIPLOME', 'MASTER');
                } elseif ($diplome === 'D') {
                    $query->where('DIPLOME', 'DOCTORAT');
                }elseif ($diplome === 'M2') {
                    $query->where('DIPLOME', 'like', '%MASTER II%');
                }
            });
        }

        if ($annee) {
            $demandes->whereHas('candidat.formations', function ($query) use ($annee) {
                $query->where('ANNEE', $annee)->whereNotNull('filiere_id');
            });
        }

        if ($filiere) {
            $demandes->whereHas('candidat.formations.filiere', function ($query) use ($filiere) {
                $query->where('FILIERE', 'LIKE', "%$filiere%");
            });
        }

        if ($mention) {
            $demandes->whereHas('candidat.formations', function ($query) use ($mention) {
                if ($mention === 'B') {
                    $query->where('MENTION', 'BIEN')
                        ->whereNotNull('filiere_id');
                } elseif ($mention === 'TB') {
                    $query->where('MENTION', 'TRES BIEN')
                        ->whereNotNull('filiere_id');
                } elseif ($mention === 'AB') {
                    $query->where('MENTION', 'ASSEZ BIEN')
                        ->whereNotNull('filiere_id');
                } elseif ($mention === 'P') {
                    $query->where('MENTION', 'PASSABLE')
                        ->whereNotNull('filiere_id');
                }
            });
        }

        if ($dateDebut && $dateFin) {
            $demandes->whereDate('created_at', '>=', $dateDebut)
                ->whereDate('created_at', '<=', $dateFin);
        } elseif ($dateDebut) {
            $demandes->whereDate('created_at', '=', $dateDebut);
        } elseif ($dateFin) {
            $demandes->whereDate('created_at', '=', $dateFin);
        }

        $provinces = Province::all();

        //croisante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes->orderBy($sort, $direction);

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $demandes = $demandes->get();
            return $this->verifieRose($demandes);
        }

        //pagination
        $demandes = $demandes->paginate(10);

        return view('verificationDossier.universitaire.index', compact('demandes', 'provinces', 'direction', 'sort'));
    }


    /**
     * export exel
     */
    private function verifieRose($demandes)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new VerifieRose($demandes);

        // Définir le nom du fichier Excel
        $fileName = 'fiche-rose-verification.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }

    /**
     * RECHERCHE MATRICULE SEUL
     */

    public function searchVerifieRose(Request $request)
    {
        $dateSeuil = Carbon::now()->subYears(2)->toDateString();
        Demande::whereDate('created_at', '<=', $dateSeuil)->delete();
        // Requête
        $demandes = Demande::has('candidat.universitaire')
            ->with(['candidat.formations' => function ($query) {
                $query->whereNotNull('filiere_id')->with('filiere', 'diplome');
            }]);

        $search = $request->search;

        if ($search) {
            $demandes->where('matricule', $search);
        }

        //croisante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes->orderBy($sort, $direction);
        
        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $demandes = $demandes->get();
            return $this->verifieRose($demandes);
        }

        //pagination
        $demandes = $demandes->paginate(10);
        $provinces = Province::all();

        return view('verificationDossier.universitaire.index', compact('demandes', 'provinces', 'direction', 'sort'));
    }

    /**
     * archive universitaire
     */

    public function indexArchiveUniversitaire(Request $request)
    {
        //supprimer le demande plus de 2 ans
        $dateSeuil = Carbon::now()->subYears(2)->toDateString();
        Demande::whereDate('created_at', '<=', $dateSeuil)
            ->where('COMMISSION', false)
            ->delete();

        //calcul age du candidat
        $age = Candidat::all();
        foreach ($age as $candidate) {
            $candidate->AGE = Carbon::parse($candidate->DATE_NAISSANCE)->diffInYears(Carbon::now());
            $candidate->save();
        }

        //affiche tout
        $demandes = Demande::onlyTrashed()
            ->has('candidat.universitaire')
            ->with([
                'candidat.formations' => function ($query) {
                    $query->whereNotNull('filiere_id')->with('filiere', 'diplome');
                }
            ]);
        $search = $request->search;
        if ($search) {
            $demandes->where('matricule', $search);
        }
        //croissante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes = $demandes->orderBy($sort, $direction);

        //pagination
        $demandes = $demandes->paginate(10);

        return view('archive.universitaire', compact('demandes','direction','sort'));
    }


    /**
     * Valider le dossier de universitaire
     */

    public function showVerifierUniversitaire(Request $request, $id)
    {
        try {
            //Decrypter l'ID
            $decryptedId = Crypt::decrypt($id);
            //recherche l'ID
            $demande = Demande::findOrFail($decryptedId);
            return view('verificationDossier.universitaire.modify', compact('demande'));
        } catch (\Throwable $th) {
            echo $th->getMessage();
        }
    }

    /**
     * afficheer tout les demande avec le bouton modification 
     */

    public function DemandeUniversitaire($id)
    {
        $decryptedId = Crypt::decrypt($id);

        $demande = Demande::where('id', $decryptedId)
            ->first();
        return view('show.universitaire', compact('demande'));
    }


    /**
     * Valider le dossier de universitaire
     */
    public function updateVerifierUniversitaire(Request $request, $id)
    {
        try {
            //recuper le value de boolean
            $verification = $request->has('verification') ? 1 : 0;
            //Decryter l'ID
            $decryptedId = Crypt::decrypt($id);
            $demande = Demande::findOrFail($decryptedId);
            $demande->update([
                'VERIFICATION' => $verification
            ]);
            return redirect()->route('verifier.universitaire.index');
        } catch (\Throwable $th) {
            echo $th->getMessage();
        }
    }
}

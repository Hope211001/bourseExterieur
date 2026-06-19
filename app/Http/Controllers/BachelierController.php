<?php

namespace App\Http\Controllers;

use App\Models\Serie;
use App\Models\Demande;
use App\Models\Candidat;
use App\Models\Province;
use Illuminate\Http\Request;
use App\Exports\VerifieJaune;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Crypt;



class BachelierController extends Controller
{


    //BACHELEIR
    /**
     * afficher tout les demande bacheleir
     */
    public function indexVerifierBachelier(Request $request)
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

        // Requête affiche liste
        $demandes = Demande::has('candidat.bachelier')
            ->with([
                'candidat.formations' => function ($query) {
                    $query->whereNotNull('serie_id')->with('serie');
                }
            ]);

        $id = $request->id;
        $nom = $request->nom;
        $sexe = $request->sexe;
        $age = $request->age;
        $serie = $request->serie;
        $annee = $request->bacc_annee;
        $mention = $request->mention;
        $MG = $request->MG;
        $province = $request->province;
        $verifier = $request->verifier;
        $dateDebut = $request->date_debut;
        $dateFin = $request->date_fin;

        if ($id) {
            $demandes->where('matricule', $id);
        }

        if ($verifier) {
            if ($verifier === 'oui') {
                $demandes->where('VERIFICATION', true);
            } elseif ($verifier === 'non') {
                $demandes->where('VERIFICATION', false);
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

        if ($serie) {
            $demandes->whereHas('candidat.formations.serie', function ($query) use ($serie) {
                $query->where('SERIE', 'LIKE', "%$serie%");
            });
        }

        if ($annee) {
            $demandes->whereHas('candidat.formations', function ($query) use ($annee) {
                $query->where('ANNEE', $annee)->whereNotNull('serie_id');
            });
        }

        if ($MG) {
            $demandes->whereHas('candidat.formations', function ($query) use ($MG) {
                $query->where('MG', 'LIKE', "%$MG%")->whereNotNull('serie_id');
            });
        }

        if ($mention) {
            $demandes->whereHas('candidat.formations', function ($query) use ($mention) {
                if ($mention === 'B') {
                    $query->where('MENTION', 'BIEN')
                        ->whereNotNull('serie_id');
                } elseif ($mention === 'TB') {
                    $query->where('MENTION', 'TRES BIEN')
                        ->whereNotNull('serie_id');
                } elseif ($mention === 'AB') {
                    $query->where('MENTION', 'ASSEZ BIEN')
                        ->whereNotNull('serie_id');
                } elseif ($mention === 'P') {
                    $query->where('MENTION', 'PASSABLE')
                        ->whereNotNull('serie_id');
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
        $series = Serie::all();

        //croissante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes = $demandes->orderBy($sort, $direction);

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $demandes = $demandes->get();
            return $this->verifieJaune($demandes);
        }

        // Pagination des résultats
        $demandes = $demandes->paginate(10);


        return view('verificationDossier.bachelier.index', compact('demandes', 'series', 'provinces', 'direction', 'sort'));
    }


    /**
     * export en excel
     */
    private function verifieJaune($demandes)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new VerifieJaune($demandes);

        // Définir le nom du fichier Excel
        $fileName = 'fiche-jaune-verification.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }



    /**
     * RECHERCHE MATRICULE
     */
    public function searchVerifieJaune(Request $request)
    {
        // Requête pour bachelier
        $demandes = Demande::has('candidat.bachelier')
            ->with([
                'candidat.formations' => function ($query) {
                    $query->whereNotNull('serie_id')->with('serie');
                }
            ]);
        $search = $request->search;

        if ($search) {
            $demandes->where('matricule', $search);
        }

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $demandes = $demandes->get();
            return $this->verifieJaune($demandes);
        }

        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes->orderBy($sort, $direction);

        $demandes = $demandes->paginate(10);

        $provinces = Province::all();
        $series = Serie::all();
        return view('verificationDossier.bachelier.index', compact('demandes', 'series', 'provinces', 'direction', 'sort'));
    }
    /**
     * bachelier archiver
     */

    public function indexArchiveBachelier(Request $request)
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
            ->has('candidat.bachelier')
            ->with([
                'candidat.formations' => function ($query) {
                    $query->whereNotNull('serie_id')->with('serie');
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

        return view('archive.bachelier', compact('demandes','direction','sort'));
    }



    /**
     * show fenetre verification seulement
     */

    public function showVerifierBachelier(Request $request, $id)
    {
        try {
            //Decrypter l'ID
            $decryptedId = Crypt::decrypt($id);
            //recherche l'ID
            $demande = Demande::findOrFail($decryptedId);
            return view('verificationDossier.bachelier.modify', compact('demande'));
        } catch (\Throwable $th) {
            echo $th->getMessage();
        }
    }

    /**
     * effectuer la verification
     */

    public function updateVerifierBachelier(Request $request, $id)
    {

        try {
            $verification = $request->has('verification') ? 1 : 0;
            //Decrypter l'ID
            $decryptedId = Crypt::decrypt($id);
            $demande = Demande::findOrFail($decryptedId);
            $demande->update([
                'VERIFICATION' => $verification,

            ]);
            return redirect()->route('verifier.bachelier.index');
        } catch (\Throwable $th) {
            echo $th->getMessage();
        }
    }


    /**
     * show demande tout les information avec le mofication
     */
    public function DemandeBachelier($id)
    {
        $decryptedId = Crypt::decrypt($id);

        $demande = Demande::where('id', $decryptedId)
            ->first();
        return view('show.bachelier', compact('demande'));
    }
}

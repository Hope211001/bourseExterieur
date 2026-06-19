<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Pays;
use App\Models\Serie;
use App\Models\Bourse;
use App\Models\Demande;
use App\Models\Candidat;
use App\Models\Province;
use Illuminate\Http\Request;
use App\Exports\ConfirmeRose;
use App\Exports\ConfirmeJaune;
use App\Mail\ConfirmationMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Crypt;

class ConfirmationController extends Controller
{
    /**
     * Liste bachelier pret à confirmer
     */
    public function bachelier(Request $request)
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

        //calcul age du candidat
        $age = Candidat::all();
        foreach ($age as $candidate) {
            $candidate->AGE = Carbon::parse($candidate->DATE_NAISSANCE)->diffInYears(Carbon::now());
            $candidate->save();
        }

        //affiche le liste
        $demandes = Demande::has('candidat.bachelier')
            ->where('VALIDATION', true)
            ->with(['candidat.province', 'candidat.bachelier', 'bourses' => function ($query) {
                $query->wherePivot('CONFIRMER', true);
            }])
            ->with(['candidat.formations' => function ($query) {
                $query->whereNotNull('serie_id')->with('serie');
            }]);

        // Recherche 
        $id = $request->id;
        $nom = $request->nom;
        $sexe = $request->sexe;
        $age = $request->age;
        $serie = $request->serie;
        $annee = $request->bacc_annee;
        $mention = $request->mention;
        $MG = $request->MG;
        $province = $request->province;
        $bourse = $request->bourse;
        $specialite = $request->specialite;
        $commission = $request->commission;
        $dateDebut = $request->date_debut;
        $dateFin = $request->date_fin;

        if ($bourse) {
            $demandes->whereHas('bourses', function ($query) use ($bourse) {
                $query->where('bourse_id', $bourse)
                    ->where('CONFIRMER', true);
            });
        }

        if ($specialite) {
            $demandes->whereHas('bourses', function ($query) use ($specialite) {
                $query->where('SPECIALITE', 'LIKE', "%$specialite%")
                    ->where('CONFIRMER', true);
            });
        }

        if ($id) {
            $demandes->where('matricule', $id);
        }

        if ($commission) {
            if ($commission === 'oui') {
                $demandes->where('COMMISSION', true);
            } elseif ($commission === 'non') {
                $demandes->where('COMMISSION', false);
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
                $query->where('SERIE','LIKE', "%$serie%");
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

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $demandes = $demandes->get();
            return $this->confirmeJaune($demandes);
        }

        //croissante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes = $demandes->orderBy($sort, $direction);

        // Pagination des résultats
        $demandes = $demandes->paginate(10);

        //combo
        $provinces = Province::all();
        $pays = Pays::all();
        $bourses = Bourse::where('FICHE', false)->get();

        return view('confirmation.bachelier.index', compact('demandes', 'provinces','pays', 'bourses','direction','sort'));
    }

    /**
     * export en excel
     */
    private function confirmeJaune($demandes)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new ConfirmeJaune($demandes);

        // Définir le nom du fichier Excel
        $fileName = 'fiche-jaune-confirmation.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }

    /**
     * RECHERCHE MATRICULE
     */
    public function searchConfirmeJaune(Request $request)
    {
        // Requête
        $demandes = Demande::has('candidat.bachelier')
            ->where('VALIDATION', true)
            ->with(['candidat.province', 'candidat.bachelier', 'bourses' => function ($query) {
                $query->wherePivot('CONFIRMER', true);
            }])
            ->with(['candidat.formations' => function ($query) {
                $query->whereNotNull('serie_id')->with('serie');
            }]);


        $search = $request->search;

        if ($search) {
            $demandes->where('matricule', $search);
        }

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $demandes = $demandes->get();
            return $this->confirmeJaune($demandes);
        }

        //croissante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes = $demandes->orderBy($sort, $direction);

        //pagination
        $demandes = $demandes->paginate(10);

        $provinces = Province::all();
        $pays = Pays::all();
        $bourses = Bourse::where('FICHE', false)->get();

        return view('confirmation.bachelier.index', compact('demandes', 'bourses', 'provinces', 'pays','direction','sort'));
    }


    /**
     * liste poste universitaire pret à confirmer
     */
    public function universitaire(Request $request)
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

        //requete affiche la liste
        $demandes = Demande::has('candidat.universitaire')
            ->with(['candidat.province', 'candidat.universitaire', 'bourses' => function ($query) {
                $query->wherePivot('CONFIRMER', true);
            }])
            ->where('VALIDATION', true)
            ->with(['candidat.formations' => function ($query) {
                $query->whereNotNull('filiere_id')->with('filiere', 'diplome');
            }]);


        //recheche
        $id = $request->id;
        $nom = $request->nom;
        $sexe = $request->sexe;
        $age = $request->age;
        $annee = $request->dip_annee;
        $mention = $request->mention;
        $filiere = $request->filiere;
        $diplome = $request->diplome;
        $province = $request->province;
        $bourse = $request->bourse;
        $specialite = $request->specialite;
        $commission = $request->commission;
        $dateDebut = $request->date_debut;
        $dateFin = $request->date_fin;

        if ($bourse) {
            $demandes->whereHas('bourses', function ($query) use ($bourse) {
                $query->where('bourse_id', $bourse)
                    ->where('CONFIRMER', true);
            });
        }

        if ($specialite) {
            $demandes->whereHas('bourses', function ($query) use ($specialite) {
                $query->where('SPECIALITE', 'LIKE', "%$specialite%")
                    ->where('CONFIRMER', true);
            });
        }

        if ($id) {
            $demandes->where('matricule', $id);
        }

        if ($commission) {
            if ($commission === 'oui') {
                $demandes->where('COMMISSION', true);
            } elseif ($commission === 'non') {
                $demandes->where('COMMISSION', false);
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

        if ($filiere) {
            $demandes->whereHas('candidat.formations.filiere', function ($query) use ($filiere) {
                $query->where('FILIERE', 'LIKE', "%$filiere%");
            });
        }

        if ($annee) {
            $demandes->whereHas('candidat.formations', function ($query) use ($annee) {
                $query->where('ANNEE', $annee)->whereNotNull('filiere_id');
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
        $series = Serie::all();

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $demandes = $demandes->get();
            return $this->confirmeRose($demandes);
        }

        //croissante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes = $demandes->orderBy($sort, $direction);

        // Pagination des résultats
        $demandes = $demandes->paginate(10);

        //combo
        $provinces = Province::all();
        $bourses = Bourse::where('FICHE', true)->get();

        return view('confirmation.universitaire.index', compact('demandes', 'bourses', 'provinces','direction','sort'));
    }


    /**
     * export en excel
     */
    private function confirmeRose($demandes)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new ConfirmeRose($demandes);

        // Définir le nom du fichier Excel
        $fileName = 'fiche-rose-confirmation.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }


    /**
     * RECHERCHE MATRICULE
     */
    public function searchConfirmeRose(Request $request)
    {
        // Requête
        $demandes = Demande::has('candidat.universitaire')
            ->with(['candidat.province', 'candidat.universitaire', 'bourses' => function ($query) {
                $query->wherePivot('CONFIRMER', true);
            }])
            ->where('VALIDATION', true)
            ->with(['candidat.formations' => function ($query) {
                $query->whereNotNull('filiere_id')->with('filiere', 'diplome');
            }]);


        $search = $request->search;

        if ($search) {
            $demandes->where('matricule', $search);
        }

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $demandes = $demandes->get();
            return $this->confirmeRose($demandes);
        }

        //croissante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes = $demandes->orderBy($sort, $direction);

        // Pagination des résultats
        $demandes = $demandes->paginate(10);

        //combo
        $provinces = Province::all();
        $bourses = Bourse::where('FICHE', true)->get();

        return view('confirmation.universitaire.index', compact('demandes', 'bourses', 'provinces','direction','sort'));
    }


    /**
     * Confirmer un enregistrement bachelier
     */
    public function showConfirmerBachelier(Request $request, $id)
    {
        try {
            //Decrypter l'ID
            $decryptedId  = Crypt::decrypt($id);
            //recherche l'ID
            $demande = Demande::findOrFail($decryptedId);
            return view('confirmation.bachelier.modify', compact('demande'));
        } catch (\Throwable $e) {
            echo $e->getMessage();
        }
    }


    /**
     * Confirmer un enregistrement bachelier
     */
    public function showConfirmerUniversitaire(Request $request, $id)
    {
        try {
            //Decrypter l'ID
            $decryptedId  = Crypt::decrypt($id);
            //recherche l'ID
            $demande = Demande::findOrFail($decryptedId);
            return view('confirmation.universitaire.modify', compact('demande'));
        } catch (\Throwable $e) {
            echo $e->getMessage();
        }
    }










    /**
     * Confirmer un enregistrement bachelier
     */
    public function updateConfirmerBachelier(Request $request, $id)
    {

        DB::beginTransaction();
        try {

            $commisson = $request->has('commisson') ? 1 : 0;
            $email = $request->get('email');
            // Déchiffrer l'ID
            $decryptedId = Crypt::decrypt($id);
            $demande = Demande::findOrFail($decryptedId);
            $demande->update([
                'COMMISSION' => $commisson,
            ]);
            Mail::to($email)->send(new ConfirmationMail($demande));
            DB::commit();
            return redirect()->route('confirmer.bachelier.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            echo $th->getMessage();
        }
    }


    /**
     * Confirmer demande universitaire
     */
    public function updateConfirmerUniversitaire(Request $request, $id)
    {

        DB::beginTransaction();
        try {

            $commisson = $request->has('commisson') ? 1 : 0;
            $email =  $request->get('email');
            $nom =  $request->get('nom');
            $prenom =  $request->get('prenom');
            //Decripter l'ID
            $decryptedId = Crypt::decrypt($id);
            $demande = Demande::findOrFail($decryptedId);
            $demande->update([
                'COMMISSION' => $commisson,
            ]);
            
            Mail::to($email)->send(new ConfirmationMail($demande, $nom, $prenom));
            DB::commit();
            return redirect()->route('confirmer.universitaire.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            echo $th->getMessage();
        }
    }
}

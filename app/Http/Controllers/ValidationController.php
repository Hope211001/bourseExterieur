<?php

namespace App\Http\Controllers;

use App\Models\Pays;
use App\Models\Serie;
use App\Models\Bourse;
use App\Models\Demande;
use App\Models\Candidat;
use App\Models\Contenir;
use App\Models\Province;
use App\Exports\ValideRose;
use App\Exports\ValideJaune;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;

class ValidationController extends Controller

{
    //bacheleir
    /**
     * liste de candidat pret a valider
     */
    public function indexBachelier(Request $request)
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

        //afficher le liste 
        $contenirs = Contenir::has('demande.candidat.bachelier')
            ->with([
                'demande' => function ($query) {
                    $query->with(['candidat.formations' => function ($query) {
                        $query->whereNotNull('serie_id')
                            ->with('serie');
                    }]);
                },
            ])
            ->whereHas('demande', function ($query) {
                $query->where('VERIFICATION', true);
            });

        //recherche
        $nom = $request->nom;
        $sexe = $request->sexe;
        $age = $request->age;
        $serie = $request->serie;
        $annee = $request->bacc_annee;
        $mention = $request->mention;
        $MG = $request->MG;
        $province = $request->province;
        $valider = $request->valider;
        $pays_id = $request->pays_id;
        $specialite = $request->specialite;
        $dateDebut = $request->date_debut;
        $dateFin = $request->date_fin;

        if ($specialite) {
            $contenirs->where('SPECIALITE', 'LIKE', "%$specialite%");
        }

        if ($valider) {
            if ($valider === 'oui') {
                $contenirs->where('CONFIRMER', true);
            } elseif ($valider === 'non') {
                $contenirs->where('CONFIRMER', false);
            }
        }

        if ($pays_id) {
            $contenirs->whereHas('bourse.pays', function ($query) use ($pays_id) {
                $query->where('id', $pays_id);
            });
        }


        if ($nom) {
            $contenirs->whereHas('demande.candidat', function ($query) use ($nom) {
                $query->where('NOM', 'LIKE', "%$nom%");
            });
        }

        if ($age) {
            $contenirs->whereHas('demande.candidat', function ($query) use ($age) {
                $query->where('AGE', $age);
            });
        }

        if ($sexe) {
            $contenirs->whereHas('demande.candidat', function ($query) use ($sexe) {
                if ($sexe === 'M') {
                    $query->where('SEXE', 'MASCULIN');
                } elseif ($sexe === 'F') {
                    $query->where('SEXE', 'FEMININ');
                }
            });
        }

        if ($province) {
            $contenirs->whereHas('demande.candidat.province', function ($query) use ($province) {
                $query->where('id', $province);
            });
        }

        if ($serie) {
            $contenirs->whereHas('demande.candidat.formations.serie', function ($query) use ($serie) {
                $query->where('SERIE','LIKE', "%$serie%");
            });
        }

        if ($annee) {
            $contenirs->whereHas('demande.candidat.formations', function ($query) use ($annee) {
                $query->where('ANNEE', $annee)->whereNotNull('serie_id');
            });
        }

        if ($MG) {
            $contenirs->whereHas('demande.candidat.formations', function ($query) use ($MG) {
                $query->where('MG', 'LIKE', "%$MG%")->whereNotNull('serie_id');
            });
        }

        if ($mention) {
            $contenirs->whereHas('demande.candidat.formations', function ($query) use ($mention) {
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
            $contenirs->whereHas('demande', function ($query) use ($dateDebut, $dateFin) {
                $query->whereDate('created_at', '>=', $dateDebut)
                    ->whereDate('created_at', '<=', $dateFin);
            });
        } elseif ($dateDebut) {
            $contenirs->whereHas('demande', function ($query) use ($dateDebut) {
                $query->whereDate('created_at', '=', $dateDebut);
            });
        } elseif ($dateFin) {
            $contenirs->whereHas('demande', function ($query) use ($dateFin) {
                $query->whereDate('created_at', '=', $dateFin);
            });
        }

        $provinces = Province::all();
        $pays = Pays::all();

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $contenirs = $contenirs->get();
            return $this->valideJaune($contenirs);
        }


        // Tri croissant/décroissant
        $sort = $request->sort ?? 'demande_id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $contenirs = $contenirs->orderBy($sort, $direction);

        // Pagination des résultats
        $contenirs = $contenirs->paginate(10);

        return view('validation.bachelier.index', compact('contenirs', 'pays', 'provinces', 'direction', 'sort'));
    }

    /**
     * RECHERCHE MATRICULE
     */
    public function searchValideJaune(Request $request)
    {
        $contenirs = Contenir::has('demande.candidat.bachelier')
            ->with([
                'demande' => function ($query) {
                    $query->with(['candidat.formations' => function ($query) {
                        $query->whereNotNull('serie_id')
                            ->with('serie');
                    }]);
                },
            ])
            ->whereHas('demande', function ($query) {
                $query->where('VERIFICATION', true);
            });

        $search = $request->search;

        if ($search) {
            $contenirs->whereHas('demande', function ($query) use ($search) {
                $query->where('matricule', 'like', "%{$search}%");
            });
        }

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $contenirs = $contenirs->get();
            return $this->valideJaune($contenirs);
        }

        // Tri croissant/décroissant
        $sort = $request->sort ?? 'demande_id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $contenirs = $contenirs->orderBy($sort, $direction);

        // Pagination des résultats
        $contenirs = $contenirs->paginate(10);

        $provinces = Province::all();
        $pays = Pays::all();

        return view('validation.bachelier.index',  compact('contenirs', 'pays', 'provinces', 'direction', 'sort'));
    }

    /**
     * export en excel
     */
    private function valideJaune($demandes)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new ValideJaune($demandes);

        // Définir le nom du fichier Excel
        $fileName = 'fiche-jaune-validation.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }


    /**
     * show mini-fenetre modify la validation simple sans le pays
     */

    public function showValiderBachelier(Request $request, $id, $id2)
    {
        try {
            // Decrypter les IDs
            $decryptedId = Crypt::decrypt($id);
            $decryptedId2 = Crypt::decrypt($id2);

            // Recherche de l'enregistrement dans la table pivot
            $demande = Contenir::where('demande_id', '=', $decryptedId)
                ->where('bourse_id', '=', $decryptedId2)
                ->first();

            // Vérifiez si un enregistrement a été trouvé
            if ($demande) {
                // Retourne la vue avec les données de la demande et du pays
                return view('validation.bachelier.modify', compact('demande'));
            } else {
                // Si aucun enregistrement n'a été trouvé, retourne un message d'erreur
                return "Aucun enregistrement trouvé pour les IDs fournis.";
            }
        } catch (\Throwable $th) {
            // Gérer les exceptions
            return $th->getMessage();
        }
    }


    /**
     * effectuer la validation simple sans pays
     */
    public function updateValiderBachelier(Request $request, $id, $id2)
    {
        DB::beginTransaction();
        try {
            $validation = $request->has('validation') ? 1 : 0;

            // Decrypter l'ID
            $decryptedId = Crypt::decrypt($id);
            $decryptedId2 = Crypt::decrypt($id2);

            $demande = Demande::findOrFail($decryptedId);
            $bourse = Bourse::findOrFail($decryptedId2); // Utilisation de findOrFail pour gérer le cas où l'ID du pays est introuvable

            $demandeearch = Demande::where('id', $decryptedId)
                ->where('VALIDATION', true)
                ->first();

            if ($demandeearch) {
                DB::rollBack();
                Session::flash('error', 'Ce candidat a une demande validée dans une autre bourse.');
                return back();
            }

            //mettre a jour dans contenir
            $demande->bourses()->updateExistingPivot($bourse->id, ['CONFIRMER' => $validation]);

            //mettre a jours dans la demande
            $demande2 = Demande::findOrFail($decryptedId);
            $demande2->update([
                'VALIDATION' => $validation,
            ]);

            DB::commit();
            return redirect()->route('valider.bachelier.index');
        } catch (\Exception $e) {
            // DB::rollback();
            // return back()->withErrors([$e->getMessage()]);
            echo $e->getMessage();
        }
    }











    //poste universitaire
    /**
     * liste de universitaire pret a valider
     */
    public function indexUniversitaire(Request $request)
    {

        //supprimer le demande plus de 2 ans
        $dateSeuil = Carbon::now()->subYears(2)->toDateString();
        Demande::whereDate('created_at', '<=', $dateSeuil)->where('COMMISSION', false)->delete();


        //calcul age du candidat
        $age = Candidat::all();
        foreach ($age as $candidate) {
            $candidate->AGE = Carbon::parse($candidate->DATE_NAISSANCE)->diffInYears(Carbon::now());
            $candidate->save();
        }

        //affiche la liste de validation
        $contenirs = Contenir::has('demande.candidat.universitaire')
            ->with([
                'demande' => function ($query) {
                    $query->with(['candidat.formations' => function ($query) {
                        $query->whereNotNull('filiere_id')
                            ->with('filiere', 'diplome');
                    }]);
                },
            ])
            ->whereHas('demande', function ($query) {
                $query->where('VERIFICATION', true);
            });

        // Recherche 
        $nom = $request->nom;
        $sexe = $request->sexe;
        $age = $request->age;
        $diplome = $request->diplome;
        $annee = $request->dip_annee;
        $mention = $request->mention;
        $filiere = $request->filiere;
        $province = $request->province;
        $valider = $request->valider;
        $pays_id = $request->pays_id;
        $specialite = $request->specialite;
        $dateDebut = $request->date_debut;
        $dateFin = $request->date_fin;

        if ($specialite) {
            $contenirs->where('SPECIALITE', 'LIKE', "%$specialite%");
        }

        if ($valider) {
            if ($valider === 'oui') {
                $contenirs->where('CONFIRMER', true);
            } elseif ($valider === 'non') {
                $contenirs->where('CONFIRMER', false);
            }
        }

        if ($pays_id) {
            $contenirs->whereHas('bourse.pays', function ($query) use ($pays_id) {
                $query->where('id', $pays_id);
            });
        }


        if ($nom) {
            $contenirs->whereHas('demande.candidat', function ($query) use ($nom) {
                $query->where('NOM', 'LIKE', "%$nom%");
            });
        }

        if ($age) {
            $contenirs->whereHas('demande.candidat', function ($query) use ($age) {
                $query->where('AGE', $age);
            });
        }

        if ($sexe) {
            $contenirs->whereHas('demande.candidat', function ($query) use ($sexe) {
                if ($sexe === 'M') {
                    $query->where('SEXE', 'MASCULIN');
                } elseif ($sexe === 'F') {
                    $query->where('SEXE', 'FEMININ');
                }
            });
        }

        if ($province) {
            $contenirs->whereHas('demande.candidat.province', function ($query) use ($province) {
                $query->where('id', $province);
            });
        }

        if ($diplome) {
            $contenirs->whereHas('demande.candidat.formations.diplome', function ($query) use ($diplome) {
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
            $contenirs->whereHas('demande.candidat.formations', function ($query) use ($annee) {
                $query->where('ANNEE', $annee)->whereNotNull('filiere_id');
            });
        }

        if ($filiere) {
            $contenirs->whereHas('demande.candidat.formations.filiere', function ($query) use ($filiere) {
                $query->where('FILIERE', 'LIKE', "%$filiere%");
            });
        }

        if ($mention) {
            $contenirs->whereHas('demande.candidat.formations', function ($query) use ($mention) {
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
            $contenirs->whereHas('demande', function ($query) use ($dateDebut, $dateFin) {
                $query->whereDate('created_at', '>=', $dateDebut)
                    ->whereDate('created_at', '<=', $dateFin);
            });
        } elseif ($dateDebut) {
            $contenirs->whereHas('demande', function ($query) use ($dateDebut) {
                $query->whereDate('created_at', '=', $dateDebut);
            });
        } elseif ($dateFin) {
            $contenirs->whereHas('demande', function ($query) use ($dateFin) {
                $query->whereDate('created_at', '=', $dateFin);
            });
        }

        $provinces = Province::all();
        $pays = Pays::all();

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $contenirs = $contenirs->get();
            return $this->valideRose($contenirs);
        }

        /// Tri croissant/décroissant
        $sort = $request->sort ?? 'demande_id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $contenirs = $contenirs->orderBy($sort, $direction);

        // Pagination des résultats
        $contenirs = $contenirs->paginate(10);

        return view('validation.universitaire.index', compact('contenirs', 'pays', 'provinces', 'direction', 'sort'));
    }

    /**
     * RECHERCHE MATRICULE
     */
    public function searchValideRose(Request $request)
    {
        $contenirs = Contenir::has('demande.candidat.universitaire')
            ->with([
                'demande' => function ($query) {
                    $query->with(['candidat.formations' => function ($query) {
                        $query->whereNotNull('filiere_id')
                            ->with('filiere', 'diplome');
                    }]);
                },
            ])
            ->whereHas('demande', function ($query) {
                $query->where('VERIFICATION', true);
            });

        $search = $request->search;

        if ($search) {
            $contenirs->whereHas('demande', function ($query) use ($search) {
                $query->where('matricule', $search);
            });
        }
        //combo
        $provinces = Province::all();
        $pays = Pays::all();

        // Tri croissant/décroissant
        $sort = $request->sort ?? 'demande_id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $contenirs = $contenirs->orderBy($sort, $direction);
        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $contenirs = $contenirs->get();
            return $this->valideRose($contenirs);
        }

        // Pagination des résultats
        $contenirs = $contenirs->paginate(10);
        return view('validation.universitaire.index',  compact('contenirs', 'pays', 'provinces', 'direction', 'sort'));
    }

    /**
     * export en excel
     */
    private function valideRose($demandes)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new ValideRose($demandes);

        // Définir le nom du fichier Excel
        $fileName = 'fiche-rose-validation.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }

    /**
     * effectuer la validation simple sans pays
     */
    public function updateValiderUniversitaire(Request $request, $id, $id2)
    {
        DB::beginTransaction();
        try {
            $validation = $request->has('validation') ? 1 : 0;

            // Decrypter l'ID
            $decryptedId = Crypt::decrypt($id);
            $decryptedId2 = Crypt::decrypt($id2);

            //recherche id
            $bourse = Bourse::findOrFail($decryptedId2);
            $demande = Demande::findOrFail($decryptedId);

            //n'accepte pas si une demandes est deja confirmer
            $demandeearch = Demande::where('id', $decryptedId)
                ->where('VALIDATION', true)
                ->first();

            if ($demandeearch) {
                DB::rollBack();
                Session::flash('error', 'Ce candidat a une demande validée dans une autre bourse.');
                return back();
            }

            //mettre a jour le contenir
            $demande->bourses()->updateExistingPivot($bourse->id, ['CONFIRMER' => $validation]);

            //demande
            $demande2 = Demande::findOrFail($decryptedId);
            $demande2->update([
                'VALIDATION' => $validation,
            ]);

            //effectuer la modification
            DB::commit();
            return redirect()->route('valider.universitaire.index');
        } catch (\Throwable $th) {
            echo $th->getMessage();
        }
    }

    /**
     * show la mini-fenetre modify de validation sans pays
     */
    public function showValiderUniversitaire(Request $request, $id, $id2)
    {
        try {
            // Decrypter l'ID
            // Recherche l'ID
            $decryptedId = Crypt::decrypt($id);
            $decryptedId2 = Crypt::decrypt($id2);
            // Recherche de l'enregistrement dans la table pivot
            $demande = Contenir::where('demande_id', '=', $decryptedId)
                ->where('bourse_id', '=', $decryptedId2)
                ->first();

            return view('validation.universitaire.modify', compact('demande'));
        } catch (\Throwable $th) {
            echo $th->getMessage();
        }
    }
}

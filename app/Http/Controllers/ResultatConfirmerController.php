<?php

namespace App\Http\Controllers;

use App\Models\Pays;
use App\Models\Bourse;
use App\Models\Demande;
use App\Models\Candidat;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Exports\ResutltatExport;
use App\Exports\ResultatExportRose;
use Maatwebsite\Excel\Facades\Excel;

class ResultatConfirmerController extends Controller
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

        //combo
        $bourses = Bourse::where('FICHE', false)->get();

        //affiche liste
        $demandes = Demande::has('candidat.bachelier')
            ->with(['candidat.province', 'candidat.bachelier', 'bourses' => function ($query) {
                $query->wherePivot('CONFIRMER', true);
            }])
            ->where('COMMISSION', true)
            ->with(['candidat.formations' => function ($query) {
                $query->whereNotNull('serie_id')->with('serie');
            }]);

        //recherche
        $dateDebut = $request->date_debut;
        $dateFin = $request->date_fin;
        $bourse = $request->bourse;
        $specialite = $request->specialite;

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
        if ($dateDebut && $dateFin) {
            $demandes->whereDate('created_at', '>=', $dateDebut)
                ->whereDate('created_at', '<=', $dateFin);
        } elseif ($dateDebut) {
            $demandes->whereDate('created_at', '=', $dateDebut);
        } elseif ($dateFin) {
            $demandes->whereDate('created_at', '=', $dateFin);
        }

        // expoter en excel
        if ($request->has('export')) {
            $demandes = $demandes->get();
            return $this->exportToExcel($demandes);
        }

        //croissante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes = $demandes->orderBy($sort, $direction);
        // Pagination des résultats
        $demandes = $demandes->paginate(10);

        return view('confirmation.bachelier.confime', compact('demandes', 'bourses','direction','sort'));
    }

    /**
     * exportation excel
     */
    private function exportToExcel($demandes)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new ResutltatExport($demandes);

        // Définir le nom du fichier Excel
        $fileName = 'demandes-confirme.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }


    /**
     * RECHERCHE MATRICULE
     */
    public function searchResultatJaune(Request $request)
    {

        //combo
        $bourses = Bourse::where('FICHE', false)->get();

        //affiche liste
        $demandes = Demande::has('candidat.bachelier')
            ->with(['candidat.province', 'candidat.bachelier', 'bourses' => function ($query) {
                $query->wherePivot('CONFIRMER', true);
            }])
            ->where('COMMISSION', true)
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
            return $this->exportToExcel($demandes);
        }

        //croissante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes = $demandes->orderBy($sort, $direction);

        //pagination
        $demandes = $demandes->paginate(10);

        return view('confirmation.bachelier.confime', compact('demandes', 'bourses','direction','sort'));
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

        //combo
        $bourses = Bourse::where('FICHE', true)->get();

        //affiche tout
        $demandes = Demande::has('candidat.universitaire')
            ->with(['candidat.province', 'candidat.universitaire', 'bourses' => function ($query) {
                $query->wherePivot('CONFIRMER', true);
            }])
            ->where('COMMISSION', true)
            ->with(['candidat.formations' => function ($query) {
                $query->whereNotNull('filiere_id')->with('filiere', 'diplome');
            }]);

        //recherche
        $dateDebut = $request->date_debut;
        $dateFin = $request->date_fin;
        $bourse = $request->bourse;
        $specialite = $request->specialite;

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
        if ($dateDebut && $dateFin) {
            $demandes->whereDate('created_at', '>=', $dateDebut)
                ->whereDate('created_at', '<=', $dateFin);
        } elseif ($dateDebut) {
            $demandes->whereDate('created_at', '=', $dateDebut);
        } elseif ($dateFin) {
            $demandes->whereDate('created_at', '=', $dateFin);
        }

        // expoter en excel
        if ($request->has('export')) {
            $demandes = $demandes->get();
            return $this->exportToExcel2($demandes);
        }

        //croissante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes = $demandes->orderBy($sort, $direction);

        // Pagination des résultats
        $demandes = $demandes->paginate(10);


        return view('confirmation.universitaire.confirme', compact('demandes', 'bourses','direction','sort'));
    }


    /**
     * RECHERCHE MATRICULE
     */
    public function searchResultatRose(Request $request)
    {

        //combo
        $bourses = Bourse::where('FICHE', false)->get();

        //affiche tout
        $demandes = Demande::has('candidat.universitaire')
            ->with(['candidat.province', 'candidat.universitaire', 'bourses' => function ($query) {
                $query->wherePivot('CONFIRMER', true);
            }])
            ->where('COMMISSION', true)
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
            return $this->exportToExcel2($demandes);
        }
        //croissante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $demandes = $demandes->orderBy($sort, $direction);

        //pagination
        $demandes = $demandes->paginate(10);

        return view('confirmation.universitaire.confirme', compact('demandes', 'bourses','direction','sort'));
    }


    /**
     * exportation excel
     */
    private function exportToExcel2($demandes)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new ResultatExportRose($demandes);

        // Définir le nom du fichier Excel
        $fileName = 'fiche-rose-confirme.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }
}

<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Pays;
use App\Models\Bourse;
use Illuminate\Http\Request;
use App\Exports\BourseExport;
use App\Http\Requests\bourseRequest;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class BourseController extends Controller
{
    // Assure que l'utilisateur doit être authentifié pour accéder à ces méthodes
    public function __construct()
    {
        $this->middleware('auth'); // Utilisez le middleware d'authentification
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $listPays = Pays::all();
        $bourses = Bourse::with('pays');

        $pays = $request->pays;
        $type = $request->type;
        $filiere = $request->filiere;
        $diplome = $request->diplome;
        $langues = $request->langues;
        $age = $request->age;
        $dateDebut = $request->date_debut;
        $dateFin = $request->date_fin;

        if ($type) {
            if ($type === 'rose') {
                $bourses->where('FICHE', true);
            } elseif ($type === 'jaune') {
                $bourses->where('FICHE', false);
            }
        }

        if ($filiere) {
            $bourses->where('FILIERE', 'like', "%$filiere%");
        }


        if ($diplome) {
            $bourses->where('DIPLOME', 'like', "%$diplome%");
        }

        if ($langues) {
            $bourses->where('LANGUES', 'like', "%$langues%");
        }

        if ($age) {
            $bourses->where('AGE', 'like', "%$age%");
        }

        if ($pays) {
            $bourses->whereHas('pays', function ($query) use ($pays) {
                $query->where('id', $pays);
            });
        }

        if ($dateDebut && $dateFin) {
            $bourses->whereDate('created_at', '>=', $dateDebut)
                ->whereDate('created_at', '<=', $dateFin);
        } elseif ($dateDebut) {
            $bourses->whereDate('created_at', '=', $dateDebut);
        } elseif ($dateFin) {
            $bourses->whereDate('created_at', '=', $dateFin);
        }

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $bourses = $bourses->get();
            return $this->ExportBourse($bourses);
        }

        //croissante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $bourses = $bourses->orderBy($sort, $direction);
        //pagination
        $bourses = $bourses->paginate(10);

        return view('bourse.index', compact('bourses', 'listPays','direction','sort'));
    }
    /**
     * search
     */
    public function search(Request $request)
    {
        $listPays = Pays::all();
        $search = $request->search;
        if ($search) {
            $bourses = Bourse::where('id', $search);
        }
        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $bourses = $bourses->get();
            return $this->ExportBourse($bourses);
        }

        //croissante decroissante
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Application du tri
        $bourses = $bourses->orderBy($sort, $direction);

        $bourses = $bourses->paginate(1);
        return view('bourse.index', compact('bourses', 'listPays', 'direction', 'sort'));
    }

    /**
     * EXPORTATION EXCEL
     */
    private function ExportBourse($demandes)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new BourseExport($demandes);

        // Définir le nom du fichier Excel
        $fileName = 'bourses.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }


    /**
     * new the specified resource from storage.
     */
    public function new()
    {
        $listpays = Pays::all();
        return view('bourse.new', compact('listpays'));
    }
    /**
     *
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $fiche = $request['fiche'] == '1' ? true : false;

            Bourse::create([
                'pays_id' => $request['pays'],
                'DIPLOME' => $request['diplome'],
                'SANTE' => $request['sante'],
                'AGE' => $request['age'],
                'LANGUES' => $request['langues'],
                'FILIERE' => $request['filiere'],
                'AUTRE' => $request['autre'],
                'FICHE' => $fiche,
            ]);

            // Rediriger l'utilisateur vers la page d'index
            return redirect()->route('bourse.index');
        } catch (\Throwable $th) {
            echo $th->getMessage();
            return redirect()->back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(bourse $bourse, $id)
    {
        try {
            $pays = Pays::all();
            //decripter id
            $decryptedId = Crypt::decrypt($id);
            //rehcerche l'id
            $bourse = Bourse::find($decryptedId);
            //returner le données
            return view('bourse.modify', compact('bourse', 'pays'));
        } catch (ModelNotFoundException $e) {
            echo $e->getMessage();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $fiche = $request['fiche'] == '1' ? true : false;
            //Decrypter l'ID
            $decryptedId = Crypt::decrypt($id);
            $bourse = Bourse::findOrFail($decryptedId);
            $bourse->update([
                'pays_id' => $request['pays'],
                'DIPLOME' => $request['diplome'],
                'SANTE' => $request['sante'],
                'AGE' => $request['age'],
                'LANGUES' => $request['langues'],
                'FILIERE' => $request['filiere'],
                'AUTRE' => $request['autre'],
                'FICHE' => $fiche,
            ]);

            return redirect()->route('bourse.index');
        } catch (\Throwable $th) {
            echo $th->getMessage();
            // session()->flash('error', 'Une erreur s\'est produite lors de la mise à jour de la bourse.');
            // return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(bourse $bourse, $id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
            $bourse = Bourse::findOrFail($decryptedId);
            $bourse->delete();
            return redirect()->route('bourse.index')->with('success', 'bourse supprimée avec succès');
        } catch (\Throwable $th) {
            session()->flash('error', 'Ube erreur se produite verifier le');
            return redirect()->back();
        }
    }


    /**
     * corbeille
     */
    public function archive(bourse $bourse)
    {
        try {
            $bourses = Bourse::onlyTrashed()->paginate(10);
            return view('archive.bourse', compact('bourses'));
        } catch (\Throwable $th) {
            echo $th->getMessage();
            return redirect()->back();
        }
    }

    /**
     * restaurer
     */
    public function restaurer(bourse $bourse, $id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
            $bourse = Bourse::withTrashed()->find($decryptedId);
            $bourse->restore();
            return redirect()->route('bourse.index');
        } catch (\Throwable $th) {
            echo $th->getMessage();
            return redirect()->back();
        }
    }
    /**
     * Display the specified resource.
     */
    public function detail(bourse $bourse, $id)
    {
        try {
            //decripter id
            $decryptedId = Crypt::decrypt($id);
            //rehcerche l'id
            $bourse = Bourse::find($decryptedId);
            //returner le données
            return view('bourse.show', compact('bourse'));
        } catch (ModelNotFoundException $e) {
            echo $e->getMessage();
        }
    }
}

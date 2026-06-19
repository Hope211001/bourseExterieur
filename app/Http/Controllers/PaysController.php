<?php

namespace App\Http\Controllers;

use App\Models\Pays;
use App\Exports\PaysExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Crypt;

class PaysController extends Controller
{
    /**
     * INDEX.
     */
    public function index(Request $request)
    {
        // Récupération des filtres de recherche et de tri depuis la requête
        $search = $request->search;
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        // Initialisation de la requête
        $query = Pays::query();

        // Application du filtre de recherche
        if ($search) {
            $query->where('PAYS', 'like', "%$search%")
                ->orWhere('id', 'like', "%$search%");
        }

        // Application du tri
        $query->orderBy($sort, $direction);

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $pays = $query->get();
            return $this->ExportPays($pays);
        }

        // Pagination des résultats
        $pays = $query->paginate(7); // Changez le nombre par page selon vos besoins

        // Envoi des données à la vue
        return view('pays.index', compact('pays', 'sort', 'direction'));
    }

    /**
     * EXPORT EXCEL
     */
    private function ExportPays($pays)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new PaysExport($pays);

        // Définir le nom du fichier Excel
        $fileName = 'Pays.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }

    /**
     * NEW
     */
    public function new()
    {
        return view('pays.new');
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        try {
            Pays::create([
                "PAYS" => $request["pays"],
            ]);
            return redirect()->route('pays.index');
        } catch (\Throwable $th) {
            session()->flash('error', 'Verifier le pays que vous avez saisir peut être il existe déjà dans le liste de pays ou dans le corbeille, s/il existe dans corbeile veuillez restaurer.');
            return redirect()->back();
        }
    }


    /**
     * SHOW
     */
    public function show(Pays $pays, $id)
    {
        try {
            $decryptId = Crypt::decrypt($id);
            $pays = Pays::find($decryptId);
            return view('pays.modify', compact('pays'));
        } catch (\Throwable $th) {
            return back()->withErrors([$th->getMessage()]);
        }
    }

    /**
     * UPDATE
     */
    public function update(Request $request, $id)
    {
        try {
            $decryptId = Crypt::decrypt($id);
            $pays = Pays::find($decryptId);
            $pays->update([
                "PAYS" => $request["pays"]
            ]);
            return redirect()->route('pays.index');
        } catch (\Throwable $th) {
            session()->flash('error', 'Verifier le pays que vous avez saisir peut être il existe déjà dans le liste de pays ou dans le corbeille, s/il existe dans corbeile veuillez restaurer.');
            return redirect()->back();
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $decryptId = Crypt::decrypt($id);
            $pays = Pays::findOrFail($decryptId);
            $pays->delete(); // Cela effectuera un softDelete
            return redirect()->route('pays.index')->with('success', 'pays supprimée avec succès');
        } catch (\Throwable $th) {
            session()->flash('error', 'Une erreur s\'est produite lors de la suppression de la serie.');
            return redirect()->back();
        }
    }



    /**
     * corbeille
     */
    public function archive(Pays $pays)
    {
        try {
            $pays = Pays::onlyTrashed()->paginate(5);
            return view('pays.archive', compact('pays'));
        } catch (\Throwable $th) {
            echo $th->getMessage();
            return redirect()->back();
        }
    }


    /**
     * restaurer
     */
    public function restaurer(pays $pays, $id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
            $pays = Pays::withTrashed()->find($decryptedId);
            $pays->restore();
            return redirect()->route('pays.index');
        } catch (\Throwable $th) {
            echo $th->getMessage();
            return redirect()->back();
        }
    }


    //recherche
    public function search(Request $request)
    {
        try {
            $query = $request->input('recherche_pays');
            $pays = Pays::where('id', $query)
                ->orWhere('PAYS', 'LIKE', "%$query%")
                ->get();
            return view('pays.index', compact('pays'));
        } catch (\Throwable $th) {
            session()->flash('error', 'Une erreur s\'est produite lors de la mise à jour de la pays.');
            return redirect()->back();
        };
    }
}

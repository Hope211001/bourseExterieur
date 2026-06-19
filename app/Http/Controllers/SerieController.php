<?php

namespace App\Http\Controllers;

use App\Models\Serie;
use App\Exports\SerieExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Crypt;

class SerieController extends Controller
{

    /**
     * index
     */
    public function index(Request $request)
    {
        try {
            $search = $request->search;
            $sort = $request->sort ?? 'id';
            $direction = $request->direction ?? 'asc';
            $query = Serie::query();
            // Application du filtre de recherche
            if ($search) {
                $query->where('SERIE', 'like', "%$search%")
                    ->orWhere('TYPE', 'like', "%$search%")
                    ->orWhere('id', 'like', "%$search%");
            }
            // Ajout de la logique d'exportation en Excel
            if ($request->has('export')) {
                $series = $query->get();
                return $this->ExportSerie($series);
            }

            // Application du tri
            $query->orderBy($sort, $direction);
            // Pagination des résultats
            $series = $query->paginate(5); // Changez le nombre par page selon vos besoins

            return view('serie.index', compact('series', 'sort', 'direction'));
        } catch (\Throwable $e) {
            echo ($e->getMessage());
        }
    }

    /**
     * EXPORT EXCEL
     */
    private function ExportSerie($serie)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new SerieExport($serie);

        // Définir le nom du fichier Excel
        $fileName = 'Serie_baccalaureat.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }


    /**
     * Ouvrir le page enregistrement
     */
    public function new()
    {
        return view('serie.new');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'serie' => ['required', 'min:1', 'max:225'],
        ]);

        try {
            Serie::create([
                'SERIE' => $request['serie'],
                'TYPE' => $request['type_serie'],
            ]);
            return redirect()->route('serie.index')->with('success', 'serie ajoutée avec succès');
        } catch (\Throwable $th) {
            session()->flash('error', 'Verifier le série que vous avez saisir peut être il existe déjà dans le liste de série ou dans le corbeille, s/il existe dans corbeile veuillez restaurer.');
            return redirect()->back();
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(Serie $langue, $id)
    {
        try {
            // Décrypter l'ID
            $decryptedId = Crypt::decrypt($id);
            $serie = Serie::find($decryptedId);
            return view('serie.modify', compact('serie'));
        } catch (\Throwable $th) {
            echo ($th->getMessage());
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            // Décrypter l'ID
            $decryptedId = Crypt::decrypt($id);
            $serie = Serie::find($decryptedId);
            $serie->update([
                'SERIE' => $request['serie'],
                'TYPE' => $request['type_serie'],
            ]);
            return redirect()->route('serie.index');
        } catch (\Throwable $th) {
            session()->flash('error', 'Verifier le série que vous avez saisir peut être il existe déjà dans le liste de série ou dans le corbeille, s/il existe dans corbeile veuillez restaurer.');
            return redirect()->back();
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
            $serie = Serie::findOrFail($decryptedId);
            $serie->delete(); // Cela effectuera un softDelete
            return redirect()->route('serie.index')->with('success', 'serie supprimée avec succès');
        } catch (\Throwable $th) {
            session()->flash('error', 'Une erreur s\'est produite lors de la suppression de la serie.');
            return redirect()->back();
        }
    }


    //recherche
    public function search(Request $request)
    {
        try {
            $query = $request->input('recherche_series');
            $series = Serie::where('id', $query)
                ->orWhere('SERIE', 'LIKE', "%$query%")
                ->orWhere('TYPE', 'LIKE', "%$query%")
                ->get();
            return view('serie.index', compact('series'));
        } catch (\Throwable $th) {
            session()->flash('error', 'Une erreur s\'est produite lors de la mise à jour de la serie.');
            return redirect()->back();
        };
    }

    /**
     * corbeille
     */
    public function archive(Serie $serie)
    {
        try {
            $series = Serie::onlyTrashed()->paginate(5);
            return view('serie.archive', compact('series'));
        } catch (\Throwable $th) {
            echo $th->getMessage();
            return redirect()->back();
        }
    }


    /**
     * restaurer
     */
    public function restaurer(serie $serie, $id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
            $serie = Serie::withTrashed()->find($decryptedId);
            $serie->restore();
            return redirect()->route('serie.index');
        } catch (\Throwable $th) {
            echo $th->getMessage();
            return redirect()->back();
        }
    }
}

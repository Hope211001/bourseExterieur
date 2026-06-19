<?php

namespace App\Http\Controllers;

use App\Models\Province;
use Illuminate\Http\Request;
use App\Exports\ProvinceExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Crypt;

class ProvinceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Récupération du filtre de recherche depuis la requête
        $search = $request->search;

        // Initialisation de la requête
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';
        $query = Province::query();

        // Application du filtre de recherche
        if ($search) {
            $query->where('PROVINCE', 'like', "%$search%")
                ->orWhere('id', 'like', "%$search%");
        }

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $regions = $query->get();
            return $this->ExportProvince($regions);
        }

        // Application du tri
        $query->orderBy($sort, $direction);

        $regions = $query->paginate(10); // Changez le nombre par page selon vos besoins
        return view('region.index', compact('regions','direction','sort'));
    }
    /**
     * EXPORT EXCEL
     */
    private function ExportProvince($regions)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new ProvinceExport($regions);

        // Définir le nom du fichier Excel
        $fileName = 'Pays.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }


    /**
     * Display a listing of the resource.
     */
    public function new()
    {
        return view('region.new');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            Province::create([
                "PROVINCE" => $request["region"]
            ]);
            return redirect()->route('region.index');
        } catch (\Throwable $th) {
            echo ($th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Province $region, $id)
    {
        try {
            //recherche l'id
            $decryptId = Crypt::decrypt($id);
            $region = Province::find($decryptId);
            //retourner les données
            return view('region.modify', compact('region'));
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
            $decryptId = Crypt::decrypt($id);
            $region = Province::find($decryptId);
            $region->update([
                "PROVINCE" => $request["region"]
            ]);
            return redirect()->route('region.index');
        } catch (\Throwable $th) {
            echo ($th->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Province $region, $id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
            $region = Province::findOrFail($decryptedId);
            $region->delete();
            return redirect()->route('region.index');
        } catch (\Throwable $th) {
            echo ($th->getMessage());
            return redirect()->back();
        }
    }

    /**
     * corbeille
     */
    public function archive(Province $pays)
    {
        try {
            $regions = Province::onlyTrashed()->get();
            return view('region.archive', compact('regions'));
        } catch (\Throwable $th) {
            echo $th->getMessage();
            return redirect()->back();
        }
    }


    /**
     * restaurer
     */
    public function restaurer(Province $region, $id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
            $region = Province::withTrashed()->find($decryptedId);
            $region->restore();
            return redirect()->route('region.index');
        } catch (\Throwable $th) {
            echo $th->getMessage();
            return redirect()->back();
        }
    }
}

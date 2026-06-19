<?php

namespace App\Http\Controllers;

use Trowable;
use Exception;
use App\Models\Candidat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CandidatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $candidats = Candidat::all();
        return view('candidat/index',compact('candidats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Candidat $candidat, $id)
    {
        try{
            //decripter id 
        $decryptedId = Crypt::decrypt($id);
        //recherche l'id
        $candidat = Candidat::find($decryptedId);
        //returner le données
        return view('candidat.modify', compact('candidat'));
        } catch( ModelNotFoundException $e){
            echo($e->getMessage());
        }
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Candidat $candidat)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Candidat $candidat)
    {
        //
    }


    public function search(Request $request){
        $query = $request->input('recherche_candidat'); // Récupérer le terme de recherche depuis la requête

        // Recherche parmi toutes les colonnes de la table Candidat
        $candidats = Candidat::where('id', $query)
                            ->orWhere('NOM', 'LIKE', "%$query%")
                            ->orWhere('PRENOM', 'LIKE', "%$query%")
                            ->orWhere('EMAIL', 'LIKE', "%$query%")
                            ->orWhere('SEXE', 'LIKE', "%$query%")
                            ->get();
        return view('candidat/index',compact('candidats'));
    }
}

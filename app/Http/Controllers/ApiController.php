<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class ApiController extends Controller
{
    //liste verifiction bachelier
    public function indexVerifierBachelier()
    {

        $demandes = Demande::has('candidat.bachelier')->with('candidat.region', 'candidat.bachelier', 'pays')->get();

        
        $demandes->map(function ($demande) {
            $demande->crypt = Crypt::encrypt($demande->id);
            $demande->candidat_id = Crypt::encrypt($demande->candidat->id);
            return $demande;
        });

        return response()->json($demandes);
    }


    //liste verifiction universitaire
    public function indexVerifierUniversitaire()
     {
        $demandes = Demande::has('candidat.universitaire')->with('candidat.region', 'candidat.universitaire', 'pays')->get();
         
        $demandes->map(function ($demande) {
             $demande->crypt = Crypt::encrypt($demande->id);
             $demande->candidat_id = Crypt::encrypt($demande->candidat->id);
             return $demande;
            });
        return response()->json(  $demandes);

    }

    //list de validation bachelier
    public function indexBachelier()
    {
        $demandes = Demande::has('candidat.bachelier')
        ->with('candidat.region', 'candidat.bachelier', 'pays')
        ->where('VERIFICATION', true)
        ->get();
        $demandes->map(function ($demande) {
            $demande->crypt = Crypt::encrypt($demande->id);
            $demande->candidat_id = Crypt::encrypt($demande->candidat->id);
            return $demande;
        });
        return response()->json($demandes);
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
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

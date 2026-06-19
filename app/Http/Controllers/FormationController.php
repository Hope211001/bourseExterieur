<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class FormationController extends Controller
{
    
    /**
     * Display the specified resource.
     */
    public function showBachelier($id)
    {
        $decryptedId = Crypt::decrypt($id);
                $demande = Demande::where('id',$decryptedId)
                ->first()
                ->load(['candidat.formations']);
            return view('formation.bachelier', compact('demande'));
    }
    
    /**
     * Display the specified resource.
     */
    public function showUniversitaire($id)
    {
        $decryptedId = Crypt::decrypt($id);
                $demande = Demande::where('id',$decryptedId)
                ->first()
                ->load(['candidat.formations']);
            return view('formation.universitaire', compact('demande'));
    }

}

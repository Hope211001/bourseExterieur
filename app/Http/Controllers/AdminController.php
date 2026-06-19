<?php

namespace App\Http\Controllers;

use App\Models\Bourse;
use App\Models\Demande;
use App\Models\Candidat;
use App\Models\Bachelier;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\PosteUniversitaire;

class AdminController extends Controller
{

    //dashbord
    public function dashbord()
    {
        $bourse = Bourse::paginate(3);
        $bourses = Bourse::all()->count();
        $bachelier = Bachelier::all()->count();
        $universitaire = PosteUniversitaire::all()->count();
        $demande = Candidat::all()->count();
        $demandeNow = Demande::whereDate('created_at', now())->get()->count();

        $dateSeuil = Carbon::now()->subYears(2)->toDateString();
        Demande::whereDate('created_at', '<=', $dateSeuil)
            ->where('COMMISSION', false)
            ->delete();

        $age = Candidat::all();
        foreach ($age as $candidate) {
            $candidate->AGE = Carbon::parse($candidate->DATE_NAISSANCE)->diffInYears(Carbon::now());
            $candidate->save();
        }
        
        return view('dashbord/dashbord', compact('bachelier', 'universitaire', 'demande', 'bourse', 'bourses', 'demandeNow'));
    }




    //home page
    public function client()
    {
        $bachelier = Bourse::with('pays')
            ->where('FICHE', false)
            ->orderBy('id', 'desc')
            ->paginate(3);

        $universitaire = Bourse::with('pays')
            ->where('FICHE', true)
            ->orderBy('id', 'desc')
            ->paginate(3);

        return view('client.home', compact('bachelier', 'universitaire'));
    }

    //Bourse page
    public function listepays()
    {
        $bachelier = Bourse::where('FICHE', false)->get();
        $universitaire = Bourse::where('FICHE', true)->get();
        return view('client.bourse', compact('bachelier', 'universitaire'));
    }


    //Bourse page
    public function listepays2()
    {
        $bachelier = Bourse::where('FICHE', false)->get();
        $universitaire = Bourse::where('FICHE', true)->get();
        return view('client.pays', compact('bachelier', 'universitaire'));
    }

    //Fiche jaune page
    public function ficheJaune()
    {
        $bachelier = Bourse::where('FICHE', false)->get();
        return view('client.jaune', compact('bachelier'));
    }


    //ficher rose page
    public function ficheRose()
    {
        $universitaire = Bourse::where('FICHE', true)->get();
        return view('client.rose', compact('universitaire'));
    }



    //formulaire page
    public function formulaire()
    {
        return view('client.formulaire');
    }

    //offre
    public function offre()
    {
        return view('client.offre');
    }

    //contact
    public function contact()
    {
        return view('client.contact');
    }

    //exportation
    public function exportation()
    {
        return view('exportation.bachelier.confirmation');
    }



    //voir plus
    public function btn_voir_plus_jaune(Request $request)
    {
        $voir_id = $request->voir_id;
        // $formulaire_jaune = $request->formulaire_jaune;
        // $formulaire_rose = $request->formulaire_rose;
        $bourse_detail = Bourse::where('id', $voir_id)->first();
        return view('client.voirPlus', compact('bourse_detail'));
    }
}

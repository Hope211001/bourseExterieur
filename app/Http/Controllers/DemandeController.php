<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class DemandeController extends Controller
{
     //show demande dans le validation et confirmation sans modifcatin juste button precedent
     public function showBachelier($id)
     {
         $decryptedId = Crypt::decrypt($id);
         $demande = Demande::where('id',$decryptedId)
         ->first();
         return view('show.bachelier2', compact('demande'));
     }

     //show demande dans le validation et confirmation sans modifcatin juste button precedent
     public function showUniversitaire($id)
     {
         $decryptedId = Crypt::decrypt($id);
         $demande = Demande::where('id',$decryptedId)
         ->first();
         return view('show.universitaire2', compact('demande'));
     }


     //show demande dans le validation et confirmation sans modifcatin juste button precedent
     public function showJaune($id)
     {
         $decryptedId = Crypt::decrypt($id);
         $demande = Demande::where('id',$decryptedId)
         ->first();
         return view('show.validJaune', compact('demande'));
     }


     //sshow validation par pays
     public function showValidPaysJaune($id)
     {
         $decryptedId = Crypt::decrypt($id);
         $demande = Demande::where('id',$decryptedId)
         ->first();
         return view('show.validByPays.bachelier', compact('demande'));
     }

     //show validation par pays
     public function showValidPaysRose($id)
     {
         $decryptedId = Crypt::decrypt($id);
         $demande = Demande::where('id',$decryptedId)
         ->first();
         return view('show.validByPays.universitaire', compact('demande'));
     }


    //  //show demande dans le validation et confirmation sans modifcatin juste button precedent
    //  public function showRose($id)
    //  {
    //      $decryptedId = Crypt::decrypt($id);
    //      $demande = Demande::where('id',$decryptedId)
    //      ->first();
    //      return view('', compact('demande'));
    //  }


}

<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PieceController extends Controller
{
         /**
         * piece
         */
        public function showBachelier($id)
        {
            $decryptedId = Crypt::decrypt($id);
                $demande = Demande::where('id',$decryptedId)
                ->first();
            return view('piece.bachelier', compact('demande'));
        }

        /**
         * piece
         */
        public function showUniversitaire($id)
        {
            $decryptedId = Crypt::decrypt($id);
                $demande = Demande::where('id',$decryptedId)
                ->first();
            return view('piece.universitaire', compact('demande'));
        }


}

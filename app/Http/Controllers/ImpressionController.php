<?php

namespace App\Http\Controllers;


use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Demande;
use Illuminate\Support\Facades\Crypt;


class ImpressionController extends Controller
{
    public function jaune($id)
    {
         $decryptedId = Crypt::decrypt($id);
        $demande = Demande::where('id', $decryptedId)->first();

        // Générez le contenu HTML du PDF à partir de votre modèle de vue ou de votre structure de données
        $html = view('Telecharger.jaune', compact('demande'))->render();

        // Créez une instance de Dompdf
        $pdf = new Dompdf();

        // Chargez le contenu HTML dans Dompdf
        $pdf->loadHtml($html);

        // Rendez le PDF
        $pdf->render();

        // Affichez le contenu PDF à l'écran
        $pdf->stream('document.pdf');
    }


    public function rose($id)
    {
        // $decryptedId = Crypt::decrypt($id);
        // $demande = Demande::where('id', $decryptedId)->first();

        // // Générez le contenu HTML du PDF à partir de votre modèle de vue ou de votre structure de données
        // $html = view('Telecharger.rose', compact('demande'))->render();

        // // Créez une instance de Dompdf
        // $pdf = new Dompdf();

        // // Chargez le contenu HTML dans Dompdf
        // $pdf->loadHtml($html);

        // // Rendez le PDF
        // $pdf->render();

        // // Affichez le contenu PDF à l'écran
        // $pdf->stream('document.pdf');
    }
}

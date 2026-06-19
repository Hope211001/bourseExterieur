@extends('base.base')
@section('title')
    <h5 class="dashbord">OFFRE DE BOURSE<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt=""
            style="width: 30px; height:30px;">
    </h5>
@endsection
@section('content')
    <div class="container d-flex align-items-center justify-content-center">
        <div class="border shadow w-50 p-4 " style="border-radius: 10px;background:#E3F2FD;">
            <h2 class="text-center">DETAILS BOURSE</h2>
            @if (!empty($bourse->pays2->PAYS))
                <p>Pays : {{ $bourse->pays2->PAYS }}</p>
                <hr>
            @endif
            @if (!empty($bourse->DIPLOME))
                <p>Diplome nécessaire : {{ $bourse->DIPLOME }}</p>
                <hr>
            @endif
            @if (!empty($bourse->LANGUES))
                <p>Connaissance linguistique : {{ $bourse->LANGUES }}</p><hr>
            @endif
            @if (!empty($bourse->FILIERE))
                <p>Filière existé : {{ $bourse->FILIERE }}</p><hr>
            @endif
            @if (!empty($bourse->AGE))
                <p>Limite d'âge : {{ $bourse->AGE }}</p><hr>
            @endif
            @if (!empty($bourse->SANTE))
                <p>Santé : {{ $bourse->SANTE }}</p><hr>
            @endif
            @if ($bourse->FICHE)
                <p>Pour le fiche rose</p>
            @else
                <p>Pour le fiche jaune</p>
            @endif
            <button class="btn btn-primary" onclick="window.history.back()"> Précedent <i class="fas fa-arrow-right"></i></button>
        </div>
    </div>
@endsection

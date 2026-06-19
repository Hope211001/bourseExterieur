@extends('base.base')
@section('content')
    <div class="container d-flex justify-content-center align-items-center">
        <div class="form-content  shadow w-50 p-5 text-center" style="border-radius: 10px;">
            <form action="{{ route('verifier.universitaire.update', ['id' => encrypt($demande->id) ]) }}" method="POST">
                <h3>VERIFICATION DE DOSSIER DE POSTE UNIVERSITAIRE</h3>
                @csrf
                @method('PUT')
                <div class="form-group mb-3 mt-3">
                    <p>Demande n°: {{$demande->matricule}}</p>
                    <input type="hidden" name="candidat" id="candidat" value="{{$demande->candidat_id}}">
                    <p>Nom et prenom :{{$demande->candidat->NOM}} {{$demande->candidat->PRENOM}}</p>
                    <p>{{$demande->candidat->SEXE}}</p>
                </div>
                <div class="form-group mb-3">
                    <label for="bachelier">Cocher si dossier est déjà vérifié :</label>
                    <input required type="checkbox" id="verification" name="verification" {{ $demande->VERIFICATION ? 'checked' : '' }}>
                </div>
                <div class="d-flex justify-content-between">
                    <button class="btn btn-success" type="submit"><i class="fas fa-edit"></i>Confirmer</button>
                    <button class="btn btn-primary" onclick="window.history.back()">Précédent <i class="fas fa-arrow-right"></i></button>
                </div>
            </form>
            
        </div>
    </div>
@endsection

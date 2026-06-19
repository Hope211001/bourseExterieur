@extends('base.base')
@section('content')
    <div class="container d-flex justify-content-center align-items-center">
        <div class="form-content  shadow w-50 p-5 " style="border-radius: 10px;">
            <form action="{{ route('confirmer.universitaire.update', ['id' => encrypt($demande->id) ]) }}" method="POST">
                <h3 class="text-center">CONFIRMATION UNIVERSITAIRE</h3>
                @csrf
                @method('PUT')
                <div class="form-group mb-3">
                    <label for="">Matricule</label>
                    <input type="text" name="demande_id" class="form-control" value="{{ $demande->matricule}}" readonly>
                    <label for="">Nom</label>
                    <input type="text" name="nom" class="form-control" value="{{ $demande->candidat->NOM }}" readonly>
                    <label for="">Prénom</label>
                    <input type="text" name="prenom" class="form-control" value="{{ $demande->candidat->PRENOM }}" readonly>
                    <input type="hidden" class="form-control" class="form-control" id="email" name="email" value="{{ $demande->candidat->EMAIL }}" readonly>
                    <label for="bachelier" class="mt-3">Cocher ici pour confirmer le candidat :</label>
                    <input required type="checkbox" id="commisson" class="form-checkbox" name="commisson" {{ $demande->COMMISSION ? 'checked' : '' }}>
                </div>
                <div class="d-flex justify-content-between">
                    <button class="btn btn-success" type="submit"><i class="fas fa-edit"></i>Confirmer</button>
                    <a class="btn btn-primary" href="{{route('confirmer.universitaire.index')}}">Précédent <i class="fas fa-arrow-right"></i></a>
                </div>
            </form>
        </div>
    </div>
@endsection

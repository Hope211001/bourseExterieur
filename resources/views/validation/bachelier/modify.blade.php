@extends('base.base')
@section('content')
    <div class="container d-flex justify-content-center align-items-center">
        <div class="form-content  shadow w-50 p-5 text-center" style="border-radius: 10px;">
            <form
                action="{{ route('valider.bachelier.update', ['id' => encrypt($demande->demande_id), 'id2' => encrypt($demande->bourse_id)]) }}"
                method="POST">
                <h3>VALIDATION</h3>
                @csrf
                @method('PUT')
                @if (Session::has('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ Session::get('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="row mb-3 mt-3">
                    <input type="hidden" value="{{ $demande->demande_id }}" class="form-control">
                    <label for="">Bourse n° :</label>
                    <input type="text" name="pays_id" id="pays_id" value="{{ $demande->bourse_id }}"
                        class="form-control" readonly>
                    <label for="">Spécialité n° :</label>
                    <input type="text" name="specialite" id="specialite" value="{{ $demande->SPECIALITE }}"
                        class="form-control" readonly>
                </div>
                <div class="form-group mb-3">
                    <label for="bachelier">Cocher si dossier est déjà validé :</label>
                    <input required  type="checkbox" id="validation" name="validation" {{ $demande->CONFIRMER ? 'checked' : '' }}>
                </div>
                <div class="d-flex justify-content-between">
                    <button class="btn btn-success" type="submit"><i class="fas fa-edit"></i>Confirmer</button>
                    <a class="btn btn-primary" href="{{ route('valider.bachelier.index') }}">Précédent <i
                            class="fas fa-arrow-right"></i></a>
                </div>
            </form>
        </div>
    </div>
@endsection

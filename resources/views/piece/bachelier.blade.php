@extends('base.base')
@section('title')
    <span class="dashbord">Pièce Jointe</span>
@endsection

@section('content')
    <div class="row">
        <h2>Pièces Jointes du candidat FICHE JAUNE</h2>
        <hr>
        <p>Candidat numéro :{{ $demande->matricule }}</p>
        <p>Nom : {{ $demande->candidat->NOM }}</p>
        <p>Prénom : {{$demande->candidat->PRENOM }}</p>
        <p>Sexe : {{ $demande->candidat->SEXE }}</p>
        <hr>

    </div>
    <h2>PIECE JOINT</h2>
        <div class="row mb-3">
            <ol class="d-flex flex-wrap gap-4 p-5">
                @if (!empty($demande->pieces[0]->DIPLOME))
                    <li class="rounded-circle">
                        <div class="image-container border rounded-3 shadow p-3">
                            <p>DIPLOME BACC</p>
                            <img class="img-fluid m-auto" src="{{ Storage::url($demande->pieces[0]->DIPLOME) }}"
                                alt="" style="width: 100px;height: 100px;">
                        </div>
                    </li>
                @endif
                @if (!empty($demande->pieces[0]->RELEVE))
                    <li class="rounded-circle">
                        <div class="image-container border rounded-3 shadow p-3">
                            <p>RELEVE DE NOTE BACC</p>
                            <img class="img-fluid m-auto" src="{{ Storage::url($demande->pieces[0]->RELEVE) }}"
                                alt="" style="width: 100px;height: 100px;">
                        </div>
                    </li>
                @endif
                @if (!empty($demande->pieces[0]->COPIE))
                    <li class="rounded-circle">
                        <div class="image-container  border rounded-3 shadow p-3">
                            <p>COPIE DE NAISSANCE</p>
                            <img class="img-fluid m-auto" src="{{ Storage::url($demande->pieces[0]->COPIE) }}"
                                alt="" style="width: 100px;height: 100px;">
                        </div>
                    </li>
                @endif
                @if (!empty($demande->pieces[0]->BULLETIN1))
                    <li class="rounded-circle">
                        <div class="image-container p-3 border rounded-3 shadow">
                            <p>Bulletin de note N°1</p>
                            <img class="img-fluid m-auto" src="{{ Storage::url($demande->pieces[0]->BULLETIN1) }}"
                                alt="" style="width: 100px;height: 100px;">
                        </div>
                    </li>
                @endif
                @if (!empty($demande->pieces[0]->BULLETIN2))
                    <li class="rounded-circle">
                        <div class="image-container  border  p-3 rounded-3 shadow ">
                            <p>Bulletin de note N°2</p>
                            <img class="img-fluid m-auto" src="{{ Storage::url($demande->pieces[0]->BULLETIN2) }}"
                                alt="" style="width: 100px;height: 100px;">
                        </div>
                    </li>
                @endif
                @if (!empty($demande->pieces[0]->AUTRES))
                    @foreach (json_decode($demande->pieces[0]->AUTRES) as $image)
                        <li class="rounded-circle">
                            <div class="image-container  border  p-3 rounded-3 shadow">
                                <p>Autre</p>
                                <img class="img-fluid m-auto"
                                    src="{{ asset('storage/' . $image) }}" alt="Autre Image"
                                    style="width: 100px; height: 100px;">
                            </div>
                        </li>
                    @endforeach
                @endif

            </ol>
        </div>
        
     <!-- Modèle de la boîte modale -->
     <div id="modal" class="modal">
        <div class="modal-header">
            <a id="downloadBtn" class="download-btn btn btn-success" download="image.jpg"><i
                    class="fas fa-download"></i> Télécharger</a>
            <span class="close">&times;</span>
        </div>
        <div class="modal-content">
            <img id="modal-image" class="modal-image">
        </div>
    </div>
    

    <div class="m-3">
        <button class="btn btn-primary" onclick="window.history.back()">Précédent <i class="fas fa-arrow-right"></i></button>
    </div>
    <script src="{{ asset('js/image/show.js') }}"></script>
@endsection

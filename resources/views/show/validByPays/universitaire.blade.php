@extends('base.base')
@section('content')

    <div class="row">
        <div class="col-md-3 titre.show border border-secodary rounded-2" style="width:200px; height:200px;">
            @if (empty($demande->candidat->PHOTO))
                aucune
            @else
                <img src="{{ Storage::url($demande->candidat->PHOTO) }}" alt="" style="width:100%; height:100%">
            @endif
        </div>

        <div class="col-md-9 pt-3 image.show">
            <h1>DEMANDE DE BOURSE ETUDES EXTERIEURE</h1>
            <p>Demande n°:{{ $demande->matricule }} le :{{ $demande->created_at1 }}</p>
            <p>Nom : {{ $demande->candidat->NOM }}</p>
            <p> Prénom: {{ $demande->candidat->PRENOM }}</p>
        </div>

    </div>
    <div class="m-1">
        <div class="row mt-3 mb-3 p-5 shadow border rounded-5 ">
            <div class="col-md-6">
                <p>Région d'origne : {{ $demande->candidat->region->REGION }}</p>
                <hr>
                <p>Adresse :{{ $demande->candidat->ADRESSE }}</p>
                <hr>
                <p>Agé de : {{ $demande->candidat->AGE }} Ans</p>
                <hr>
                <p>Née le: {{ $demande->candidat->DATE_NAISSANCE }} à {{ $demande->candidat->LIEU_NAISSANCE }}</p>
                <hr>
                <p>Sexe : {{ $demande->candidat->SEXE }} et Nationalité: {{ $demande->candidat->NATIONALITE }}</p>
                <hr>
                <p>Situation familiale : {{ $demande->candidat->NATIONALITE }}</p>
                <hr>
    
    
    
                <p>
                    Conjoint :
                    @if (empty($candidat->universitaire->NOMC))
                        aucun(e)
                    @else
                        {{ $candidat->universitaire->PROFP }}
                    @endif
                    adresse employeur de conjoint :
                    @if (empty($candidat->universitaire->ADRC))
                        aucun
                    @else
                        {{ $candidat->universitaire->ADRC }}
                    @endif
                </p>
                <hr>
            </div>
    
            <div class="col-md-6">
                <p>
                    Dérnier diplome : 
                    @if (empty($candidat->universitaire->DERNIER_DIPLOME))
                        aucun
                    @else
                        {{ $candidat->universitaire->DERNIER_DIPLOME }}
                    @endif
                    
                    et année : 
                    @if (empty($candidat->universitaire->ANNEE))
                        aucun
                    @else
                        {{ $candidat->universitaire->ANNEE }}
                    @endif
                </p>
                <hr>
                <p>
                    Filière :
                    @if (empty($candidat->universitaire->DERNIER_FILIERE))
                        aucun
                    @else
                        {{ $candidat->universitaire->DERNIER_FILIERE }}
                    @endif
                </p>
                <hr>
                <p> 
                    Nomdre d'enfant :
                    @if (empty($candidat->universitaire->NBRENF))
                       --
                    @else
                        {{ $candidat->universitaire->NBRENF }}
                    @endif
                    à charger : 
                    @if (empty($candidat->universitaire->ACHARGE))
                        --
                    @else
                        {{ $candidat->universitaire->ACHARGE }}
                    @endif
                    àdont : 
                    @if (empty($candidat->universitaire->DONT))
                        --
                    @else
                        {{ $candidat->universitaire->DONT }}
                    @endif
                </p>
                <hr>
    
                <p>tel: 
                    @if (empty($demande->candidat->TELC))
                        aucun
                    @else
                        {{ $demande->candidat->TELC }}
                    @endif
                </p>
                <hr>
                <p>Email : 
                    @if (empty($demande->candidat->EMAIL))
                        aucun
                    @else
                        {{ $demande->candidat->EMAIL }}
                    @endif
                </p>
                <hr>
                <p>Tél urgent : 
                    @if (empty($demande->candidat->TELU))
                        aucun
                    @else
                        {{ $demande->candidat->TELU }}
                    @endif
                </p>
                <hr>
                <p>Adresse urgent : 
                    @if (empty($demande->candidat->ADRU))
                        aucun
                    @else
                        {{ $demande->candidat->ADRU }}
                    @endif
                </p>
                <hr>
            </div>
        </div>
        <div class="row mb-3 p-5 shadow border rounded-5">
            <div class="col-12" >
                <p class="text-wrap">
                    Rercherche :
                    @if (empty($candidat->universitaire->RECHERCHE))
                        aucun
                    @else
                        {{ $candidat->universitaire->RECHERCHE }}
                    @endif
                </p>
            </div>
        </div>
        <div class="row mb-3 p-5 shadow border rounded-5 ">
            <h2>PAYS DEMANDE</h2>
            <p>PAYS DEMANDE :
                @if ($demande->pays->count() > 0)
                    @php
                        $specialites = [];
                    @endphp
    
                    @foreach ($demande->pays as $pays)
                        {{ $pays->pays2->PAYS }} ,
                        @php
                            $specialites[] = $pays->pivot->SPECIALITE;
                        @endphp
                    @endforeach
            </p>
    
                <p>Spécialité demandée:
                    @foreach (array_unique($specialites) as $specialite)
                            {{ $specialite }}
                    @endforeach
                </p>
                @else
                    <p>il n'y a pas de pays et spécialité</p>
                @endif
    
        </div>
    
        <div class="row mb-3 p-5 shadow border rounded-5 ">
            <h2>PIECE JOINT</h2>
                <ol class="d-flex flex-wrap gap-4 p-5">
                    @foreach ($pieces as $item)
                        <li class="rounded-circle">
                            <div class="image-container">
                                <img class="img-fluid border border-primary p-3 rounded-3 shadow"
                                    src="{{ Storage::url($item->PIECE) }}" alt="" style="width: 100px;height: 100px;">
                            </div>
                        </li>
                    @endforeach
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
    
        <div class="row mt-3 mb-3 p-5 shadow border rounded-5 ">
            <h2>FORMATION SUIVIE</h2>
            <table class="table table-hover mb-3">
                <thead>
                    <tr>
                        <th>Annéé</th>
                        <th>Diplome</th>
                        <th>Lieu</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($formations->count() > 0)
                        @foreach ($formations as $formation)
                            <tr>
                                <td>{{ $formation->ANNEE }}</td>
                                <td>{{ $formation->DIPLOME }}</td>
                                <td>{{ $formation->ETABLISSEMENT }}</td>
                            </tr>
                        @endforeach
                    @else
                        <p>il n'y a pas de formation</p>
                    @endif
                </tbody>
            </table>
        </div>
        
        <div class="row mb-3 p-5 shadow border rounded-5 ">
            <h2>CONNAISSANCES LINGUSTIQUES</h2>
            <table class="table table-hover mb-3">
                <thead>
                    <tr>
                        <th>Langue</th>
                        <th>comprendre</th>
                        <th>Lire</th>
                        <th>ecrire</th>
                        <th>parler</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($candidat->count() > 0)
                        @foreach ($candidat->langues as $langues)
                            <tr>
                                <td>{{ $langues->LANGUE }}</td>
                                <td>{{ $langues->pivot->COMPRENDRE }}</td>
                                <td>{{ $langues->pivot->LIRE }}</td>
                                <td>{{ $langues->pivot->ECRIRE }}</td>
                                <td>{{ $langues->pivot->PARLER }}</td>
                            </tr>
                        @endforeach
                    @else
                        <p>il n'y a pas de langue trouver</p>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="mb-3 p-5 d-flex align-items-center justify-content-center flex-wrap shadow border rounded-5 ">
            <form
                action="{{ route('valider.universitaire.update2', ['id' => encrypt($demande->id), 'id2' => encrypt($demande->pays->first()->id)]) }}"
                method="POST" >
                @csrf
                @method('PUT')
                <div class="row m-3">
                    <h2 class="text-primary">METTRE A JOURS</h2>
                </div>
                <div class="row  mb-3">
                    <hr>
                    <div class="col d-flex align-items-center gap-2 justify-content-center">
                        <label for="bachelier" class="form-label">VERIFIICATION</label>
                        <input type="checkbox" id="verification" name="verification" class="form-checkbox"
                            {{ $demande->VERIFICATION ? 'checked' : '' }} disabled>
                    </div>
                    <div class="col d-flex align-items-center gap-2 justify-content-center">
                        <label for="bachelier" class="form-label">VALIDATION</label>
                        <input class="form-checkbox" type="checkbox" id="validation" name="validation" {{ $demande->VALIDATION ? 'checked' : '' }}>
                    </div>
                    <hr>
                </div>
                <div class="d-flex justify-content-between gap-2 mb-3">
                    <button class="btn btn-success" type="submit"><i class="fas fa-check"></i> Valider</button>
                    <button class="btn btn-primary" onclick="window.history.back()"> Prédent <i
                            class="fas fa-arrow-alt-circle-right"></i></button>
                </div>

            </form>
        </div>

    </div>
    



    <script src="{{ asset('js/image/show.js') }}"></script>
@endsection

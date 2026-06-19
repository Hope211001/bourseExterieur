@extends('layouts.header')
@section('nav')

    <div class="row">
        <h1 style="color: #d33f7dea;">DEMANDE DE BOURSE ETUDES EXTERIEURE</h1>
        <p>Demande n°:{{ $demande->matricule }}</p>
        <p>Nom : {{ $demande->candidat->NOM }}</p>
        <p> Prénom: {{ $demande->candidat->PRENOM }}</p>
    </div>
    <div class="m-1">
        <div class="row mt-3 mb-3 p-5 shadow border rounded-5 ">
            <div class="col-md-6">
                <p>Province d'origne : {{ $demande->candidat->province->PROVINCE }}</p>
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
                    @if (empty($demande->candidat->universitaire->NOMC))
                        aucun(e)
                    @else
                        {{ $demande->candidat->universitaire->PROFP }}
                    @endif
                    adresse employeur de conjoint :
                    @if (empty($demande->candidat->universitaire->ADRC))
                        aucun
                    @else
                        {{ $demande->candidat->universitaire->ADRC }}
                    @endif
                </p>
                <hr>
            </div>

            <div class="col-md-6">
                <p>
                    Nomdre d'enfant :
                    @if (empty($demande->candidat->universitaire->NBRENF))
                        -
                    @else
                        {{ $demande->candidat->universitaire->NBRENF }}
                    @endif
                    à charger :
                    @if (empty($demande->candidat->universitaire->ACHARGE))
                        -
                    @else
                        {{ $demande->candidat->universitaire->ACHARGE }}
                    @endif
                    à dont :
                    @if (empty($demande->candidat->universitaire->DONT))
                        -
                    @else
                        {{ $demande->candidat->universitaire->DONT }}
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
            <div class="col-12">
                <p class="text-wrap">
                    Rercherche :
                    @if (empty($demande->candidat->universitaire->RECHERCHE))
                        aucun
                    @else
                        {{ $demande->candidat->universitaire->RECHERCHE }}
                    @endif
                </p>
            </div>
        </div>
        <h2>PAYS DEMANDE</h2>
        @if ($demande->bourses->count() > 0)
            <table class="table table-hover mb-3">
                <thead>
                    <tr>
                        <th>Bourse n°</th>
                        <th>pays</th>
                        <th>specialité</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($demande->bourses as $bourses)
                        <tr>
                            <td> {{ $bourses->id }}</td>
                            <td> {{ $bourses->pays->PAYS }}</td>
                            <td> {{ $bourses->pivot->SPECIALITE }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>il n'y a pas de pays et spécialité</p>
        @endif

        <h2>PIECE JOINT</h2>
        <div class="row mb-3">
            <ol class="d-flex flex-wrap gap-4 p-5">
                @if (!empty($demande->pieces[0]->DIPLOME))
                    <li class="rounded-circle">
                        <div class="image-container border rounded-3 shadow p-3">
                            <p>DIPLOME BACC</p>
                        </div>
                    </li>
                @endif
                @if (!empty($demande->pieces[0]->RELEVE))
                    <li class="rounded-circle">
                        <div class="image-container border rounded-3 shadow p-3">
                            <p>RELEVE DE NOTE BACC</p>
                        </div>
                    </li>
                @endif
                @if (!empty($demande->pieces[0]->COPIE))
                    <li class="rounded-circle">
                        <div class="image-container  border rounded-3 shadow p-3">
                            <p>COPIE DE NAISSANCE</p>
                        </div>
                    </li>
                @endif
                @if (!empty($demande->pieces[0]->BULLETIN1))
                    <li class="rounded-circle">
                        <div class="image-container p-3 border rounded-3 shadow">
                            <p>Bulletin de note N°1</p>
                        </div>
                    </li>
                @endif
                @if (!empty($demande->pieces[0]->BULLETIN2))
                    <li class="rounded-circle">
                        <div class="image-container  border  p-3 rounded-3 shadow ">
                            <p>Bulletin de note N°2</p>
                        </div>
                    </li>
                @endif
                @if (!empty($demande->pieces[0]->AUTRES))
                    @foreach (json_decode($demande->pieces[0]->AUTRES) as $image)
                        <li class="rounded-circle">
                            <div class="image-container  border  p-3 rounded-3 shadow">
                                <p>Autre</p>
                            </div>
                        </li>
                    @endforeach
                @endif

            </ol>
        </div>

        <hr>
        <h2>FORMATION SUIVIE</h2>
        <table class="table table-hover mb-3">
            <thead>
                <tr>
                    <th>Diplome</th>
                    <th>Filière</th>
                    <th>Année</th>
                    <th>Lieu</th>
                    <th>Mention</th>
                    <th>Serie</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($demande->candidat->formations as $formation)
                    <tr>
                        <td>{{ $formation->diplome->DIPLOME }}</td>
                        @if (empty($formation->filiere))
                            <td>-</td>
                        @else
                            <td>{{ $formation->filiere->FILIERE }}</td>
                        @endif
                        <td>{{ $formation->pivot->ANNEE }}</td>
                        <td>{{ $formation->pivot->LIEU }}</td>
                        <td>{{ $formation->MENTION }}</td>
                        @if (empty($formation->serie))
                            <td>-</td>
                        @else
                            <td>{{ $formation->serie->SERIE }}</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
        <hr>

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
                @if ($demande->candidat->count() > 0)
                    @foreach ($demande->candidat->langues as $langues)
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
        <hr>

    </div>




@endsection

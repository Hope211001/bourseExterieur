@extends('base.base')
@section('title')
    <span class="dashbord">FORMATION SUIVIE</span>
@endsection

@section('content')
    <div class="row">
        <h2>FICHE JAUNE</h2>
        <hr>
        <p>Matricule : {{ $demande->matricule}}</p>
        <p>Nom : {{ $demande->candidat->NOM }}</p>
        <p>Prénom : {{ $demande->candidat->PRENOM }}</p>
        <p>Sexe : {{ $demande->candidat->SEXE }}</p>
        <hr>

    </div>
    <div class="table-responsive" style="max-height: 70vh; overflow-x: auto; overflow-y: auto;">

        <table class="table table-hover mb-3">
            <thead>
                <tr>
                    <th>Diplome</th>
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
    </div>
    <div class="m-3">
        <button class="btn btn-primary" onclick="window.history.back()">Précédent <i class="fas fa-arrow-right"></i></button>
    </div>
@endsection

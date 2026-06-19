@extends('base.base')
@section('title')
    <h5 class="dashbord" style="color: #9575CD;">ARCHIVE POUR LE FICHE JAUNE<img
            src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt="" style="width: 30px; height:30px;">
    </h5>
@endsection
@section('search')
    <div class="container">
        <div class="row mb-3">
            <div class="col">
                <form action="{{ route('bachelier.archive') }}" method="GET">
                    @csrf
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm border border-secondary "
                            placeholder="Recherche par matricule..." name="search">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>

            <div class="col">
                <a class="btn btn-primary" href="{{ route('bachelier.archive') }}"> <i class="fas fa-redo"></i>
                    Actualiser</a>
            </div>

        </div>
    </div>
@endsection

@section('content')
    <div class="small table-responsive" style="max-height: 62vh; overflow-x: auto; overflow-y: auto;">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>
                        <a
                            href="{{ route('bachelier.archive', array_merge(request()->all(), ['sort' => 'id', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) }}">
                            N°
                            @if ($sort == 'id')
                                @if ($direction == 'asc')
                                    <i class="fas fa-sort-up"></i>
                                @else
                                    <i class="fas fa-sort-down"></i>
                                @endif
                            @endif
                        </a>
                    </th>
                    <th scope="col">Crée le</th>
                    <th scope="col">âge</th>
                    <th scope="col">Nom et prénom</th>
                    <th scope="col">Sexe</th>
                    <th scope="col">Région</th>
                    <th scope="col">Série</th>
                    <th scope="col">Mention</th>
                    <th scope="col">Année bacc</th>
                    <th scope="col">Moyenne</th>
                </tr>
            </thead>
            <tbody>
                @if ($demandes->isEmpty())
                    <tr>
                        <td colspan="12">Aucun candidat trouvé.</td>
                    </tr>
                @else
                    @foreach ($demandes as $item)
                        <tr>
                            <td>{{ $item->matricule }}</td>
                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                            <td>{{ $item->candidat->AGE }} ans</td>
                            <td>{{ $item->candidat->NOM }} {{ $item->candidat->PRENOM }}</td>
                            <td>{{ $item->candidat->SEXE }}</td>
                            <td>{{ $item->candidat->province->PROVINCE }}</td>
                            @if ($item->candidat->relationLoaded('formations'))
                                @foreach ($item->candidat->formations as $formation)
                                    <td>{{ $formation->serie->SERIE }}</td>
                                    <td>{{ $formation->MENTION }}</td>
                                    <td>{{ $formation->pivot->ANNEE }}</td>
                                    <td>{{ $formation->MG }}</td>
                                @endforeach
                            @endif

                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    <div class="row">
        {{ $demandes->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
    </div>
@endsection

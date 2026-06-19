@extends('base.base')
@section('title')
    <h5 class="dashbord">ARCHIVE POUR LE FICHE ROSE
        <img src="{{ asset('image/icons8_flying_motarboard_60px_1.png') }}" alt="" style="width: 30px; height:30px;">
    </h5>
@endsection
@section('search')
    <div class="container">
        <div class="row mb-3">
            <div class="col">
                <form action="{{ route('universitaire.archive') }}" method="GET">
                    @csrf
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm border border-secondary "
                            placeholder="Recherche par matricule..." name="search">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>

            <div class="col">
                <a class="btn btn-primary" href="{{ route('universitaire.archive') }}"> <i class="fas fa-redo"></i>
                    Actualiser</a>
            </div>

        </div>
    </div>
@endsection

@section('content')
    <div class="small table-responsive" style="max-height:  62vh; overflow-x: auto; overflow-y: auto;">
        <table class="table table-hover" name="table-verification2" id="table-verification2">
            <thead>
                <tr>
                    <th>
                        <a
                            href="{{ route('universitaire.archive', array_merge(request()->all(), ['sort' => 'id', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) }}">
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
                    <th scope="col">Date</th>
                    <th scope="col">Nom et prénom</th>
                    <th scope="col">Sexe</th>
                    <th scope="col">Agé(e)</th>
                    <th scope="col">Région</th>
                    <th scope="col">Diplome</th>
                    <th scope="col">année</th>
                    <th scope="col">Filière</th>
                    <th scope="col">Mention</th>
                </tr>
            </thead>
            <tbody>
                @if ($demandes->isEmpty())
                    <tr>
                        <td colspan="10">Aucun candidat trouvé.</td>
                    </tr>
                @else
                    @foreach ($demandes as $item)
                        <tr>
                            <td>{{ $item->matricule }}</td>
                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                            <td>{{ $item->candidat->NOM }} {{ $item->candidat->PRENOM }}</td>
                            <td>{{ $item->candidat->SEXE }}</td>
                            <td>{{ $item->candidat->AGE }}</td>
                            <td>{{ $item->candidat->province->PROVINCE }}</td>
                            @if ($item->candidat->relationLoaded('formations'))
                                @foreach ($item->candidat->formations as $formation)
                                    <td>{{ $formation->diplome->DIPLOME }}</td>
                                    <td>{{ $formation->pivot->ANNEE }}</td>
                                    <td>{{ $formation->filiere->FILIERE }}</td>
                                    <td>{{ $formation->MENTION }}</td>
                                @endforeach
                            @endif
                        </tr>
                    @endforeach
                @endif

            </tbody>
        </table>
        <div class="row">
            {{ $demandes->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>
    <div class="row">
        {{ $demandes->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
    </div>
@endsection

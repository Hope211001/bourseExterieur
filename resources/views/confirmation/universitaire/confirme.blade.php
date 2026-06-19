@extends('base.base')
@section('title')
    <h5 class="dashbord">LISTE DEMANDE CONFIRMEE: FICHE ROSE
        <img src="{{ asset('image/icons8_flying_motarboard_60px_1.png') }}" alt="" style="width: 30px; height:30px;">
    </h5>
@endsection

@section('search')
    <div class="container mb-5">
        <div class="row mb-3">
            <div class="col-12 col-md-8">
                <form action="{{ route('search.resultat.rose') }}" method="GET">
                    <div class="input-group">
                        @csrf
                        <input type="text" class="form-control form-control-sm border border-secondary"
                            placeholder="Recherche par numéro..." name="search">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Recherche
                        </button>

                        @if (request('search'))
                            <a title="Export en Excel"
                                href="{{ route('search.resultat.rose', array_merge(request()->all(), ['export' => true])) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel"></i>Export Excel
                            </a>
                        @else
                            <a title="Export en Excel"
                                href="{{ route('list.confirmer2', array_merge(request()->all(), ['export' => true])) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        @endif
                        <a class="btn btn-primary" href="{{ route('list.confirmer2') }}">
                            <i class="fas fa-redo"></i> Actualiser
                        </a>
                    </div>
                </form>

            </div>
            <div class="col-12 col-md-4">
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle w-100" type="button" id="dropdownMenuButton1"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Filtrer
                    </button>
                    <ul class="dropdown-menu  p-3 alert alert-dark" aria-labelledby="dropdownMenuButton1">
                        <form action="{{ route('list.confirmer2') }}" method="GET">
                            <div class="col">
                                <label for="bourse" class="form-label "><i class="fas fa-filter"></i>
                                    Pays</label>
                                <select class="form-select form-select-sm" id="bourse" name="bourse">
                                    <option value="">Tout</option>
                                    @foreach ($bourses as $index => $bourse)
                                        <option value="{{ $bourse->id }}"
                                            {{ request('bourse') == $bourse->id ? 'selected' : '' }}>
                                            n° : {{ $index + 1 }}. {{ $bourse->pays->PAYS }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col">
                                <label for="specialite" class="form-label"><i class="fas fa-filter"></i>
                                    Specialite</label>
                                <input type="text" class="form-control form-control-sm" id="specialite" name="specialite"
                                    value="{{ request('specialite') }}">
                            </div>
                            <div class="col">
                                <label for="date_debut" class="form-label"><i class="fas fa-filter"></i> Date de
                                    début :</label>
                                <input type="date" class="form-control form-control-sm" id="date_debut" name="date_debut"
                                    value="{{ request('date_debut') }}">
                            </div>
                            <div class="col">
                                <label for="date_fin" class="form-label"><i class="fas fa-filter"></i> Date de fin
                                    :</label>
                                <input type="date" class="form-control form-control-sm" id="date_fin" name="date_fin"
                                    value="{{ request('date_fin') }}">
                            </div>
                            <div class="col mt-3">
                                <button type="submit" class="btn btn-primary  w-100"><i class="fas fa-search"></i>
                                    Recherche</button>
                            </div>
                        </form>
                    </ul>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('content')
    <div class="small table-responsive" style="max-height: 60vh; overflow-x: auto; overflow-y: auto;">
        <table class="table table-hover" name="table-valid2" id="table-valid2">
            <thead>
                <tr>
                    <th>
                        <a
                            href="{{ route('list.confirmer2', array_merge(request()->all(), ['sort' => 'id', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) }}">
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
                    <th scope="col">Pays</th>
                    <th scope="col">Crée le</th>
                    <th scope="col">Nom et prénom</th>
                    <th scope="col">Sexe</th>
                    <th scope="col">Région</th>
                    <th scope="col">Diplome</th>
                    <th scope="col">Filière</th>
                    <th scope="col">mention</th>
                    <th scope="col">année</th>
                    <th scope="col">Spécialité</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($demandes->isEmpty())
                    <tr>
                        <td colspan="12">Aucun candidat trouvé.</td>
                    </tr>
                @else
                    @foreach ($demandes as $item)
                        @foreach ($item->bourses as $bourses)
                            <tr>
                                <td>{{ $item->matricule }}</td>
                                <td>{{ $bourses->pays->PAYS }}</td>
                                <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                <td>{{ $item->candidat->NOM }} {{ $item->candidat->PRENOM }}</td>
                                <td>{{ $item->candidat->SEXE }}</td>
                                <td>{{ $item->candidat->province->PROVINCE }}</td>
                                @if ($item->candidat->relationLoaded('formations'))
                                    @foreach ($item->candidat->formations as $formation)
                                        <td>{{ $formation->diplome->DIPLOME }}</td>
                                        <td>{{ $formation->filiere->FILIERE }}</td>
                                        <td>{{ $formation->MENTION }}</td>
                                        <td>{{ $formation->pivot->ANNEE }}</td>
                                    @endforeach
                                @endif
                                <td>{{ $bourses->pivot->SPECIALITE }}</td>

                                <td class="d-flex flex-wrap gap-3">
                                    <a href="{{ route('universitaire.formation', ['id' => encrypt($item->id)]) }}"><i
                                            class="fas fa-graduation-cap"></i></a>
                                    <a href="{{ route('universitaire.piece', ['id' => encrypt($item->id)]) }}"><i
                                            class="fas fa-paperclip"></i></a>
                                    <a href="{{ route('demande2.universitaire.show', ['id' => encrypt($item->id)]) }}"><i
                                            class="fas fa-eye"></i></a>
                                </td>

                            </tr>
                        @endforeach
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    <div class="row mt-3">
        {{ $demandes->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
    </div>
@endsection

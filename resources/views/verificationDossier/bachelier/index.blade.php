@extends('base.base')

@section('title')
    <h5 class="dashboard text-primary">DOSSIER RECU : FICHE JAUNE
        <img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt="icon" class="icon-30">
    </h5>
@endsection

@section('search')
    <div class="container  mb-5">
        <div class="row">
            <div class="col-12 col-md-8">
                <form action="{{ route('search.jaune') }}" method="GET">
                    @csrf
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm border border-primary"
                            placeholder="Numéro..." name="search" id="search" value="{{ request('search') }}">
                        <button title="Rechercher" type="submit" class="btn btn-primary" name="search-button"
                            id="search-button-id">
                            <i class="fas fa-search"></i> Recherche
                        </button>
                        @if (request('search'))
                            <a title="Export en Excel"
                                href="{{ route('search.jaune', array_merge(request()->all(), ['export' => true])) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Export Execl
                            </a>
                        @else
                            <a title="Export en Excel"
                                href="{{ route('verifier.bachelier.index', array_merge(request()->all(), ['export' => true])) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        @endif
                        <a title="Actualiser" class="btn btn-primary" id="refresh-table"
                            href="{{ route('verifier.bachelier.index') }}">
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
                    <ul class="dropdown-menu p-3 alert alert-dark" aria-labelledby="dropdownMenuButton1">
                        <form action="{{ route('verifier.bachelier.index') }}" method="GET">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="verifier" class="form-label"><i class="fas fa-filter"></i> Vérifié</label>
                                    <select class="form-select form-select-sm bg-success text-light" id="verifier"
                                        name="verifier">
                                        <option value="">Veuillez choisir</option>
                                        <option value="oui" {{ request('verifier') === 'oui' ? 'selected' : '' }}>Oui
                                        </option>
                                        <option value="non" {{ request('verifier') === 'non' ? 'selected' : '' }}>Non
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="id" class="form-label"><i class="fas fa-filter"></i> Matricule</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="id" name="id" value="{{ request('id') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="nom" class="form-label"><i class="fas fa-filter"></i> Nom</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="nom" name="nom" value="{{ request('nom') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="age" class="form-label"><i class="fas fa-filter"></i> Âge</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="age" name="age" value="{{ request('age') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="sexe" class="form-label"><i class="fas fa-filter"></i> Sexe</label>
                                    <select class="form-select form-select-sm bg-success text-light bg-success text-light"
                                        name="sexe" id="sexe">
                                        <option value="">Veuillez choisir</option>
                                        <option value="F" {{ request('sexe') == 'F' ? 'selected' : '' }}>Féminin
                                        </option>
                                        <option value="M" {{ request('sexe') == 'M' ? 'selected' : '' }}>Masculin
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="serie" class="form-label"><i class="fas fa-filter"></i> Série</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="serie" name="serie" value="{{ request('serie') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="province" class="form-label"><i class="fas fa-filter"></i>
                                        Province</label>
                                    <select class="form-select form-select-sm bg-success text-light bg-success text-light"
                                        id="province" name="province">
                                        <option value="">Veuillez choisir</option>
                                        @foreach ($provinces as $province)
                                            <option value="{{ $province->id }}"
                                                {{ request()->input('province') == $province->id ? 'selected' : '' }}>
                                                {{ $province->PROVINCE }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 ">
                                    <label for="bacc_annee" class="form-label"><i class="fas fa-filter"></i> Année
                                        bacc</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="bacc_annee" name="bacc_annee" value="{{ request('bacc_annee') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="MG" class="form-label"><i class="fas fa-filter"></i> note</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="MG" name="MG" value="{{ request('MG') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="mention"><i class="fas fa-filter"></i> Mention</label>
                                    <select name="mention" class="form-select form-select-sm bg-success text-light"
                                        id="mention">
                                        <option value="">Veuillez choisir</option>
                                        <option value="TB" {{ request('mention') == 'TB' ? 'selected' : '' }}>Très
                                            bien</option>
                                        <option value="B" {{ request('mention') == 'B' ? 'selected' : '' }}>Bien
                                        </option>
                                        <option value="AB" {{ request('mention') == 'AB' ? 'selected' : '' }}>Assez
                                            bien</option>
                                        <option value="P" {{ request('mention') == 'P' ? 'selected' : '' }}>Passable
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="date_debut" class="form-label"><i class="fas fa-filter"></i> Date de
                                        début :</label>
                                    <input type="date" class="form-control form-control-sm bg-success text-light"
                                        id="date_debut" name="date_debut" value="{{ request('date_debut') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="date_fin" class="form-label"><i class="fas fa-filter"></i> Date de fin
                                        :</label>
                                    <input type="date" class="form-control form-control-sm bg-success text-light"
                                        id="date_fin" name="date_fin" value="{{ request('date_fin') }}">
                                </div>
                                <div class="col-md-12 mt-3 d-grid">
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i>
                                        Rechercher</button>
                                </div>
                            </div>
                        </form>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
        <table class=" table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>
                        <a
                            href="{{ route('verifier.bachelier.index', array_merge(request()->all(), ['sort' => 'id', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) }}">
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
                    <th scope="col">Créé</th>
                    <th scope="col">Nom et prénom</th>
                    <th scope="col">Région</th>
                    <th scope="col">Sexe</th>
                    <th scope="col">Âge</th>
                    <th scope="col">Série</th>
                    <th scope="col">Année</th>
                    <th scope="col">Mention</th>
                    <th scope="col">Moyenne</th>
                    <th scope="col">Vérifié</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($demandes->count() == 0)
                    <tr>
                        <td colspan="12">Aucun candidat trouvé.</td>
                    </tr>
                @else
                    @foreach ($demandes as $item)
                        <tr>
                            <td>{{ $item->matricule }}</td>
                            <td>{{ $item->created_at->format('d-m-y') }}</td>
                            <td>{{ $item->candidat->NOM }} {{ $item->candidat->PRENOM }}</td>
                            <td>{{ $item->candidat->province->PROVINCE }}</td>
                            <td>{{ $item->candidat->SEXE }}</td>
                            <td>{{ $item->candidat->AGE }}</td>
                            @if ($item->candidat->relationLoaded('formations'))
                                @foreach ($item->candidat->formations as $formation)
                                    <td>{{ $formation->serie->SERIE }}</td>
                                    <td>{{ $formation->pivot->ANNEE }}</td>
                                    <td>{{ $formation->MENTION }}</td>
                                    <td>{{ $formation->MG }}</td>
                                @endforeach
                            @endif
                            <td>
                                @if ($item->VERIFICATION)
                                    <span class="badge bg-success"><i class="far fa-check-circle"></i> Oui</span>
                                @else
                                    <span class="badge bg-danger"><i class="far fa-times-circle"></i> Non</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a title="Effectuer la vérification"
                                        href="{{ route('verifier.bachelier.show', ['id' => encrypt($item->id)]) }}">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <a title="Afficher toutes les informations"
                                        href="{{ route('demande.bachelier.show', ['id' => encrypt($item->id)]) }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a title="Formation suivie" href="{{ route('bachelier.formation', ['id' => encrypt($item->id)]) }}"><i
                                            class="fas fa-graduation-cap"></i></a>
                                    <a title="Piece joint" href="{{ route('bachelier.piece', ['id' => encrypt($item->id)]) }}"><i
                                            class="fas fa-paperclip"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    <div class="row mt-3">
        {{ $demandes->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
    </div>
@endsection

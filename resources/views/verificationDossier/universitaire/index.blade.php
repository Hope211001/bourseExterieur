@extends('base.base')

@section('title')
    <h5 class="dashboard">DOSSIER RECU : FICHE ROSE
        <img src="{{ asset('image/icons8_flying_motarboard_60px_1.png') }}" alt="Motarboard Icon" class="icon-30">
    </h5>
@endsection

@section('search')
    <div class="container mb-5">
        <div class="row">
            <div class="col-12 col-md-8">
                <form action="{{ route('search.rose') }}" method="GET">
                    @csrf
                    <div class="input-group ">
                        <input type="text" class="form-control border-secondary" placeholder="Numéro..." name="search"
                            id="search" value="{{ request('search') }}">
                        <button title="Rechercher" type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Recherche
                        </button>
                        @if (request('search'))
                            <a title="Export en Excel"
                                href="{{ route('search.rose', array_merge(request()->all(), ['export' => true])) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        @else
                            <a title="Export en Excel"
                                href="{{ route('verifier.universitaire.index', array_merge(request()->all(), ['export' => true])) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        @endif

                        <a title="Actualiser" href="{{ route('verifier.universitaire.index') }}" class="btn btn-primary">
                            <i class="fas fa-redo"></i>
                            Actualiser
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
                        <form action="{{ route('verifier.universitaire.index') }}" method="GET">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="verifier"><i class="fas fa-filter"></i> Vérifié</label>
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
                                    <label for="id"><i class="fas fa-filter"></i> Matricule</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="id" name="id" value="{{ request('id') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="nom"><i class="fas fa-filter"></i> Nom</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="nom" name="nom" value="{{ request('nom') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="age"><i class="fas fa-filter"></i> Age</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="age" name="age" value="{{ request('age') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="sexe"><i class="fas fa-filter"></i> Sexe</label>
                                    <select class="form-select form-select-sm bg-success text-light" name="sexe"
                                        id="sexe">
                                        <option value="">Veuillez choisir</option>
                                        <option value="F" {{ request('sexe') == 'F' ? 'selected' : '' }}>Féminin
                                        </option>
                                        <option value="M" {{ request('sexe') == 'M' ? 'selected' : '' }}>Masculin
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="province"><i class="fas fa-filter"></i> Province</label>
                                    <select class="form-select form-select-sm bg-success text-light" id="province"
                                        name="province">
                                        <option value="">Veuillez choisir</option>
                                        @foreach ($provinces as $province)
                                            <option value="{{ $province->id }}"
                                                {{ request('province') == $province->id ? 'selected' : '' }}>
                                                {{ $province->PROVINCE }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="diplome"><i class="fas fa-filter"></i> Diplôme</label>
                                    <select class="form-select form-select-sm bg-success text-light" name="diplome"
                                        id="diplome">
                                        <option value="">Veuillez choisir</option>
                                        <option value="L" {{ request('diplome') == 'L' ? 'selected' : '' }}>Licence
                                        </option>
                                        <option value="M" {{ request('diplome') == 'M' ? 'selected' : '' }}>Master
                                        </option>
                                        <option value="M2" {{ request('diplome') == 'M2' ? 'selected' : '' }}>Master II
                                        </option>
                                        <option value="D" {{ request('diplome') == 'D' ? 'selected' : '' }}>Doctorat
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="filiere"><i class="fas fa-filter"></i> Filière</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="filiere" name="filiere" value="{{ request('filiere') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="dip_annee"><i class="fas fa-filter"></i> Année diplôme</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="dip_annee" name="dip_annee" value="{{ request('dip_annee') }}">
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
                                    <label for="date_debut"><i class="fas fa-filter"></i> Date de début</label>
                                    <input type="date" class="form-control form-control-sm bg-success text-light"
                                        id="date_debut" name="date_debut" value="{{ request('date_debut') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="date_fin"><i class="fas fa-filter"></i> Date de fin</label>
                                    <input type="date" class="form-control form-control-sm bg-success text-light"
                                        id="date_fin" name="date_fin" value="{{ request('date_fin') }}">
                                </div>
                            </div>
                            <div class="col-md-12 mt-3 d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Rechercher
                                </button>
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
            <thead>
                <tr>
                    <th>
                        <a
                            href="{{ route('verifier.universitaire.index', array_merge(request()->all(), ['sort' => 'id', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) }}">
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
                    <th scope="col">Crée</th>
                    <th scope="col">Nom et prénom</th>
                    <th scope="col">Sexe</th>
                    <th scope="col">Région</th>
                    <th scope="col">Âge</th>
                    <th scope="col">Diplôme</th>
                    <th scope="col">Année</th>
                    <th scope="col">Filière</th>
                    <th scope="col">Mention</th>
                    <th scope="col">Vérifié</th>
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
                        <tr>
                            <td>{{ $item->matricule }}</td>
                            <td>{{ $item->created_at->format('d-m-y') }}</td>
                            <td>{{ $item->candidat->NOM }} {{ $item->candidat->PRENOM }}</td>
                            <td>{{ $item->candidat->SEXE }}</td>
                            <td>{{ $item->candidat->province->PROVINCE }}</td>
                            <td>{{ $item->candidat->AGE }}</td>
                            @if ($item->candidat->relationLoaded('formations'))
                                @foreach ($item->candidat->formations as $formation)
                                    <td>{{ $formation->diplome->DIPLOME }}</td>
                                    <td>{{ $formation->pivot->ANNEE }}</td>
                                    <td>{{ $formation->filiere->FILIERE }}</td>
                                    <td>{{ $formation->MENTION }}</td>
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
                                    <a href="{{ route('verifier.universitaire.show', ['id' => encrypt($item->id)]) }}"
                                        class="text-primary">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <a href="{{ route('demande.universitaire.show', ['id' => encrypt($item->id)]) }}"
                                        class="text-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a title="Formation suivie"
                                        href="{{ route('bachelier.formation', ['id' => encrypt($item->id)]) }}"><i
                                            class="fas fa-graduation-cap"></i></a>
                                    <a title="Piece joint"
                                        href="{{ route('bachelier.piece', ['id' => encrypt($item->id)]) }}"><i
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

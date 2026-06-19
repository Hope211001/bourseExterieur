@extends('base.base')
@section('title')
    <h5 class="dashbord">DOSSIER VALIDE: FICHE JAUNE
        <img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt="" style="width: 30px; height:30px;">
    </h5>
@endsection

@section('search')
    <div class="container mb-5">
        <div class="row">
            <div class="col-12 col-md-8">
                <form action="{{ route('search.valide.jaune') }}" method="GET">
                    @csrf
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm border border-secondary"
                            placeholder="Numéro..." name="search" id="search" value="{{ request('search') }}">
                        <button title="Rechercher" type="submit" class="btn btn-primary" name="search-button"
                            id="search-button-id">
                            <i class="fas fa-search"></i> Recherche
                        </button>
                        @if (request('search'))
                            <a title="Export en Excel"
                                href="{{ route('search.valide.jaune', array_merge(request()->all(), ['export' => true])) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        @else
                            <a title="Export en Excel"
                                href="{{ route('valider.bachelier.index', array_merge(request()->all(), ['export' => true])) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        @endif
                        <a title="Actualiser" class="btn btn-primary" id="refresh-table"
                            href="{{ route('valider.bachelier.index') }}">
                            <i class="fas fa-redo"></i>
                            Actuarliser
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
                        <form action="{{ route('valider.bachelier.index') }}" method="GET">
                            @csrf
                            <div class="row">

                                <div class="col-md-6">
                                    <label for="date_debut" class="form-label "><i class="fas fa-filter"></i> Date de
                                        début :</label>
                                    <input type="date" class="form-control form-control-sm bg-success text-light"
                                        id="date_debut" name="date_debut" value="{{ request('date_debut') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="date_fin" class="form-label "><i class="fas fa-filter"></i> Date de fin
                                        :</label>
                                    <input type="date" class="form-control form-control-sm bg-success text-light"
                                        id="date_fin" name="date_fin" value="{{ request('date_fin') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="pays_id" class="form-label "><i class="fas fa-filter"></i> Pays</label>
                                    <select class="form-select form-select-sm bg-success text-light" id="pays_id"
                                        name="pays_id">
                                        <option value="">Veuillez choisir</option>
                                        @foreach ($pays as $pays)
                                            <option value="{{ $pays->id }}"
                                                {{ request('pays_id') == $pays->id ? 'selected' : '' }}>
                                                {{ $pays->PAYS }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="specialite" class="form-label "><i class="fas fa-filter"></i>
                                        Specialite</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="specialite" name="specialite" value="{{ request('specialite') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="serie" class="form-label"><i class="fas fa-filter"></i> Série</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="serie" name="serie" value="{{ request('serie') }}">
                                </div>
                                <div class="col-md-6 ">
                                    <label for="bacc_annee" class="form-label "><i class="fas fa-filter"></i> Année
                                        bacc</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="bacc_annee" name="bacc_annee" value="{{ request('bacc_annee') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="MG" class="form-label "><i class="fas fa-filter"></i> note</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="MG" name="MG" value="{{ request('MG') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="mention" class="form-label "><i class="fas fa-filter"></i>
                                        Mention</label>
                                    <select name="mention" class="form-select form-select-sm bg-success text-light"
                                        id="mention">
                                        <option value="">Veuillez choisir</option>
                                        <option value="TB" {{ request('mention') == 'TB' ? 'selected' : '' }}>Très
                                            bien
                                        </option>
                                        <option value="B" {{ request('mention') == 'B' ? 'selected' : '' }}>Bien
                                        </option>
                                        <option value="AB" {{ request('mention') == 'AB' ? 'selected' : '' }}>Assez
                                            bien
                                        </option>
                                        <option value="P" {{ request('mention') == 'P' ? 'selected' : '' }}>Passable
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="province" class="form-label "><i class="fas fa-filter"></i>
                                        Province</label>
                                    <select class="form-select form-select-sm bg-success text-light" id="province"
                                        name="province">
                                        <option value="">Veuillez choisir</option>
                                        @foreach ($provinces as $province)
                                            <option value="{{ $province->id }}"
                                                {{ request()->input('province') == $province->id ? 'selected' : '' }}>
                                                {{ $province->PROVINCE }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="nom" class="form-label "><i class="fas fa-filter"></i> Nom</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="nom" name="nom" value="{{ request('nom') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="age" class="form-label "><i class="fas fa-filter"></i> Âge</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light"
                                        id="age" name="age" value="{{ request('age') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="sexe" class="form-label "><i class="fas fa-filter"></i> Sexe</label>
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
                                    <label for="valider" class="form-label "><i class="fas fa-filter"></i>
                                        Validé</label>
                                    <select class="form-select form-select-sm bg-success text-light" id="valider"
                                        name="valider">
                                        <option value="">Veuillez choisir</option>
                                        <option value="oui" {{ request('valider') === 'oui' ? 'selected' : '' }}>Oui
                                        </option>
                                        <option value="non" {{ request('valider') === 'non' ? 'selected' : '' }}>Non
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="date_fin" class="form-label "><i class="fas fa-filter"></i>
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
        <table class="small table table-hover">
            <thead class="table-dark">
                <tr>
                    <th scope="col">Pays</th>
                    <th scope="col">Spécialité</th>
                    <th scope="col">Crée</th>
                    <th>
                        <a
                            href="{{ route('valider.bachelier.index', array_merge(request()->all(), ['sort' => 'demande_id', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) }}">
                            N°
                            @if ($sort == 'demande_id')
                                @if ($direction == 'asc')
                                    <i class="fas fa-sort-up"></i>
                                @else
                                    <i class="fas fa-sort-down"></i>
                                @endif
                            @endif
                        </a>
                    </th>
                    <th scope="col">Nom et prénom</th>
                    <th scope="col">Sexe</th>
                    <th scope="col">Age</th>
                    <th scope="col">Région</th>
                    <th scope="col">Série</th>
                    <th scope="col">Mention</th>
                    <th scope="col">Année</th>
                    <th scope="col">Moyenne</th>
                    <th scope="col">Valider</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($contenirs->count() == 0)
                    <tr>
                        <td colspan="14">Aucun candidat trouvé.</td>
                    </tr>
                @else
                    @foreach ($contenirs as $item)
                        <tr>
                            <td>{{ $item->bourse->pays->PAYS }}</td>
                            <td>{{ $item->SPECIALITE }}</td>
                            <td>{{ $item->demande->created_at->format('d-m-y') }}</td>
                            <td>{{ $item->demande->matricule }}</td>
                            <td>{{ $item->demande->candidat->NOM }} {{ $item->demande->candidat->PRENOM }}</td>
                            <td>{{ $item->demande->candidat->SEXE }}</td>
                            <td>{{ $item->demande->candidat->AGE }}</td>
                            <td>{{ $item->demande->candidat->province->PROVINCE }}</td>
                            @if ($item->demande->candidat->relationLoaded('formations'))
                                @foreach ($item->demande->candidat->formations as $formation)
                                    <td>{{ $formation->serie->SERIE }}</td>
                                    <td>{{ $formation->MENTION }}</td>
                                    <td>{{ $formation->pivot->ANNEE }}</td>
                                    <td>{{ $formation->MG }}</td>
                                @endforeach
                            @endif
                            <td>
                                @if ($item->CONFIRMER)
                                    <span class="badge bg-success"><i class="far fa-check-circle"></i> oui</span>
                                @else
                                    <span class="badge bg-danger"><i class="far fa-times-circle"></i> non</span>
                                @endif
                            </td>
                            <td class="d-flex flex-wrap gap-2">
                                <a
                                    href="{{ route('valider.bachelier.show', ['id' => encrypt($item->demande_id), 'id2' => encrypt($item->bourse_id)]) }}"><i
                                        class="fas fa-check"></i></a>
                                <a href="{{ route('bachelier.formation', ['id' => encrypt($item->demande_id)]) }}"><i
                                        class="fas fa-graduation-cap"></i></a>
                                <a href="{{ route('bachelier.piece', ['id' => encrypt($item->demande_id)]) }}"><i
                                        class="fas fa-paperclip"></i></a>
                                <a href="{{ route('demande2.bachelier.show', ['id' => encrypt($item->demande_id)]) }}"><i
                                        class="fas fa-eye"></i></a>

                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $contenirs->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
    </div>
@endsection

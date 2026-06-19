@extends('base.base')
@section('title')
    <h5 class="dashbord">COMMISSION: FICHE ROSE
        <img src="{{ asset('image/icons8_flying_motarboard_60px_1.png') }}" alt="" style="width: 30px; height:30px;">
    </h5>
@endsection

@section('search')
    <div class="container mb-5">
        <div class="row">
            <div class="col-12 col-md-8">
                <form action="{{ route('search.confirme.rose') }}" method="GET">
                    @csrf
                    <div class="input-group ">
                        <input type="text" class="form-control border-secondary" placeholder="Numéro..." name="search"
                            id="search" value="{{ request('search') }}">
                        <button title="Rechercher" type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Recherche
                        </button>
                        @if (request('search'))
                            <a title="Export en Excel"
                                href="{{ route('search.confirme.rose', array_merge(request()->all(), ['export' => true])) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        @else
                            <a title="Export en Excel"
                                href="{{ route('confirmer.universitaire.index', array_merge(request()->all(), ['export' => true])) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        @endif

                        <a title="Actualiser" href="{{ route('confirmer.universitaire.index') }}" class="btn btn-primary">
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
                        <form action="{{ route('confirmer.universitaire.index') }}" method="GET">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="commission"><i class="fas fa-filter"></i> Confirmé</label>
                                    <select class="form-select form-select-sm bg-success text-light" id="commission" name="commission">
                                          <option value="">Veuillez choisir</option>
                                        <option value="oui" {{ request('commission') === 'oui' ? 'selected' : '' }}>Oui
                                        </option>
                                        <option value="non" {{ request('commission') === 'non' ? 'selected' : '' }}>Non
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="bourse" class="form-label text-secondary bold"><i
                                            class="fas fa-filter"></i> Bourse</label>
                                    <select class="form-select form-select-sm bg-success text-light" id="bourse" name="bourse">
                                          <option value="">Veuillez choisir</option>
                                        @foreach ($bourses as $index => $bourse)
                                            <option value="{{ $bourse->id }}"
                                                {{ request('bourse') == $bourse->id ? 'selected' : '' }}>
                                                n° : {{ $index + 1 }}. {{ $bourse->pays->PAYS }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="specialite" class="form-label text-secondary bold"><i
                                            class="fas fa-filter"></i> Specialite</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light" id="specialite"
                                        name="specialite" value="{{ request('specialite') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="id"><i class="fas fa-filter"></i> Matricule</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light" id="id" name="id"
                                        value="{{ request('id') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="nom"><i class="fas fa-filter"></i> Nom</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light" id="nom" name="nom"
                                        value="{{ request('nom') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="age"><i class="fas fa-filter"></i> Age</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light" id="age" name="age"
                                        value="{{ request('age') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="sexe"><i class="fas fa-filter"></i> Sexe</label>
                                    <select class="form-select form-select-sm bg-success text-light" name="sexe" id="sexe">
                                          <option value="">Veuillez choisir</option>
                                        <option value="F" {{ request('sexe') == 'F' ? 'selected' : '' }}>Féminin
                                        </option>
                                        <option value="M" {{ request('sexe') == 'M' ? 'selected' : '' }}>Masculin
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="province"><i class="fas fa-filter"></i> Province</label>
                                    <select class="form-select form-select-sm bg-success text-light" id="province" name="province">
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
                                    <select class="form-select form-select-sm bg-success text-light" name="diplome" id="diplome">
                                          <option value="">Veuillez choisir</option>
                                        <option value="L" {{ request('diplome') == 'L' ? 'selected' : '' }}>Licence
                                        </option>
                                        <option value="M" {{ request('diplome') == 'M' ? 'selected' : '' }}>Master
                                        </option>
                                        <option value="D" {{ request('diplome') == 'D' ? 'selected' : '' }}>Doctorat
                                        </option>
                                        <option value="M2" {{ request('diplome') == 'M2' ? 'selected' : '' }}>Master II
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="filiere"><i class="fas fa-filter"></i> Filière</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light" id="filiere"
                                        name="filiere" value="{{ request('filiere') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="dip_annee"><i class="fas fa-filter"></i> Année diplôme</label>
                                    <input type="text" class="form-control form-control-sm bg-success text-light" id="dip_annee"
                                        name="dip_annee" value="{{ request('dip_annee') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="mention"><i class="fas fa-filter"></i> Mention</label>
                                    <select name="mention" class="form-select form-select-sm bg-success text-light" id="mention">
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
                                    <input type="date" class="form-control form-control-sm bg-success text-light" id="date_debut"
                                        name="date_debut" value="{{ request('date_debut') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="date_fin"><i class="fas fa-filter"></i> Date de fin</label>
                                    <input type="date" class="form-control form-control-sm bg-success text-light" id="date_fin"
                                        name="date_fin" value="{{ request('date_fin') }}">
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
        <table class="small table table-hover">
            <thead>
                <tr>
                    <th>
                        <a
                            href="{{ route('confirmer.universitaire.index', array_merge(request()->all(), ['sort' => 'id', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) }}">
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
                    <th scope="col">Confirmer</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($demandes->isEmpty())
                    <tr>
                        <td colspan="14">Aucun candidat trouvé.</td>
                    </tr>
                @else
                    @foreach ($demandes as $item)
                        @foreach ($item->bourses as $bourses)
                            <tr>
                                <td>{{ $item->matricule }}</td>
                                <td>{{ $bourses->pays->PAYS }}</td>
                                <td>{{ $item->created_at->format('d-m-y') }}</td>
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
                                <td>
                                    @if ($item->COMMISSION)
                                        <span class="badge bg-success"><i class="far fa-check-circle"></i> oui</span>
                                    @else
                                        <span class="badge bg-danger"><i class="far fa-times-circle"></i> non</span>
                                    @endif
                                </td>


                                <td class="d-flex flex-wrap gap-3">
                                    <a href="{{ route('confirmer.universitaire.show', ['id' => encrypt($item->id)]) }}"><i
                                            class="fas fa-check"></i></a>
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

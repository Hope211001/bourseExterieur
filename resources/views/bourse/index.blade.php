@extends('base.base')
@section('title')
    <h5 class="dashbord">LISTE OFFRE DE BOURSE<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt=""
            style="width: 30px; height:30px;">
    </h5>
@endsection
@section('search')
    <div class="container  mb-5">
        <div class="row">
            <div class="col-12 col-md-8">
                <form action="{{ route('bourse.search') }}" method="GET">
                    @csrf
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm border border-primary"
                            placeholder="Numéro..." name="search" id="search" value="{{ request('search') }}">
                        <button title="Rechercher" type="submit" class="btn btn-primary btn-sm" name="search-button"
                            id="search-button-id">
                            <i class="fas fa-search"></i> Recherche
                        </button>
                        @if (request('search'))
                            <a title="Export en Excel"
                                href="{{ route('bourse.search', array_merge(request()->all(), ['export' => true])) }}"
                                class="btn btn-success btn-sm">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        @else
                            <a title="Export en Excel"
                                href="{{ route('bourse.index', array_merge(request()->all(), ['export' => true])) }}"
                                class="btn btn-success btn-sm">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        @endif

                        <a title="Nouvelle" class="btn btn-primary btn-sm" href="{{ route('bourse.new') }}">
                            <i class="fas fa-plus"></i> Nouvelle
                        </a>
                        <a title="Corbeille" class="btn btn-danger btn-sm" href="{{ route('bourse.archive') }}">
                            <i class="fas fa-trash"></i> Archives
                        </a>
                        <a title="Actualiser" class="btn btn-primary btn-sm" href="{{ route('bourse.index') }}">
                            <i class="fas fa-redo"></i> Actuliser
                        </a>
                    </div>
                </form>
            </div>
            <div class="col-12 col-md-4">
                <div class="dropdown">
                    <button class="btn btn-primary btn-sm dropdown-toggle w-100" type="button" id="dropdownMenuButton1"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Filtrer
                    </button>
                    <ul class="dropdown-menu p-3 alert alert-dark" aria-labelledby="dropdownMenuButton1">
                        <form action="{{ route('bourse.index') }}" method="GET">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="id" class="form-label"><i class="fas fa-filter"></i> Numéro
                                        bourse</label>
                                    <input type="text" class="form-control form-control-sm" id="id" name="id"
                                        value="{{ request('id') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="type" class="form-label"><i class="fas fa-filter"></i> type</label>
                                    <select class="form-select form-select-sm" name="type" id="type">
                                        <option value="">Veuillez Choisir</option>
                                        <option value="rose" {{ request('type') == 'rose' ? 'selected' : '' }}>Rose
                                        </option>
                                        <option value="jaune" {{ request('type') == 'jaune' ? 'selected' : '' }}>Jaune
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="pays" class="form-label"><i class="fas fa-filter"></i>
                                        Pays</label>
                                    <select class="form-select form-select-sm" id="pays" name="pays">
                                        <option value="">Veuillez choisir</option>
                                        @foreach ($listPays as $pays)
                                            <option value="{{ $pays->id }}"
                                                {{ request()->input('pays') == $pays->id ? 'selected' : '' }}>
                                                {{ $pays->PAYS }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 ">
                                    <label for="diplome" class="form-label"><i class="fas fa-filter"></i> diplôme</label>
                                    <input type="text" class="form-control form-control-sm" id="diplome" name="diplome"
                                        value="{{ request('diplome') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="filiere" class="form-label"><i class="fas fa-filter"></i> filière</label>
                                    <input type="text" class="form-control form-control-sm" id="filiere" name="filiere"
                                        value="{{ request('filiere') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="age" class="form-label"><i class="fas fa-filter"></i> Âge</label>
                                    <input type="text" class="form-control form-control-sm" id="age"
                                        name="age" value="{{ request('age') }}">
                                </div>

                                <div class="col-md-6">
                                    <label for="date_debut" class="form-label"><i class="fas fa-filter"></i> Date de
                                        début :</label>
                                    <input type="date" class="form-control form-control-sm" id="date_debut"
                                        name="date_debut" value="{{ request('date_debut') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="date_fin" class="form-label"><i class="fas fa-filter"></i> Date de fin
                                        :</label>
                                    <input type="date" class="form-control form-control-sm" id="date_fin"
                                        name="date_fin" value="{{ request('date_fin') }}">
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
    <div class="small table-responsive" style="max-height: 60vh; overflow-x: auto; overflow-y: auto;">

        <table class="table table-responsive table-hover">
            <thead>
                <tr>
                    <th>
                        <a
                            href="{{ route('bourse.index', array_merge(request()->all(), ['sort' => 'id', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) }}">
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
                    <th scope="col">pays</th>
                    <th scope="col">fiche</th>
                    <th scope="col">action</th>
                </tr>
            </thead>
            <tbody id="pays-table-body">
                @if ($bourses->isEmpty())
                    <tr>
                        <td colspan="7">Aucun pays trouvé.</td>
                    </tr>
                @else
                    @foreach ($bourses as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->created_at->format('d/m/Y') }}</td>
                            <td>{{ $item->pays->PAYS }}</td>
                            <td>
                                @if ($item->FICHE)
                                    <span class="small badge text-light bg-pink-500"><i class="far fa-file"></i>
                                        rose</span>
                                @else
                                    <span class="small badge text-light bg-yellow-500"><i class="far fa-file"></i>
                                        jaune</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('bourse.destroy', ['id' => encrypt($item->id)]) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <div class="d-flex flex-wrap gap-2">
                                        <a title="Modifier" class="btn btn-sm"
                                            href="{{ route('bourse.show', ['id' => encrypt($item->id)]) }}"><i
                                                class="fas fa-edit text-primary"></i></a>
                                        <a title="Voir plus d'information " class="btn btn-sm"
                                            href="{{ route('bourse.detail', ['id' => encrypt($item->id)]) }}"><i
                                                class="fas fa-eye text-primary"></i></a>
                                        <button title="Supprimer" type="button" class="btn btn-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalBourseSupprimer">
                                            <i class="fas fa-trash text-primary"></i>
                                        </button>

                                    </div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="modalBourseSupprimer" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">

                                                    <h5 class="modal-title text-primary" id="exampleModalLabel">
                                                        SUPPRESSION DE
                                                        BOURSE</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body " id="textQuestion">
                                                    Voulez-vous supprimer cette bourse?
                                                </div>
                                                <div class="modal-footer" id="btn-oui-non">

                                                    <button class="btn btn-primary" type="submit"><i
                                                            class="fas fa-check"></i> Oui</button>
                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                                                        id="btn-ferme-modal"><i class="far fa-window-close"></i>
                                                        Non</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </form>
                            </td>
                        </tr>
                    @endforeach
                @endif

            </tbody>
        </table>
    </div>
    <div class="row mt-3">
        {{ $bourses->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
    </div>

@endsection

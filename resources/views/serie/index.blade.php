@extends('base.base')

@section('title')
    <h5 class="dashbord">LISTE DES SÉRIES <img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt=""
            style="width: 30px; height:30px;"></h5>
@endsection

@section('search')
    <form action="{{ route('serie.index') }}" method="GET" class="mb-3">
        @csrf
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Recherche..." value="{{ request('search') }}"
                name="search" id="search">
            <button type="submit" class="btn btn-primary "><i class="fas fa-search"></i> Rechercher</button>
            <a class="btn btn-success " href="{{ route('serie.index') }}"><i class="fas fa-redo-alt"></i>
                Réinitialiser</a>
            <a class="btn btn-primary " href="{{ route('serie.new') }}"><i class="fas fa-plus"></i> Nouvelle série</a>
            <a href="{{ route('serie.index', array_merge(request()->all(), ['export' => 'excel'])) }}"
                class="btn btn-success" title="Exporter en Excel"><i class="fas fa-file-excel"></i> Excel</a>
            <a class="btn btn-danger " href="{{ route('serie.archive') }}"><i class="fas fa-trash"></i> Archives</a>
        </div>
    </form>
@endsection

@section('content')
    <div class="table-responsive" style="max-height: 60vh; overflow-x: auto;">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>
                        <a
                            href="{{ route('serie.index', array_merge(request()->all(), ['sort' => 'id', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) }}">
                            ID
                            @if ($sort == 'id')
                                @if ($direction == 'asc')
                                    <i class="fas fa-sort-up"></i>
                                @else
                                    <i class="fas fa-sort-down"></i>
                                @endif
                            @endif
                        </a>
                    </th>
                    <th scope="col">Série</th>
                    <th scope="col">Type</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="serie-table-body">
                @forelse ($series as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->SERIE }}</td>
                        <td>{{ $item->TYPE }}</td>
                        <td>
                            <div class="d-flex">
                                <form action="{{ route('serie.destroy', ['id' => encrypt($item->id)]) }}" method="POST"
                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette série ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Supprimer" class="border border-none"><i
                                            class="fas fa-trash-alt text-primary"></i></button>
                                </form>
                                <a href="{{ route('serie.show', ['id' => encrypt($item->id)]) }}" title="Modifier"><i
                                        class="fas fa-edit text-primary"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Aucune série trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $series->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
    </div>
@endsection

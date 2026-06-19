@extends('base.base')

@section('title', 'Liste des Pays')

@section('search')
    <form action="{{ route('pays.index') }}" method="GET" class="mb-3">
        @csrf
        <div class="input-group">
            <input type="text" class="form-control " placeholder="Recherche..." name="search" value="{{ request('search') }}"
                id="search">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Rechercher</button>
            <a class="btn btn-success ml-2" href="{{ route('pays.index') }}"><i class="fas fa-redo-alt"></i>
                Réinitialiser</a>
            <a class="btn btn-primary ml-2" href="{{ route('pays.new') }}"><i class="fas fa-plus"></i> Nouveau
                Pays</a>
            <a href="{{ route('pays.index', array_merge(request()->all(), ['export' => true])) }}"
                class="btn btn-success ml-2" title="Exporter en Excel"><i class="fas fa-file-excel"> </i>Export Excel</a>
            <a class="btn btn-danger ml-2" href="{{ route('pays.archive') }}"><i class="fas fa-trash"></i>
                Archives</a>
        </div>
    </form>
@endsection

@section('content')
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="thead-light">
                <tr>
                    <th>
                        <a
                            href="{{ route('pays.index', array_merge(request()->all(), ['sort' => 'id', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) }}">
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
                    <th scope="col">Pays</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pays as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->PAYS }}</td>
                        <td>
                            <div class="btn-group" role="group" aria-label="Actions">
                                <form action="{{ route('pays.destroy', ['id' => encrypt($item->id)]) }}" method="POST"
                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce pays ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="Modifier" type="submit" title="Supprimer" class="border border-none"><i
                                            class="fas fa-trash-alt text-primary"></i></button>
                                </form>
                                <a href="{{ route('pays.show', ['id' => encrypt($item->id)]) }}" class="m-1"
                                    title="Modifier"><i class="fas fa-edit text-primary"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Aucun pays trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="m-3">
        {{ $pays->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
    </div>
@endsection

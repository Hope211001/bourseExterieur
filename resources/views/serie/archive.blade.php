@extends('base.base')

@section('title')
    <h5 class="dashbord">LISTE DES SÉRIES <img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt=""
            style="width: 30px; height:30px;"></h5>
@endsection

@section('search')
    <form action="{{ route('serie.search') }}" method="GET" class="mb-3">
        <div class="input-group">
            <button type="submit" class="btn btn-success text-white"><i class="fas fa-search"></i> Rechercher</button>
            <a href="{{ route('serie.index') }}" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Précédent</a>
            <button type="button" class="btn btn-success text-white" id="refresh-table"><i class="fas fa-redo-alt"></i> Actualiser</button>
        </div>
    </form>
@endsection

@section('content')
    <div class="table-responsive" style="max-height: 60vh; overflow-x: auto; overflow-y: auto;">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">ID</th>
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
                            <form action="{{ route('serie.restaurer', ['id' => encrypt($item->id)]) }}" method="GET"
                                onsubmit="return confirm('Êtes-vous sûr de vouloir restaurer cette série ?');">
                                @csrf
                                <button type="submit" class="btn btn-link text-success"><i class="fas fa-trash-restore"></i> Restaurer</button>
                            </form>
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
@endsection

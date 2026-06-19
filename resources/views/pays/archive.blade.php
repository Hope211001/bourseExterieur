@extends('base.base')

@section('title', 'Liste des Pays')

@section('search')
    <div class="input-group">
        <a href="{{ route('pays.index') }}" class="btn btn-success text-white"><i class="fas fa-redo-alt"></i> Actualiser</a>
        <a href="{{ route('pays.new') }}" class="btn btn-primary ml-2"><i class="fas fa-plus"></i> Nouveau</a>
        <a href="{{ route('pays.index') }}" class="btn btn-success ml-2"><i class="fas fa-arrow-left"></i> Précédent</a>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="card-title mb-0">Liste des Pays <img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}"
                    alt="" style="width: 30px; height: 30px;"></h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Pays</th>
                            <th scope="col">Restaurer</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pays as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->PAYS }}</td>
                                <td>
                                    <form action="{{ route('pays.restaurer', ['id' => encrypt($item->id)]) }}"
                                        method="GET"
                                        onsubmit="return confirm('Êtes-vous sûr de vouloir restaurer ce pays ?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary" title="Restaurer"><i
                                                class="fas fa-trash-restore"></i></button>
                                    </form>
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
        </div>
        <div class="card-footer">
            {{ $pays->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>
@endsection

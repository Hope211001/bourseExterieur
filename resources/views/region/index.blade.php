@extends('base.base')
@section('title')
    <h5 class="dashbord">LISTE REGION<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt=""
            style="width: 30px; height:30px;">
    </h5>
@endsection
@section('search')
    <form action="{{ route('region.index') }} " method="GET">
        <div class="input-group mb-3">
            <input type="text" class="form-control" placeholder="recherche..." name="search"
                value="{{ request('search') }}" id="search">
            <button type="submit" class="btn btn-primary " type="button"><i class="fas fa-search"></i> Recherche</button>
            <a class="btn btn-success text-white" href="{{ route('region.index') }}"><i class="fas fa-redo-alt"></i>
                Actualiser</a>
            <a class="btn btn-primary" href="{{ route('region.new') }}"><i class="fas fa-plus"></i>
                Nouveau</a>
            <a title="Export en Excel" href="{{ route('region.index', array_merge(request()->all(), ['export' => true])) }}"
                class="btn btn-success">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
            <a class="btn btn-danger " href="{{ route('region.archive') }}"><i class="fas fa-trash"></i>
                Archives</a>
        </div>
    </form>
@endsection
@section('content')
    <div class="table-responsive" style="max-height: 60vh; overflow-x: auto; overflow-y: auto;">

        <table class="table table-responsive table-hover">
            <thead>
                <tr>
                    <th>
                        <a
                            href="{{ route('region.index', array_merge(request()->all(), ['sort' => 'id', 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) }}">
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
                    <th scope="col">province</th>
                    <th scope="col">action</th>
                </tr>
            </thead>
            <tbody id="region-table-body">
                @if ($regions->isEmpty())
                    <tr>
                        <td colspan="3">Aucun région trouvé.</td>
                    </tr>
                @else
                    @foreach ($regions as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->PROVINCE }}</td>
                            <td>
                                <form action="{{ route('region.destroy', ['id' => encrypt($item->id)]) }}" method="POST"
                                    onsubmit="return confirm('Etes-vous sur de vouloir supprimer ce pays?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-primary border border-none"><i
                                            class="fas fa-trash-alt"></i></button>
                                    <a href="{{ route('region.show', ['id' => encrypt($item->id)]) }}"><i
                                            class="fas fa-edit text-primary"></i></a>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @endif

            </tbody>

        </table>
    </div>
    <div class="m-3">
        {{ $regions->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
    </div>
@endsection

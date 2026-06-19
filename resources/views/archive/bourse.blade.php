@extends('base.base')
@section('title')
    <h5 class="dashbord">ARCHIEVE DES OFFRES DES BOURSES<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}"
            alt="" style="width: 30px; height:30px;">
    </h5>
@endsection
@section('search')
    <form action="{{ route('bourse.search') }}" method="GET">
        <div class="input-group mb-3">
            <button class="btn btn-success text-white" type="button" id="refresh-table"><i class="fas fa-redo-alt"></i>
                Actualiser</button>
            <a class="btn btn-primary" href="{{ route('bourse.new') }}"><i class="fas fa-plus"></i>
                Nouveau</a>
            <a class="btn btn-success " type="button" href="{{ route('bourse.index') }}"><i class="fas fa-arrow-right"></i>
                précedent</a>
        </div>
    </form>
@endsection
@section('content')
    <div class="small table-responsive" style="max-height: 60vh; overflow-x: auto; overflow-y: auto;">

        <table class="table table-responsive table-hover">
            <thead>
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">pays</th>
                    <th scope="col">fiche</th>
                    <th scope="col">Diplome</th>
                    <th scope="col">age</th>
                    <th scope="col">action</th>
                </tr>
            </thead>
            <tbody id="pays-table-body">
                @if ($bourses->isEmpty())
                    <tr>
                        <td colspan="6">Aucun pays trouvé.</td>
                    </tr>
                @else
                    @foreach ($bourses as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->pays->PAYS }}</td>
                            <td>
                                @if ($item->FICHE)
                                    <span class="small badge text-light bg-pink-500"><i class="fas fa-check"></i>
                                        rose</span>
                                @else
                                    <span class="small badge text-light bg-yellow-500"><i class="far fa-times-circle"></i>
                                        jaune</span>
                                @endif
                            </td>
                            <td>{{ $item->DIPLOME }}</td>
                            <td>{{ $item->AGE }}</td>
                            <td>
                                <form action="{{ route('bourse.restaurer', ['id' => encrypt($item->id)]) }}" method="GET"
                                    onsubmit="return confirm('Etes-vous sur de vouloir restaurer cette bourse?');">
                                    @csrf
                                    <button type="submit" class="text-primary border border-none"><i
                                            class="fas fa-trash-restore"></i></button>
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

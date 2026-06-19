@extends('base.base')
@section('title')
    <span class="dashbord">List candidat bachelier</span>
@endsection
@section('search')
    <form action="{{ route('candidat.search') }} "method="GET">
        <div class="input-group mb-3 mt-3 ">
            <input type="text" class="form-control border border-secondary" placeholder="recherche..."
                name="recherche_candidat">
            <button type="submit" class="btn btn-primary btn-sm" type="button"><i class="fas fa-search"></i>
                Recherche</button>
            <a class="btn btn-success btn-sm" type="button" href="{{ route('candidat.index') }}"><i
                    class="fas fa-redo-alt"></i> Actualiser</a>
            <a class="btn btn-warning  btn-sm" type="button" href=""><i class="fas fa-plus"></i> Nouveau</a>

        </div>
    </form>
@endsection
@section('content')
    <div class="table-responsive" style="max-height: 70vh; overflow-x: auto; overflow-y: auto;">

        <table class="table table-responsive table-bordered border-secondary">
            <thead>
                <tr>
                    <th scope="col">Candidat n°</th>
                    <th scope="col">nom</th>
                    <th scope="col">prenom</th>
                    <th scope="col">email</th>
                    <th scope="col">region</th>
                    <th scope="col">admis</th>
                    <th scope="col">actions</th>
                </tr>
            </thead>
            <tbody>
                @if ($bacheliers->isEmpty())
                    <tr>
                        <td colspan="7">Aucun candidat trouvé.</td>
                    </tr>
                @else
                    @foreach ($bacheliers as $item)
                        <tr>
                            <td>{{ $item->candidat->id }}</td>
                            <td>{{ $item->candidat->NOM }}</td>
                            <td>{{ $item->candidat->region->REGION }}</td>
                            <td>{{ $item->NOMP }}</td>
                            <td>{{ $item->PROFP }}</td>
                            <td>
                                <input type="checkbox" class="form-checkbox">
                            </td>
                            <td>
                                <a href="" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i> voir plus</a>
                            </td>
                        </tr>
                    @endforeach
                @endif

            </tbody>
        </table>
    </div>
@endsection

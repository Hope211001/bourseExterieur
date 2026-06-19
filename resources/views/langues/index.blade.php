@extends('base.base')
@section('title')
    <h5 class="dashbord">LISTE LANGUAGES<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt=""
            style="width: 30px; height:30px;">
    </h5>
@endsection
@section('search')
    <form action="{{ route('langues.search') }}" class="mb-3" method="GET">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="recherche..." name="recherche_langues" id="search-langue">
            <button type="submit" class="btn btn-primary " type="button"><i class="fas fa-search"></i>
                Recherche</button>
            <a class="btn btn-success text-white " type="button" id="refresh-table"><i class="fas fa-redo-alt"></i>
                Actualiser</a>
            <a class="btn btn-primary  " type="button" href="{{ route('langues.new') }}"><i class="fas fa-plus"></i>
                Nouveau</a>
            <a class="btn btn-danger  " type="button" href="{{ route('langues.archive') }}"><i class="fas fa-trash"></i>
                Corbeille</a>
        </div>
    </form>
@endsection
@section('content')
    <div class="table-responsive" style="max-height: 70vh; overflow-x: auto; overflow-y: auto;">

        <table class="table table-responsive table-hover">
            <thead>
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">langues</th>
                    <th scope="col">action</th>
                </tr>
            </thead>
            <tbody id="langue-table-body">
                @if ($langues->isEmpty())
                    <tr>
                        <td colspan="3">Aucun langues trouvé.</td>
                    </tr>
                @else
                    @foreach ($langues as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->LANGUE }}</td>
                            <td>
                                <form action="{{ route('langues.destroy', ['id' => encrypt($item->id)]) }}" method="POST"
                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette langue ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-primary border border-none"><i
                                            class="fas fa-trash-alt"></i> </button>
                                    <a href="{{ route('langues.show', ['id' => encrypt($item->id)]) }}"><i
                                            class="fas fa-edit text-primary"></i></a>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @endif

            </tbody>
        </table>
    </div>
    <!-- Intégration du script jQuery -->
    <script src="{{ asset('/js/dashbord/jquery-3.6.0.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#search-langue').on('input', function() {
                let query = $(this).val().toLowerCase().trim();
                $('#langue-table-body tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(query) > -1);
                });
            });

            $("#refresh-table").click(function() {
                location.reload();
            });
        });
    </script>
@endsection

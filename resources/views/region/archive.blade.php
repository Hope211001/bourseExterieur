@extends('base.base')
@section('title')
    <h5 class="dashbord">LISTE REGION<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt=""
            style="width: 30px; height:30px;">
    </h5>
@endsection
@section('search')
    <form action="{{ route('region.search') }} " method="GET">
        <div class="input-group mb-3">
            <input type="text" class="form-control" placeholder="recherche..." name="recherche_region" id="search-region">
            <button type="submit" class="btn btn-primary " type="button"><i class="fas fa-search"></i> Recherche</button>
            <a class="btn btn-success text-white" type="button"><i class="fas fa-redo-alt" id="refresh-table"></i>
                Actualiser</a>
            <a class="btn btn-primary " type="button" href="{{ route('region.new') }}"><i class="fas fa-plus"></i>
                Nouveau</a>
            <a class="btn btn-success " type="button" href="{{ route('region.index') }}"><i class="fas fa-arrow-right"></i>
                Précedent</a>
        </div>
    </form>
@endsection
@section('content')
    <div class="table-responsive" style="max-height: 70vh; overflow-x: auto; overflow-y: auto;">

        <table class="table table-responsive table-hover">
            <thead>
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">province</th>
                    <th scope="col">Restaurer</th>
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
                                <form action="{{ route('region.restaurer', ['id' => encrypt($item->id)]) }}" method="GET"
                                    onsubmit="return confirm('Etes-vous sur de vouloir restaurer ce pays?');">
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
    <!-- Intégration du script jQuery -->
    <script src="{{ asset('/js/dashbord/jquery-3.6.0.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#search-region').on('input', function() {
                let query = $(this).val().toLowerCase().trim();
                $('#region-table-body tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(query) > -1);
                });
            });

            $("#refresh-table").click(function() {
                location.reload();
            });
        });
    </script>
@endsection

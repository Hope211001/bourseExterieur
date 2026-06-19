@extends('base.base')
@section('title')
    <h5 class="dashbord">LE DEMANDE VALIDER PAR PAYS<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}"
            alt="" style="width: 30px; height:30px;">
    </h5>
@endsection
@section('content')
    <div class="row gap-2">

        <div class="col border rounded-3 bg-pink-200 shadow p-3">
            <h4>BOURSE FICHE ROSE PAR PAYS </h4>
            <hr>
            @if (!empty($rose))
                @foreach ($rose as $item)
                    <div class="row mb-2 gap-2 ">
                        <label for="" class="col w-100 shadow ">Bourse n° :{{ $item->id }} </label>
                        <a class="col w-100 shadow btn"
                            href="{{ route('validParPays.rose.show', ['id' => encrypt($item->id)]) }}">{{ $item->pays->PAYS }}</a>
                        <br>
                    </div>
                @endforeach
            @else
                <p>il n'y a aucun pays dans le enregistrement pays</p>
            @endif
        </div>
        <div class="col border rounded-3 bg-yellow-200 shadow p-3">
            <h4>BOURSE FICHE JAUNE PAR PAYS </h4>
            <hr>
            @if (!empty($jaune))
                @foreach ($jaune as $item)
                    <div class="row mb-2 gap-2 ">
                        <label for="" class="col w-100 shadow  ">Bourse n° :{{ $item->id }} </label>
                        <a class="col w-100 shadow btn "
                            href="{{ route('validParPays.jaune.show', ['id' => encrypt($item->id)]) }}">{{ $item->pays->PAYS }}</a>

                    </div>
                @endforeach
            @else
                <p>il n'y a aucun pays dans le enregistrement pays</p>
            @endif
        </div>
    </div>
@endsection

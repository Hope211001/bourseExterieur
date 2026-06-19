@extends('base.base')
@section('title')
    <h5 class="dashbord">LISTE EXPORTATION EXCEL<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}"
            alt="" style="width: 30px; height:30px;">
    </h5>
@endsection
@section('content')
    <div class="row gap-1 d-flex align-items-center justify-content-center text-center">

        <div class="col-md-6 border rounded-5 shadow bg-yellow-200 p-2 mb-3">
            @if (Session::has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ Session::get('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <H1>Fiche jaune</H1>
            <hr>
            <ul style="list-style: none;">
                <li><a class="btn shadow w-100" href="{{ route('exportation.bachelier.confirmer') }}"><i
                            class="fas fa-file-download"></i> Demande confirmé</a></li>
                <li><a class="btn shadow w-100" href="{{ route('exportation.bachelier.non-confirmer') }}"><i
                            class="fas fa-file-download"></i> Demande non-confirmé</a></li>
            </ul>


        </div>
        <div class="col-md-6 border rounded-5 bg-pink-200 shadow p-2 mb-3">
            <H1>Fiche Rose</H1>
            <hr>
            <ul style="list-style: none;">
                <li><a class="btn shadow w-100" href="{{ route('exportation.universitaire.confirm') }}"><i
                            class="fas fa-file-download"></i> Demande confirmé</a></li>
                <li><a class="btn shadow w-100" href="{{ route('exportation.universitaire.no-confirm') }}"><i
                            class="fas fa-file-download"></i> Demande non-confirmé</a>
                </li>

            </ul>

        </div>
    </div>
@endsection

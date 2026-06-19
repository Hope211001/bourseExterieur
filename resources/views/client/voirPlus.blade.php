@extends('layouts.headerClient')


@section('content')
    <!-- Header Start -->
    <div class="container-fluid bg-primary2 mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
            <h3 class="display-3 font-weight-bold text-white"> Contact</h3>
            <div class="d-inline-flex text-white">
                <p class="m-0"><a class="text-white" href="{{ route('client') }}">précedent</a></p>
                <p class="m-0 px-2">/</p>
                <p class="m-0">Detail du bourse</p>
            </div>
        </div>
    </div>
    <!-- Header End -->
    <!-- Contact Start -->
    <div class="container-fluid pt-5">
        <div class="container">
            <div class="text-center pb-2">
                <p class="section-title px-5">
                    <span class="px-2">plus de détail du bourse</span>
                </p>
                <h1 class="mb-4">Bourse éxterieure</h1>
            </div>
            <div class="row">
                <div class="col-lg-7 mb-5"
                    style=" background: url('{{ asset('image/bachelier.jpg') }}');
                background-size:cover;background-repeat:none;">
                </div>
                <div class="col-lg-5 mb-5">
                    @if (request('formulaire_jaune'))
                        <p> BOURSE D'ETUDES UNIVERSITAIRE EXTERIEURE </p>
                        <p>
                            Si vous êtes titulaire d'un diplôme de baccalauréat, vous pouvez simplement poursuivre votre
                            inscription en cliquant ci-dessous.
                        </p>
                    @endif
                    @if (request('formulaire_rose'))
                        <p>BOURSE DE FORMATION EXTERIEUR POST UNIVERSITAIRE</p>
                        <p>
                            Si vous êtes titulaire d'un diplôme de licence, de master ou de doctorat, vous pouvez
                            procéder à
                            votre inscription en cliquant ci-dessous.
                        </p>
                    @endif
                    <div class="d-flex">
                        <i class="fa fa-map-marker-alt d-inline-flex align-items-center justify-content-center bg-primary text-light rounded-circle"
                            style="width: 45px; height: 45px"></i>
                        <div class="pl-3">
                            <h5>Pays</h5>
                            <p>{{ $bourse_detail->pays->PAYS }}</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <i class="fas fa-graduation-cap d-inline-flex align-items-center justify-content-center bg-primary text-light rounded-circle"
                            style="width: 45px; height: 45px"></i>
                        <div class="pl-3">
                            <h5>diplome</h5>
                            <p>{{ $bourse_detail->DIPLOME }}</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <i class="fas fa-th-list d-inline-flex align-items-center justify-content-center bg-primary text-light rounded-circle"
                            style="width: 45px; height: 45px"></i>
                        <div class="pl-3">
                            <h5>filiere</h5>
                            <p>{{ $bourse_detail->FILIERE }}</p>
                        </div>
                    </div>
                    @if ($bourse_detail->SANTE)
                        <div class="d-flex">
                            <i class="fas fa-briefcase-medical d-inline-flex align-items-center justify-content-center bg-primary text-light rounded-circle"
                                style="width: 45px; height: 45px"></i>
                            <div class="pl-3">
                                <h5>Condition santé</h5>
                                <p>{{ $bourse_detail->SANTE }}</p>
                            </div>
                        </div>
                    @else
                        -
                    @endif
                    <div class="d-flex">
                        <i class="far fa-clock d-inline-flex align-items-center justify-content-center bg-primary text-light rounded-circle"
                            style="width: 45px; height: 45px"></i>
                        <div class="pl-3">
                            <h5>Limite d"âge</h5>
                            <p>{{ $bourse_detail->AGE }}</p>
                        </div>
                    </div>
                    @if ($bourse_detail->LANGUE)
                        <div class="d-flex">
                            <i class="fa fa-envelope d-inline-flex align-items-center justify-content-center bg-primary text-light rounded-circle"
                                style="width: 45px; height: 45px"></i>
                            <div class="pl-3">
                                <h5>Connaissance linguistique</h5>
                                <p>{{ $bourse_detail->LANGUE }}</p>
                            </div>
                        </div>
                    @else
                        -
                    @endif
                    @if ($bourse_detail->AUTRE)
                        <div class="d-flex">
                            <i class="fas fa-plus d-inline-flex align-items-center justify-content-center bg-primary text-light rounded-circle"
                                style="width: 45px; height: 45px"></i>
                            <div class="pl-3">
                                <h5>Autre condition</h5>
                                <p>{{ $bourse_detail->AUTRE }}</p>
                            </div>
                        </div>
                    @else
                        -
                    @endif

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('client') }}" class="btn btn-primary px-4 mx-auto my-2"><i class="fas fa-arrow-left"></i> précedent</a>
                        @if (request('formulaire_jaune'))
                            <form action="{{ route('formulaire.bachelier') }}" method="GET">
                                @csrf
                                <input type="hidden" name ="bachelier_id" value="{{ $bourse_detail->id }}">
                                <input type="hidden" name ="bachelier_pays" value="{{ $bourse_detail->pays->PAYS }}">
                                <input type="hidden" name ="bachelier_diplome" value="{{ $bourse_detail->DIPLOME }}">
                                <input type="hidden" name ="bachelier_filiere" value="{{ $bourse_detail->FILIERE }}">
                                <input type="hidden" name ="bachelier_age" value="{{ $bourse_detail->AGE }}">
                                <button type="submit" class="btn btn-warning px-4 mx-auto my-2"><i
                                        class="fas fa-pen"></i> S'inscrire</button>
                            </form>
                        @endif

                        @if (request('formulaire_rose'))
                            <form action="{{ route('formulaire.universitaire') }}" method="GET">
                                @csrf
                                <input type="hidden" name ="universitaire_id" value="{{ $bourse_detail->id }}">
                                <input type="hidden" name ="universitaire_pays" value="{{ $bourse_detail->pays->PAYS }}">
                                <input type="hidden" name ="universitaire_diplome" value="{{ $bourse_detail->DIPLOME }}">
                                <input type="hidden" name ="universitaire_filiere" value="{{ $bourse_detail->FILIERE }}">
                                <input type="hidden" name ="universitaire_age" value="{{ $bourse_detail->AGE }}">
                                <button type="submit" class="btn btn-primary px-4 mx-auto my-2"><i
                                        class="fas fa-pen"></i> S'inscrire</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
@endsection

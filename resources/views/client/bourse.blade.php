@extends('layouts.headerClient')


@section('content')

    <!-- Header Start -->
    <div class="container-fluid bg-primary2 mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
            <h3 class="display-3 font-weight-bold text-white">Tous les offres de bourse</h3>
            <div class="d-inline-flex text-white">
                <p class="m-0"><a class="text-white" href="{{ route('client') }}">Précedent</a></p>
                <p class="m-0 px-2">/</p>
                <p class="m-0">offre de bourse par pays</p>
            </div>
        </div>
    </div>
    <!-- Header End -->

    <!-- Blog Start -->
    <div class="container-fluid pt-5">
        <div class="container">
            <div class="text-center pb-2">
                <p class="section-title px-5">
                    <span class="px-2">Demande de bourse d'études exterieure </span>
                </p>
                <h1 class="mb-4">Offre de bourse d'études universitaire</h1>
                <p class="m-3 pl-5 pr-5 pb-5">
                    Identifiez la bourse
                    d'études qui correspond à vos besoins et entamez la construction de votre avenir. Cette bourse est
                    spécifiquement destinée aux titulaires d'un diplôme de baccalauréat. Il est impératif de respecter
                    les
                    conditions requises, notamment en remplissant préalablement une fiche jaune pour soumettre une
                    demande
                    de candidature. Votre demande reste valide pendant une période de deux ans, après quoi vous pouvez
                    renouveler votre demande.
                    Formulaire de demande de bourse d'études à l'étranger. Veuillez remplir le formulaire ci-dessous
                    pour soumettre votre demande de bourse d'études à l'étranger.
                </p>
            </div>

            <div class="row pb-3">
                @if ($bachelier->isEmpty())
                    <p>Aucun pays dans l'Admin</p>
                @else
                    @foreach ($bachelier as $item)
                        <div class="col-lg-4 mb-4">
                            <div class="card border-0 shadow-sm m-3">
                                <div class="card-body shadow text-light bourse2 border rounded-5" style="height:55vh;">

                                    <h4 class="text-center text-white">{{ $item->pays->PAYS }}</h4>
                                    <hr>
                                    <div style="height:60%;" class="mb-2" >
                                        {{-- <div class="d-flex justify-content-center mb-3">
                                            <small class="mr-3 text-white"><i class="fa fa-plus text-light"></i>
                                                Condition</small>
                                        </div> --}}
                                        <ul>
                                            @if (!empty($item->DIPLOME))
                                                <h6>Diplome :</h6>
                                                <li>
                                                    <p>{{ $item->DIPLOME }}</p>
                                                </li>
                                            @endif
                                            @if (!empty($item->FILIERE))
                                                <h6>Filière :</h6>
                                                <li>
                                                    <p>{{ $item->FILIERE }}</p>
                                                </li>
                                            @endif
                                            @if (!empty($item->AGE))
                                                <h6>Agé :</h6>
                                                <li>
                                                    <p>{{ $item->AGE }}</p>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <form action="{{ route('voir.plus') }}" method="GET">
                                            @csrf
                                            <input type="hidden" name ="formulaire_jaune" value="1">
                                            <input type="hidden" name ="voir_id" value="{{ $item->id }}">
                                            <button type="submit" class="btn btn-outline-light px-4 mx-auto my-2 border rounded-5"><i
                                                    class="fas fa-eye"></i> Voir plus</button>
                                        </form>
                                        <form action="{{ route('formulaire.bachelier') }}" method="GET">
                                            @csrf
                                            <input type="hidden" name ="bachelier_id" value="{{ $item->id }}">
                                            <input type="hidden" name ="bachelier_pays" value="{{ $item->pays->PAYS }}">
                                            <input type="hidden" name ="bachelier_diplome" value="{{ $item->DIPLOME }}">
                                            <input type="hidden" name ="bachelier_filiere" value="{{ $item->FILIERE }}">
                                            <input type="hidden" name ="bachelier_age" value="{{ $item->AGE }}">
                                            <button type="submit" class="btn btn-outline-light px-4 mx-auto my-2 border rounded-5"><i
                                                    class="fas fa-pen"></i> S'inscrire</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

        </div>
    </div>
    <!-- Blog End -->


    <!-- Blog Start -->
    <div class="container-fluid pt-5">
        <div class="container">
            <div class="text-center pb-2">
                <p class="section-title px-5">
                    <span class="px-2">Demande de bourse de formation extérieure</span>
                </p>
                <h1 class="mb-4">Offre de bourse de formation post universitaire</h1>
                <p class="m-3 pl-5 pr-5 pb-5">*
                    Cette bourse est spécifiquement destinée aux diplômés d'au moins une licence. Veillez à respecter les
                    conditions requises, notamment en complétant préalablement une fiche
                    rose pour soumettre votre demande de candidature. Votre demande reste valable pendant une période de
                    deux ans, après quoi vous pourrez renouveler votre demande.
                    Formulaire de demande de bourse de formation à l'étranger. Veuillez remplir le formulaire ci-dessous
                    pour soumettre votre demande de bourse d'études à l'étranger.
                </p>
            </div>

            <div class="row pb-3">
                @if ($universitaire->isEmpty())
                    <p>Aucun pays dans l'Admin</p>
                @else
                    @foreach ($universitaire as $item)
                        <div class="col-lg-4 mb-4">
                            <div class="card border-0 shadow-sm mb-2">
                                <div class="card-body bg-primary2 shadow bourse border rounded-5" style="height:60vh;">

                                    <h4 class="text-center text-white">{{ $item->pays->PAYS }}</h4>
                                    <hr>
                                    <div style="height:60%;">
                                        <div class="d-flex justify-content-center mb-3">
                                            <small class="mr-3 text-white"><i class="fa fa-plus text-light"></i>
                                                Condition</small>
                                        </div>
                                        <ul class="text-white">
                                            @if (!empty($item->DIPLOME))
                                                <li>Diplome nécessaire : {{ $item->DIPLOME }}</li>
                                            @endif
                                            @if (!empty($item->FILIERE))
                                                <li>{{ $item->FILIERE }}</li>
                                            @endif
                                            @if (!empty($item->SANTE))
                                                <li>{{ $item->SANTE }}</li>
                                            @endif
                                            @if (!empty($item->LANGUES))
                                                <li>{{ $item->LANGUES }}</li>
                                            @endif
                                            @if (!empty($item->AGE))
                                                <li>{{ $item->AGE }}</li>
                                            @endif
                                            @if (!empty($item->AUTRE))
                                                <li>{{ $item->AUTRE }}</li>
                                            @endif
                                        </ul>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <a href="" class="btn btn-light px-4 mx-auto my-2"><i class="fas fa-pen"></i>
                                            S'inscrire</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

        </div>
    </div>
    <!-- Blog End -->
@endsection

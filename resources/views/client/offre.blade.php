@extends('layouts.headerClient')


@section('content')
    <!-- Header Start -->
    <div class="container-fluid bg-primary2 mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
            <h3 class="display-3 font-weight-bold text-white">Catégorie de bourse</h3>
            <div class="d-inline-flex text-white">
                <p class="m-0"><a class="text-white" href="{{ route('client') }}">précedent</a></p>
                <p class="m-0 px-2">/</p>
                <p class="m-0">Il y a deux types de bourses disponibles. Veuillez choisir celle qui correspond le mieux à
                    vos besoins.</p>
            </div>
        </div>
    </div>
    <!-- Header End -->

    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <img class="img-fluid rounded mb-5 mb-lg-0" src="{{ asset('image/img2.jpg') }}" alt="" />
                </div>
                <div class="col-lg-7">
                    <p class="section-title pr-5">
                        <span class="pr-2">Pour bachelier</span>
                    </p>
                    <h1 class="mb-4">Demande bourse etude extéireure</h1>
                    <p>Identifiez la bourse
                        d'études qui correspond à vos besoins et entamez la construction de votre avenir. Cette bourse est
                        spécifiquement destinée aux titulaires d'un diplôme de baccalauréat. Il est impératif de respecter
                        les
                        conditions requises, notamment en remplissant préalablement une fiche jaune pour soumettre une
                        demande
                        de candidature. Votre demande reste valide pendant une période de deux ans, après quoi vous pouvez
                        renouveler votre demande.
                        Formulaire de demande de bourse d'études à l'étranger. Veuillez remplir le formulaire 
                        pour soumettre votre demande de bourse d'études à l'étranger.
                    </p>
                    <div class="row pt-2 pb-4">
                        <div class="col-6 col-md-4">
                            <img class="img-fluid rounded" src="{{ asset('image/universitaire2jpg.jpg') }}"
                                alt="" />
                        </div>
                        <div class="col-6 col-md-8">
                            <ul class="list-inline m-0">
                                <li class="py-2 border-top border-bottom">
                                    <i class="fa fa-check text-primary mr-3"></i>Être titulaire d'un baccalauréat.
                                </li>
                                <li class="py-2 border-bottom">
                                    <i class="fa fa-check text-primary mr-3"></i>Il s'agit d'un formulaire de couleur jaune.
                                </li>
                                <li class="py-2 border-bottom">
                                    <i class="fa fa-check text-primary mr-3"></i>Une seule demande par candidat.
                                </li>
                            </ul>
                        </div>
                    </div>
                    <a href="{{ route('formulaire.bachelier') }}" class="btn btn-primary mt-2 py-2 px-4"><i
                            class="fas fa-pen"></i> S'inscrire</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <img class="img-fluid rounded mb-5 mb-lg-0" src="{{ asset('image/img4.jpg') }}" alt="" />
                </div>
                <div class="col-lg-7">
                    <p class="section-title pr-5">
                        <span class="pr-2">Pour l'universitaire</span>
                    </p>
                    <h1 class="mb-4">Demande de bourse de formation pour un poste universitaire</h1>
                    <p>
                        Cette bourse est spécifiquement destinée aux diplômés d'au moins une licence. Veillez à respecter les conditions requises, notamment en complétant préalablement une fiche
                        rose pour soumettre votre demande de candidature. Votre demande reste valable pendant une période de
                        deux ans, après quoi vous pourrez renouveler votre demande.
                        Formulaire de demande de bourse de formation à l'étranger. Veuillez remplir le formulaire
                        pour soumettre votre demande de bourse d'études à l'étranger.
                    </p>
                    <div class="row pt-2 pb-4">
                        <div class="col-6 col-md-4">
                            <img class="img-fluid rounded" src="{{ asset('image/universitaire2jpg.jpg') }}"
                                alt="" />
                        </div>
                        <div class="col-6 col-md-8">
                            <ul class="list-inline m-0">
                                <li class="py-2 border-top border-bottom">
                                    <i class="fa fa-check text-primary mr-3"></i>Être titulaire d'au moins une licence.
                                </li>
                                <li class="py-2 border-bottom">
                                    <i class="fa fa-check text-primary mr-3"></i>Il s'agit d'un formulaire de couleur rose.
                                </li>
                                <li class="py-2 border-bottom">
                                    <i class="fa fa-check text-primary mr-3"></i>Une seule demande par candidat.
                                </li>
                            </ul>
                        </div>
                    </div>
                    <a href="{{ route('formulaire.universitaire') }}" class="btn btn-primary mt-2 py-2 px-4"><i
                            class="fas fa-pen"></i> S'inscrire</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->
@endsection

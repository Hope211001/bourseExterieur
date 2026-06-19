@extends('layouts.headerClient')



@section('content')
    <!-- Header Start -->
    <div class="container-fluid bg-primary2">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 350px">
            <h2 class="display-3 font-weight-bold text-white pt-5">Inscription</h2>
            <div class="d-inline-flex text-white">
                <p class="m-0"><a class="text-white" href="{{ route('client') }}">précedent</a></p>
                <p class="m-0 px-2">/</p>
                <p class="m-0">Veuillez sélectionner l'un des boutons ci-dessous. </p>
            </div>
        </div>
    </div>
    <!-- Header End -->



    <div class="container-fluid pt-3  mb-3 p-5 w-100">
        <div class="d-flex flex-wrap">
            <div class="col-md-6 p-3 " style="background: #D5EC97;">
                <div class="card-body text-center">
                    <h4 class="card-title"> FICHE JAUNE</h4>
                    <h3>Demande de bourse etude univerisitaire</h3>
                    <p class="card-text">
                        Si vous êtes titulaire d'un diplôme de baccalauréat, vous pouvez simplement poursuivre votre
                        inscription en cliquant ci-dessous.
                    </p>
                </div>
                <div class="d-flex">
                    <a href="{{ route('formulaire.bachelier') }}" class="btn btn-primary px-4 mx-auto mb-4"><i
                            class="fas fa-pen"></i> S'inscrire</a>
                </div>
            </div>
            <div class="col-md-6  p-3" style="background: #E894C3;">
                <div class="card-body text-center">
                    <h4 class="card-title">FICHE ROSE</h4>
                    <h3>Demande de formation post universitaire</h3>
                    <p class="card-text">
                        Si vous êtes titulaire d'un diplôme de licence, de master ou de doctorat, vous pouvez procéder à
                        votre inscription en cliquant ci-dessous.

                    </p>
                </div>
                <div class="d-flex">
                    <a href="{{ route('formulaire.universitaire') }}" class="btn btn-primary px-4 mx-auto mb-4"><i
                            class="fas fa-pen"></i> S'inscrire</a>
                </div>
            </div>
        </div>
    </div>
@endsection



<!-- JavaScript Libraries -->
@section('script')
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('/client/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('/client/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('/client/lib/isotope/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('/client/lib/lightbox/js/lightbox.min.js') }}"></script>

    <!-- Contact Javascript File -->
    <script src="{{ asset('/client/mail/jqBootstrapValidation.min.js') }}"></script>
    <script src="{{ asset('/client/mail/contact.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('/client/js/main.js') }}"></script>
@endsection

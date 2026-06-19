<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- pour le client -->
    <title>DBNE - Service de bourse extérieure</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('webfonts/fontawesome.css') }}" rel="stylesheet">

    <!-- Favicon -->
    <link href="{{ asset('client/img/favicon.ico') }}" rel="icon" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css2?family=Handlee&family=Nunito&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />

    <!-- Flaticon Font -->
    <link href="{{ asset('client/lib/flaticon/font/flaticon.css') }}" rel="stylesheet" />

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('client/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('client/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('client/css/style.css') }}" rel="stylesheet" />

    <title>Bourse éxterieure</title>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js', 'resources/js/jquery-3.6.0.min.js', 'resources/js/jquery.inputmask.bundle.min.js'])

</head>

<body>
    <!-- Navbar Start -->
    <div class="container-fluid bg-light position-fixed shadow $purple-200" style="z-index: 1000;">
        <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0 px-lg-5">
            <a href="{{ route('client') }}" class="navbar-brand font-weight-bold text-primary">
                <img src="{{ asset('image/logo.png') }}" alt="" style="width:80px; height:80px;">
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav font-weight-bold mx-auto py-0">
                    <a href="{{ route('client') }}" class="nav-item nav-link active"><i class="fas fa-home"></i>
                        Accueil</a>
                    <a href="{{ route('offre') }}" class="nav-item nav-link"><i class="fas fa-money-bill"></i>
                        Catégorie</a>
                    <a href="{{ route('listePays') }}" class="nav-item nav-link"><i class="fas fa-globe-africa"></i>
                        Offre de bourse</a>

                    <a href="{{ route('contact') }}" class="nav-item nav-link"><i class="fas fa-phone"></i> Contact</a>
                </div>
                <a href="{{ route('formulaire') }}" class="btn btn-outline-primary rounded-5 px-4"><i
                        class="fas fa-pen"></i>
                    S'inscrire</a>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->
    @yield('content')


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary p-3 back-to-top"><i class="fa fa-angle-double-up"></i></a>
    <!-- Footer Start -->
    <div class="container-fluid bg-secondary2 text-white mt-5 py-5 px-sm-3 px-md-5">
        <div class="row pt-5">
            <div class="col-lg-3 col-md-6 mb-5">
                <img src="{{ asset('image/logo.png') }}" alt="" style="width:100%; height:100%;">
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <a href="" class="navbar-brand font-weight-bold text-primary m-0 mb-4 p-0"
                    style="font-size: 40px; line-height: 40px">
                    <span class="text-white">Bourses <br> Etrangères</span>
                </a>
                <p>
                    Que vous soyez un étudiant de premier cycle, de deuxième cycle ou un étudiant professionnel, il
                    existe une bourse d'études pour vous. Les bourses d'études sont basées sur divers critères, tels que
                    le mérite scolaire, les besoins financiers, les intérêts spéciaux et les affiliations à des groupes.

                </p>
                <div class="d-flex justify-content-start mt-4">
                    <a class="btn btn-outline-primary rounded-circle text-center mr-2 px-0"
                        style="width: 38px; height: 38px" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-primary rounded-circle text-center mr-2 px-0"
                        style="width: 38px; height: 38px" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-primary rounded-circle text-center mr-2 px-0"
                        style="width: 38px; height: 38px" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-outline-primary rounded-circle text-center mr-2 px-0"
                        style="width: 38px; height: 38px" href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h3 class="text-primary mb-4">Localisation</h3>
                <div class="d-flex">
                    <h4 class="fa fa-map-marker-alt text-primary"></h4>
                    <div class="pl-3">
                        <h5 class="text-white">Address</h5>
                        <p>Cntmad ankadifotsy</p>
                    </div>
                </div>
                <div class="d-flex">
                    <h4 class="fa fa-envelope text-primary"></h4>
                    <div class="pl-3">
                        <h5 class="text-white">Email</h5>
                        <p>info@example.com</p>
                    </div>
                </div>
                <div class="d-flex">
                    <h4 class="fa fa-phone-alt text-primary"></h4>
                    <div class="pl-3">
                        <h5 class="text-white">Contact</h5>
                        <p>+012 345 67890</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h3 class="text-primary mb-4">Liens</h3>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-white mb-2" href="{{ route('client') }}"><i
                            class="fa fa-angle-right mr-2"></i>Accueil</a>
                    <a class="text-white mb-2" href="{{ route('offre') }}"><i
                            class="fa fa-angle-right mr-2"></i>Catégorie</a>
                    <a class="text-white mb-2" href="{{ route('listePays') }}"><i
                            class="fa fa-angle-right mr-2"></i>Offre bourse</a>
                    <a class="text-white mb-2" href="{{ route('contact') }}"><i
                            class="fa fa-angle-right mr-2"></i>contact</a>
                </div>
            </div>

        </div>
        <div class="container-fluid pt-5" style="border-top: 1px solid rgba(23, 162, 184, 0.2) ;">
            <p class="m-0 text-center text-white">
                &copy;
                <a class="text-primary font-weight-bold" href="#">Bourse-extérieur.mg</a>.
                Rafaniritsoa

            </p>
        </div>

    </div>
    <!-- Footer End -->

</body>
{{-- <script src="{{ asset('js/dashbord/jquery-3.6.0.min.js') }}"></script> --}}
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

</html>

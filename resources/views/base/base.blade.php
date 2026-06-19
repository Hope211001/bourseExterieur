
@extends('layouts.header')
@section('link')
    <!-- [Template CSS Files] -->
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}" id="main-style-link" />
    <link rel="stylesheet" href="{{ asset('css/style-preset.css') }}" id="preset-style-link" />

    <!-- [Favicon] icon -->
    <link rel="icon" href="{{ asset('templalte/images/favicon.svg') }}" type="image/x-icon" />
    <!-- [Google Font] Family -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap"
        id="main-font-link" />
    <!-- [Tabler Icons] https://tablericons.com -->
    <link rel="stylesheet" href="{{ asset('template/fonts/tabler-icons.min.css') }}" />
    <!-- [Material Icons] https://fonts.google.com/icons -->
    <link rel="stylesheet" href="{{ asset('template/fonts/material.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/styleGraphe.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/css/style-preset.css') }}" id="preset-style-link" />
@endsection


<!-- [Body] Start -->
@section('nav')
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
    <!-- [ Header Topbar ] start -->
    <header class="pc-header">
        <div class="m-header">
            <a href="{{ route('admin') }}" class="b-brand d-flex align-items-center " style="text-decoration: none;">
                <!-- ========  logo hear   ============ -->
                <img src="{{ asset('image/mesupres.png') }}" alt="" style="width: 80px; height:80px;">
                <h3 style="color: #2196F3;">Bourses</h3>
            </a>
            <!-- ======= Menu collapse Icon ===== -->
            <div class="pc-h-item">
                <a href="#" class="pc-head-link head-link-secondary m-0" id="sidebar-hide">
                    <i class="ti ti-menu-2"></i>
                </a>
            </div>
        </div>
        <!-- [Mobile Media Block] start -->
        <div class="me-auto pc-mob-drp">
            <ul class="list-unstyled">
                <li class="pc-h-item header-mobile-collapse">
                    <a href="#" class="pc-head-link head-link-secondary ms-0" id="mobile-collapse">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="me-auto pc-mob-drp d-flex align-items-center justify-content-center">
            @yield('title')
        </div>

        <div class="header-wrapper"> <!-- [Mobile Media Block] start -->

            <!-- [Mobile Media Block end] -->
            <div class="ms-auto">
                <ul class="list-unstyled">
                    <li class="dropdown pc-h-item header-user-profile">
                        <div class="pc-head-link head-link-primary dropdown-toggle arrow-none me-0"
                            data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false"
                            aria-expanded="false">
                            <i class="fa fa-user"></i>
                            <span>
                                <i class="ti ti-settings"></i>
                            </span>
                        </div>
                        <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown  alert alert-dark">
                            <div class="dropdown-header ">
                                @auth
                                    <div class="profile-notification-scroll position-relative"
                                        style="max-height: calc(100vh - 280px)">
                                        <div class="row text-center mb-3">
                                            <h4>Bienvenue </h4>
                                            <h5> {{ Auth::user()->name }} </h5>
                                        </div>
                                        <div class=" row mb-3">
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#staticBackdropDeconnecter">
                                                <i class="ti ti-logout"></i> Se deconnecter
                                            </button>
                                        </div>
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

        </div>

    </header>
    <!-- [ Header ] end -->

    <!-- [ Sidebar Menu ] start -->
    <nav class="pc-sidebar ">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="index.html" class="b-brand">
                    <!-- ========   Change your logo from here   ============ -->
                    <img src="{{ asset('image/mesupres.png') }}" alt="" style="width: 30px; height:30px;">
                </a>
            </div>
            <div class="navbar-content">
                <ul class="pc-navbar">
                    <li class="pc-item">
                        <a href="{{ route('admin') }}" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-dashboard"></i></span><span class="pc-mtext">Dashboard</span></a>
                    </li>

                    <li class="pc-item pc-caption">
                        <label>liste</label>
                        <i class="ti ti-brand-chrome"></i>
                    </li>

                    <li class="pc-item pc-hasmenu">
                        <a href="#" class="pc-link"><span class="pc-micon"><i class="far fa-file"></i></span><span
                                class="pc-mtext">Dossier réçu</span></a>
                        <ul class="pc-submenu">
                            <li class="pc-item"><a class="pc-link" href="{{ route('verifier.bachelier.index') }}">
                                    <i class="far fa-file"></i> Fiche jaune</a></li>
                            <li class="pc-item"><a class="pc-link" href="{{ route('verifier.universitaire.index') }}">
                                    <i class="far fa-file"></i> Fiche rose</a>
                            </li>
                        </ul>
                    </li>

                    <li class="pc-item pc-hasmenu">
                        <a href="#!" class="pc-link"><span class="pc-micon"><i class="fas fa-file"></i></span><span
                                class="pc-mtext">Dossier validé</span></a>
                        <ul class="pc-submenu">
                            {{-- <li class="pc-item"><a class="pc-link" href="{{ route('validParPays.show') }}">Par
                                    bourse</a>
                            </li> --}}
                            <li class="pc-item"><a class="pc-link" href="{{ route('valider.bachelier.index') }}"> <i
                                        class="fas fa-file"></i> Fiche
                                    jaune</a></li>
                            <li class="pc-item"><a class="pc-link" href="{{ route('valider.universitaire.index') }}"><i
                                        class="fas fa-file"></i> Fiche rose</a>
                            </li>
                        </ul>
                    </li>



                    @if (auth()->check() && auth()->user()->is_admin == 1)
                        <li class="pc-item pc-hasmenu">
                            <a href="#!" class="pc-link"><span class="pc-micon"><i
                                        class="far fa-file-alt"></i></span><span class="pc-mtext">Commission</span>
                            </a>
                            <ul class="pc-submenu">
                                <li class="pc-item"><a class="pc-link" href="{{ route('confirmer.bachelier.index') }}">
                                        <i class="fas fa-file-alt"></i> Fiche jaune</a></li>
                                <li class="pc-item"><a class="pc-link"
                                        href="{{ route('confirmer.universitaire.index') }}">
                                        <i class="fas fa-file-alt"></i> Fiche rose</a>
                                </li>
                            </ul>
                        </li>
                    @endif


                    <li class="pc-item pc-hasmenu">
                        <a href="#" class="pc-link"><span class="pc-micon">
                                <i class="fas fa-clipboard-check"></i></span><span class="pc-mtext"> Demande
                                Confirmée</span></a>
                        <ul class="pc-submenu">
                            <li class="pc-item"><a class="pc-link" href="{{ route('list.confirmer') }}">
                                    <i class="fas fa-clipboard-check"></i> Fiche jaune</a></li>
                            <li class="pc-item"><a class="pc-link" href="{{ route('list.confirmer2') }}">
                                    <i class="fas fa-clipboard-check"></i> Fiche rose</a>
                            </li>
                        </ul>
                    </li>


                    <li class="pc-item">
                        <a href="{{ route('bourse.index') }}" class="pc-link"><span class="pc-micon">
                                <i class="fas fa-money-bill-wave-alt"></i></span>
                            <span class="pc-mtext">Bourse</span></a>
                    </li>

                    {{-- <li class="pc-item pc-caption">
                        <label>Autre</label>
                        <i class="ti ti-brand-chrome"></i>
                    </li> --}}

                    <li class="pc-item pc-hasmenu">
                        <a href="#!" class="pc-link"><span class="pc-micon"><i class="fas fa-cog"></i></span><span
                                class="pc-mtext">Paramètre</span></a>
                        <ul class="pc-submenu">
                            <li class="pc-item"><a class="pc-link" href="{{ route('pays.index') }}"><i
                                        class="fas fa-globe-americas"></i> Pays</a>
                            <li class="pc-item"><a class="pc-link" href="{{ route('serie.index') }}"> <i
                                        class="fas fa-clipboard-list"></i> Série</a></li>
                            <li class="pc-item"><a class="pc-link" href="{{ route('region.index') }}"><i
                                        class="fas fa-warehouse"></i> Province</a></li>
                    </li>{{-- <li class="pc-item"><a class="pc-link" href="{{ route('pays.index') }}">pays</a></li> --}}
                    @if (auth()->check() && auth()->user()->is_admin == 1)
                        <li class="pc-item"><a class="pc-link" href="{{ route('list.register') }}"><i
                                    class="fas fa-user-cog"></i> Utilisateur</a></li>
                    @endif
                </ul>
                </li>

                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link"><span class="pc-micon"><i class="fas fa-trash"></i></span><span
                            class="pc-mtext">Archive</span></a>
                    <ul class="pc-submenu">
                        <li class="pc-item"><a class="pc-link" href="{{ route('bachelier.archive') }}"><i
                                    class="fas fa-trash"></i> Fiche Jaune</a>
                        </li>
                        <li class="pc-item"><a class="pc-link" href="{{ route('universitaire.archive') }}"><i
                                    class="fas fa-trash"></i> Fiche
                                Rose</a></li>
                    </ul>
                </li>

                </ul>
                @auth
                    <div class="pc-navbar-card bg-primary rounded">
                        <h4 class="text-white">{{ Auth::user()->name }}</h4>
                        <p class="text-white opacity-75">Bienvenue</p>
                    </div>
                @endauth
            </div>
        </div>
    </nav>
    <!-- [ Sidebar Menu ] end -->



    <!-- [ Main Content ] start -->
    <div class="pc-container ">
        <div class="pc-content">
            <!-- [ Main Content ] start -->
            <div class="row ">
                @yield('search')
                @yield('content')
            </div>
            <!-- [ Main Content ] end -->
        </div>
    </div>
    <!-- [ Main Content ] end -->
    <footer class="pc-footer">
        <div class="footer-wrapper container-fluid">
            <div class="row">
                <div class="col">
                    <p class="m-0">Copyright &copy; <a href="{{ route('client') }}" target="_blank">site web</a>
                    </p>
                </div>
                <div class="col-auto">
                    <ul class="list-inline footer-link mb-0">
                        <li class="list-inline-item"><a href="https://codedthemes.com/" target="_blank">Home</a></li>
                        <li class="list-inline-item"><a href="https://codedthemes.com/privacy-policy/"
                                target="_blank">Bourse
                                extérieur</a></li>
                        <li class="list-inline-item"><a href="{{ route('client') }}" target="_blank">MESUPRES</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <div class="modal fade" id="staticBackdropDeconnecter" tabindex="-1"
        aria-labelledby="staticBackdropDeconnecterLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header text-primary">
                    <h5 class="modal-title text-center w-100" id="staticBackdropDeconnecterLabel">Déconnexion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('auth.logout') }}" method="post">
                    @method('delete')
                    @csrf
                    <div class="modal-body">
                        <div class="container">
                            @auth
                                <div class="row mb-3">
                                    <h6 class="text-center">{{ Auth::user()->name }}</h6>
                                </div>
                            @endauth
                            <div class="row">
                                <p class="text-center">Êtes-vous sûr de vouloir vous déconnecter ?</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-danger border rounded-5 me-2" data-bs-dismiss="modal">
                            <i class="far fa-window-close"></i> Non
                        </button>
                        <button type="submit" class="btn btn-primary border rounded-5 ms-2">
                            <i class="fas fa-check"></i> Oui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection


@section('script')
    <script src="{{ asset('template/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('template/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('template/js/config.js') }}"></script>
    <script src="{{ asset('template/js/pcoded.js') }}"></script>
    <script src="{{ asset('js/dashbord/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/dashbord/script.js') }}"></script>
    <script src="{{ asset('js/exportation/verificaton.bacheliier.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#boutonImprimer').click(function() {
                var element = document.getElementById('imprimeDoc');
                if (element) {
                    var printWindow = window.open('', '_blank');
                    printWindow.document.write('<html><head><title>Fiche Jaune</title></head><body>');
                    printWindow.document.write(element.innerHTML);
                    printWindow.document.write('</body></html>');
                    printWindow.document.close();
                    printWindow.print();
                    printWindow.close();
                }
            });
        });
    </script>
@endsection

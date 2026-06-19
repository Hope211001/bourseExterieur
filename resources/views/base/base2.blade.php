@extends('layouts.header')
@section('nav')
    <div class="sidebar">
        <div class="logo-details">
            <i style="width: 60px;height:60px;">
                <img src="{{ asset('image/mesupres.png') }}" alt="" style="width: 100%; height:100%;">
            </i>
            <span class="logo_name">Bourse<br>Exterieure</span>
        </div>
        <div class="nav-links">
            <li>
                <a href="{{ route('admin') }}">
                    <i class="fas fa-home"></i>
                    <span class="link_name">Dashboard</span>
                </a>
            </li>
            <li class="dropdown">
                <a type="button" class=" text-white dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-trash-alt"></i>
                    <span class="link_name">Formulaire</span>
                </a>
                <ul class="dropdown-menu w-100 ">
                    <li class="row ">
                        <a class="dropdown-item text-white" href="{{ route('formulaire.bachelier') }}"><i
                                class="fas fa-trash-alt"></i> Bachelier</a>
                    </li>
                    <li class="row ">
                        <a class="dropdown-item text-white" href="{{ route('formulaire.universitaire') }}"><i
                                class="fas fa-trash-alt"></i>
                            Universitaire</a>
                    </li>
                </ul>
            </li>



            {{-- verification --}}
            <li class="dropdown">
                <a type="button" class=" text-white dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fab fa-whmcs"></i>
                    <span class="link_name">Vérification</span>
                </a>

                <ul class="dropdown-menu w-100 ">
                    <li class="row ">
                        <a class="dropdown-item text-white" href="{{ route('verifier.bachelier.index') }}"><i
                                class="fas fa-globe-americas"></i>
                            bachelier</a>
                    </li>
                    <li class="row ">
                        <a class="dropdown-item text-white" href="{{ route('verifier.universitaire.index') }}"><i
                                class="fas fa-globe-americas"></i>
                            universitaire</a>
                    </li>
                </ul>
            </li>


            {{-- validation --}}
            <li class="dropdown">
                <a type="button" class=" text-white dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fab fa-whmcs"></i>
                    <span class="link_name">Validation</span>
                </a>
                <ul class="dropdown-menu w-100 ">

                    <li class="row ">
                        <a class="dropdown-item text-white" href="{{ route('valider.bachelier.index') }}"><i
                                class="fas fa-globe-americas"></i>
                            bachelier</a>
                    </li>
                    <li class="row ">
                        <a class="dropdown-item text-white" href="{{ route('valider.universitaire.index') }}"><i
                                class="fas fa-globe-americas"></i>
                            universitaire</a>
                    </li>
                </ul>
            </li>


            {{-- confirmation --}}
            <li class="dropdown">
                <a type="button" class=" text-white dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fab fa-whmcs"></i>
                    <span class="link_name">Confirmation</span>
                </a>
                <ul class="dropdown-menu w-100 ">

                    <li class="row ">
                        <a class="dropdown-item text-white" href="{{ route('confirmer.bachelier.index') }}"><i
                                class="fas fa-globe-americas"></i>
                            bachelier</a>
                    </li>
                    <li class="row ">
                        <a class="dropdown-item text-white" href="{{ route('confirmer.universitaire.index') }}"><i
                                class="fas fa-globe-americas"></i>
                            universitaire</a>
                    </li>

                </ul>
            </li>


            {{-- parametre --}}
            <li class="dropdown">
                <a type="button" class=" text-white dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fab fa-whmcs"></i>
                    <span class="link_name">Paramètre</span>
                </a>
                <ul class="dropdown-menu w-100 ">

                    <li class="row ">
                        <a class="dropdown-item text-white" href="{{ route('pays.index') }}"> <i class="fas fa-road"></i>
                            Pays</a>
                    </li>
                    <li class="row ">
                        <a class="dropdown-item text-white" href="{{ route('region.index') }}"> <i class="fas fa-road"></i>
                            Region</a>
                    </li>
                    <li class="row ">
                        <a class="dropdown-item text-white" href="{{ route('langues.index') }}"><i
                                class="fas fa-sign-language"></i>Langues</a>
                    </li>
                </ul>
            </li>

        </div>
    </div>

    <!-- home-section -->
    <section class="home-section">
        <nav>
            <div class="sidebar-button">
                <i class="fas fa-bars sidebarBtn p-2" style="font-size: 30px;"></i>
                @yield('title')
            </div>

            {{-- <div class="profile-details">
                <img src="images/icons8_user_100px.png" alt="">
                <span class="admin_name">Fanantenana</span>
                <i class="fas fa-angle-down"></i>
            </div> --}}

            <div class="dropdown ">
                @auth
                    <button type="button" class=" text-white profile-details dropdown-toggle  border rounded-3 p-3"
                        data-bs-toggle="dropdown" style="background:#0A2558;">
                        <i class="fas fa-user text-white"></i>
                        <span class="admin_name text-white">{{ Auth::user()->name }}</span>
                    </button>
                    <div class="dropdown-menu">
                        <form class="nav-item d-flex justify-content-center" action="{{ route('auth.logout') }}"
                            method="post">
                            @method('delete')
                            @csrf
                            <i class="fas fa-power-off p-1 text-white"></i>
                            <button class="nav-link text-white" type="submit"> Se deconnecter</button>
                        </form>
                    </div>
                @endauth
            </div>
        </nav>

        <!-- home-content -->
        <div class="home-content">
            <div class="container-fluid">
                @yield('search')
                @yield('content')
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script src="{{ asset('/js/dashbord/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('/js/dashbord/script.js') }}"></script>

    {{-- pays --}}
    <script src="{{ asset('/js/pays/validation.js') }}"></script>
    <script src="{{ asset('/js/pays/modify.js') }}"></script>

    {{-- recherche verification --}}
    <script src="{{ asset('/js/recherche/universitaire/verification.js') }}"></script>
    <script src="{{ asset('/js/recherche/bachelier/verification.js') }}"></script>

    {{-- recherche validation --}}
    <script src="{{ asset('/js/recherche/universitaire/validation.js') }}"></script>
    <script src="{{ asset('/js/recherche/bachelier/validation.js') }}"></script>

    {{-- recherche confirmation --}}
    <script src="{{ asset('/js/recherche/bachelier/confirmation.js') }}"></script>
@endsection()

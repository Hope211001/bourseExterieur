@extends('layouts.header3')

@section('content')
    <div class="formulaire container p-1 w-100 w-md-100 justify-content-center align-items-center">

        <form onsubmit="return false;"
            class="border rounded-5 w-50 w-lg-50 w-100 w-lg-100 shadow p-3 mb-3 sous-formulaire mx-auto" id="myForm"
            action="{{ route('bachelier.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')
            <div class="m-3">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger  alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @yield('candidat')
                @yield('bachelier')
                @yield('formation')
                @yield('langues')
                @yield('piece')
                @yield('demande')
                <!-- Boutons de navigation -->
                <div class="d-flex justify-content-between mt-3">
                    <button class="btn btn-primary bachelier-precedent" type="button" id="precedentBtn"><i
                            class="fas fa-arrow-left"></i> Précédent</button>
                    <button class="btn btn-primary bachelier-suivant" type="button" id="suivantBtn">Suivant <i
                            class="fas fa-arrow-right" id="icon"></i></button>
                    <button type="button" class="btn btn-primary" id="submitBtn" style="display: none;"
                        data-bs-toggle="modal" data-bs-target="#exampleModalEng">
                        Enregistrer <i class="fas fa-save"></i>
                    </button>
                </div>
            </div>
            <!-- Modal -->
            <div class="modal fade" id="exampleModalEng" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">

                            <h5 class="modal-title text-primary" id="exampleModalLabel">DEMANDE DE BOURSE</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body " id="textQuestion">
                            Voulez-vous enregistrer ce demande bourse?
                        </div>
                        <div class="modal-footer" id="btn-oui-non">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                                id="btn-ferme-modal">Non</button>
                            <button class="btn btn-primary" type="submit" id="submitBtn" onclick="soumettre()">Oui</button>
                        </div>

                        <button class="btn btn-primary  mx-auto mb-3" id="chargement-icon" type="button"
                            style="display: none;" disabled>
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            Demande en cours...
                        </button>

                    </div>
                </div>
            </div>

            <!-- Modal -->
        </form>
        {{-- @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif --}}

    </div>

    <script>
        function adjustFormWidth() {
            var form = document.getElementById('myForm');
            var container = document.querySelector('.formulaire');

            if (window.innerWidth < 992) { // Taille d'écran à partir de laquelle le formulaire prendra 100% de largeur
                form.classList.remove('w-50', 'w-lg-50');
                form.classList.add('w-100', 'w-lg-100');
                container.classList.add('pt-5');
            } else {
                form.classList.remove('w-100', 'w-lg-100');
                form.classList.add('w-50', 'w-lg-50');
                container.classList.remove('pt-5');
            }
        }

        window.addEventListener('resize', adjustFormWidth);
        adjustFormWidth(); // Appeler la fonction au chargement de la page pour ajuster la largeur initiale du formulaire
    </script>

    @yield('script')
    <script src="{{ asset('js/formulaire/bachelier/demande.js') }}"></script>
@endsection

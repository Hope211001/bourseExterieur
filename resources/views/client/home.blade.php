@extends('layouts.headerClient')


{{-- body --}}
@section('content')
    <!-- Header Start -->
    <div class="container-fluid bg-primary mb-5 d-flex align-items-center justify-content-center "
        style="width: 100vw; height:99vh; background: url('{{ asset('image/home3.jpg') }}');
   background-repeat: no-repeat; background-size: cover; background-position:center;">
        <div class="row pt-3 align-items-center" style="background: rgba(2, 2, 2, 0.199); width: inherit;height: inherit;">
            <div class="col-lg-6 text-center text-lg-left">
                @if (Session::has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ Session::get('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <script>
                        document.getElementById("chargement-icon-rose").style.display="none";
                        window.onload = function() {
                            location.reload();
                        };
                    </script>
                @endif
                @if (Session::has('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ Session::get('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <h3 class="display-5 font-weight-bold text-white animated">
                    Investissez dans votre avenir avec des bourses extérieures</h3>
                <p class="display-10 text-white mb-4 m-5">
                    Votre avenir commence ici. Explorez nos bourses d'études et découvrez comment vous pouvez financer votre
                    éducation.
                </p>
                <a href="{{ route('formulaire') }}"
                    class="border border-primary rounded-5 btn btn-primary mt-1 py-3 px-5"><i class="fas fa-pen"></i>
                    S'inscrire</a>
            </div>

        </div>
    </div>
    <!-- Header End -->

    <!-- Blog Start -->
    <div class="container-fluid pt-5">
        <div class="container">
            <div class="text-center pb-2">
                <p class="section-title px-5">
                    <span class="px-2">Offre récent</span>
                </p>
                <h1 class="mb-4 text-primary">Offre de bourse d'études universitaire</h1>
                <p class="m-3 pl-5 pr-5 pb-5">
                    Contribuez à changer le monde. Notre programme de bourses d'études vise à soutenir les étudiants engagés
                    à créer un impact positif sur la société. Cette bourse est spécifiquement destinée aux diplômés d'au
                    moins une licence. Veillez à respecter les conditions requises, notamment en complétant préalablement
                    une fiche
                    rose pour soumettre votre demande de candidature. Votre demande reste valable pendant une période de
                    deux ans, après quoi vous pourrez renouveler votre demande.
                </p>
            </div>

            <div class="row pb-3">
                @if ($bachelier->isEmpty())
                    <p>Aucun pays dans l'Admin</p>
                @else
                    <table>
                        @foreach ($bachelier as $item)
                            <div class="col-lg-4 mb-4">
                                <div class="card border-0 shadow-sm mb-2">
                                    <div class="card-body text-white text-center bourse2 border rounded-5"
                                        style="height:55vh;">

                                        <h4 class="text-center ">{{ $item->pays->PAYS }}</h4>
                                        <hr>
                                        <div style="height:60%;">
                                            {{-- <div class="d-flex justify-content-center mb-3">
                                            <small class="mr-3 "><i class="fa fa-plus text-light"></i>
                                                Condition</small>
                                        </div> --}}
                                            <ul style="list-style: none;">
                                                @if (!empty($item->DIPLOME))  
                                                    <li>
                                                        <h6>Diplome :</h6>
                                                        <h6>{{ $item->DIPLOME }}</h6>
                                                    </li>
                                                @endif
                                                @if (!empty($item->FILIERE))
                                                    <li>
                                                        <h6>Filière :</h6>
                                                        <h6>{{ $item->FILIERE }}</h6>
                                                    </li>
                                                @endif
                                                @if (!empty($item->AGE))
                                                    <li>
                                                        <h6>Agé :</h6>
                                                        <h6>{{ $item->AGE }}</h6>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <form action="{{ route('voir.plus') }}" method="GET">
                                                @csrf
                                                <input type="hidden" name ="formulaire_jaune" value="1">
                                                <input type="hidden" name ="voir_id" value="{{ $item->id }}">
                                                <button type="submit"
                                                    class="border rounded-5 btn btn-outline-light px-4 mx-auto my-2"><i
                                                        class="fas fa-eye"></i> Voir plus</button>
                                            </form>
                                            <form action="{{ route('formulaire.bachelier') }}" method="GET">
                                                @csrf
                                                <input type="hidden" name ="bachelier_id" value="{{ $item->id }}">
                                                <input type="hidden" name ="bachelier_pays"
                                                    value="{{ $item->pays->PAYS }}">
                                                <input type="hidden" name ="bachelier_diplome"
                                                    value="{{ $item->DIPLOME }}">
                                                <input type="hidden" name ="bachelier_filiere"
                                                    value="{{ $item->FILIERE }}">
                                                <input type="hidden" name ="bachelier_age" value="{{ $item->AGE }}">
                                                <button type="submit"
                                                    class="border rounded-5 btn btn-outline-light px-4 mx-auto my-2"><i
                                                        class="fas fa-pen"></i> S'inscrire</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </table>
                    {{ $bachelier->links('vendor.pagination.bootstrap-5') }}
                @endif
            </div>

        </div>
    </div>
    <!-- Blog End -->

    <!-- Class Start -->
    <div class="container-fluid pt-5">
        <div class="container">
            <div class="text-center pb-2">
                <p class="section-title px-5">
                    <span class="px-2">Catégorie</span>
                </p>
                <h1 class="mb-4 text-primary">Catégorie de bourse</h1>
            </div>
            <div class="row">

                <div class="col-lg-6 mb-5">
                    <div class="card border-0 bg-light shadow-sm pb-2">
                        <img class="card-img-top mb-2" src="{{ asset('image/autre3.jpg') }}" alt="" />
                        <div class="card-body text-center">
                            <h4 class="card-title">Offre de bourse d'études universitaire</h4>
                            <p class="card-text">
                                Si vous êtes titulaire d'un diplôme de baccalauréat, vous pouvez simplement poursuivre votre
                                inscription en cliquant ci-dessous.
                            </p>
                        </div>
                        <hr>
                        <div class="d-flex">
                            <a href="{{ route('formulaire') }}" class="btn btn-secondary px-4 mx-auto mb-4"><i
                                    class="fas fa-plus"></i> plus info</a>
                            <a href="{{ route('formulaire.bachelier') }}" class=" btn btn-primary px-4 mx-auto mb-4"><i
                                    class="fas fa-pen"></i> S'inscrire</a>
                        </div>
                        <hr>
                    </div>
                </div>

                <div class="col-lg-6 mb-5">
                    <div class="card border-0 bg-light shadow-sm pb-2">
                        <img class="card-img-top mb-2" src="{{ asset('image/universitaire.jpg') }}" alt="" />
                        <div class="card-body text-center">
                            <h4 class="card-title">Offre de bourse de Formation Post universitaire</h4>
                            <p class="card-text">
                                Si vous êtes titulaire d'un diplôme de licence, de master ou de doctorat, vous pouvez
                                procéder à
                                votre inscription en cliquant ci-dessous.
                            </p>
                        </div>
                        <hr>
                        <div class="d-flex">
                            <a href="{{ route('formulaire') }}" class="btn btn-secondary px-4 mx-auto mb-4"><i
                                    class="fas fa-plus"></i> Plus info</a>
                            <a href="{{ route('formulaire.universitaire') }}"
                                class="btn btn-primary px-4 mx-auto mb-4"><i class="fas fa-pen"></i>S'inscrire</a>
                        </div>
                        <hr>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Class End -->

    <!-- Blog Start -->
    <div class="container-fluid pt-5">
        <div class="container">
            <div class="text-center pb-2">
                <p class="section-title px-5">
                    <span class="px-2">Offre récent</span>
                </p>
                <h1 class="mb-4 text-primary">Offre de bourse de formation post universitaire</h1>
                <p class="m-3 pl-5 pr-5 pb-5">
                    Cette bourse est
                    spécifiquement destinée aux titulaires d'un diplôme de baccalauréat. Il est impératif de respecter les
                    conditions requises, notamment en remplissant préalablement une fiche jaune pour soumettre une demande
                    de candidature. Votre demande reste valide pendant une période de deux ans, après quoi vous pouvez
                    renouveler votre demande.
                </p>
            </div>

            <div class="row pb-3">
                @if ($universitaire->isEmpty())
                    <p>Aucun pays dans l'Admin</p>
                @else
                    <table>
                        @foreach ($universitaire as $item)
                            <div class="col-lg-4 mb-4">
                                <div class="card border-0 shadow-sm mb-2">
                                    <div class="card-body text-center text-light bourse2 shadow border rounded-5"
                                        style="height:55vh;">

                                        <h4 class="text-center">{{ $item->pays->PAYS }}</h4>
                                        <hr>
                                        <div style="height:60%;">

                                            <ul style="list-style: none;">
                                                @if (!empty($item->DIPLOME))
                                                    <li>
                                                        <h6>Diplome :</h6>
                                                        <h6> {{ $item->DIPLOME }}</h6>
                                                    </li>
                                                @endif
                                                @if (!empty($item->FILIERE))
                                                    <li>
                                                        <h6>Filière :</h6>
                                                        <h6> {{ $item->FILIERE }}</h6>
                                                    </li>
                                                @endif
                                                @if (!empty($item->AGE))
                                                    <li>
                                                        <h6>Agé : </h6>
                                                        <h6>{{ $item->AGE }}</h6>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <form action="{{ route('voir.plus') }}" method="GET">
                                                @csrf
                                                <input type="hidden" name ="formulaire_rose" value="1">
                                                <input type="hidden" name ="voir_id" value="{{ $item->id }}">
                                                <button type="submit"
                                                    class="btn btn-outline-light px-4 mx-auto my-2 border rounded-5"><i
                                                        class="fas fa-eye"></i> Voir plus</button>
                                            </form>
                                            <form action="{{ route('formulaire.universitaire') }}" method="GET">
                                                @csrf
                                                <input type="hidden" name ="universitaire_id" value="{{ $item->id }}">
                                                <input type="hidden" name ="universitaire_pays"
                                                    value="{{ $item->pays->PAYS }}">
                                                <input type="hidden" name ="universitaire_diplome"
                                                    value="{{ $item->DIPLOME }}">
                                                <input type="hidden" name ="universitaire_filiere"
                                                    value="{{ $item->FILIERE }}">
                                                <input type="hidden" name ="universitaire_age"
                                                    value="{{ $item->AGE }}">
                                                <button type="submit"
                                                    class="btn btn-outline-light px-4 mx-auto my-2 border rounded-5"><i
                                                        class="fas fa-pen"></i> S'inscrire</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </table>
                    {{ $universitaire->links('vendor.pagination.bootstrap-5') }}
                @endif
            </div>

        </div>
    </div>
    <!-- Blog End -->

    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <img class="img-fluid rounded mb-5 mb-lg-0" src="{{ asset('image/autre4.jpg') }}" alt="" />
                </div>
                <div class="col-lg-7">
                    <p class="section-title pr-5">
                        <span class="pr-2">A propos de nous</span>
                    </p>
                    <h1 class="mb-4 text-primary">Meilleure bourses etrangères </h1>
                    <p>
                        Nous nous engageons à aider les étudiants à réussir. Nos bourses d'études sont conçues pour soutenir
                        les étudiants talentueux et dévoués.
                    </p>
                    <div class="row pt-2 pb-4">
                        <div class="col-6 col-md-4">
                            <img class="img-fluid rounded" src="{{ asset('image/universitaire2jpg.jpg') }}"
                                alt="" />
                        </div>
                        <div class="col-6 col-md-8">
                            <ul class="list-inline m-0">
                                <li class="py-2 border-top border-bottom">
                                    <i class="fa fa-check text-primary mr-3"></i>Assurer votre avenir
                                </li>
                                <li class="py-2 border-bottom">
                                    <i class="fa fa-check text-primary mr-3"></i> Trouvez la bourse d'études qui vous
                                    convient
                                </li>
                                <li class="py-2 border-bottom">
                                    <i class="fa fa-check text-primary mr-3"></i>Bourses Gouvernementales
                                </li>
                            </ul>
                        </div>
                    </div>
                    <a href="{{ route('formulaire') }}" class="btn btn-primary mt-2 py-2 px-4"><i
                            class="fas fa-plus"></i> Lire plus</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->
    <script>
        // Masquer le spinner
        document.getElementById('chargement-icon-rose').style.display = 'none';
        // Afficher le bouton "Oui/Non"
        document.getElementById('btn-oui-non-rose').style.display = 'inline-block';
        // Masquer le spinner
        document.getElementById('chargement-icon').style.display = 'none';
        // Afficher le bouton "Oui/Non"
        document.getElementById('btn-oui-non').style.display = 'inline-block';
    </script>




@endsection

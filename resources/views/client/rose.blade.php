@extends('layouts.headerClient')


@section('content')

    <!-- Header Start -->
    <div class="container-fluid bg-primary2 mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
            <h3 class="display-3 font-weight-bold text-white">Liste offre de bourse</h3>
            <div class="d-inline-flex text-white">
                <p class="m-0"><a class="text-white" href="{{route('client')}}">précedent</a></p>
                <p class="m-0 px-2">/</p>
                <p class="m-0">Pour le fiche rose</p>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- Blog Start -->
    <div class="container-fluid pt-5">
        <div class="container">
            <div class="text-center pb-2">
                <h1 class="mb-4">Offre de bourse de formation post universitaire</h1>
                <p class="m-3 pl-5 pr-5 pb-5">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam atque natus
                    doloremque magni voluptatem
                    perspiciatis perferendis architecto quibusdam reprehenderit obcaecati in nostrum distinctio facilis
                    error optio minus dolore suscipit tenetur vitae rerum sequi temporibus aliquam, molestiae numquam. In,
                    omnis possimus?</p>
            </div>

            <div class="row pb-3">
                @if ($universitaire->isEmpty())
                    <p>Aucun pays dans l'Admin</p>
                @else
                    @foreach ($universitaire as $item)
                        <div class="col-lg-4 mb-4">
                            <div class="card border-0 shadow-sm mb-2">
                                <div class="card-body shadow bourse border rounded-5" style="height:60vh;">

                                    <h4 class="text-center text-primary">{{ $item->pays->PAYS }}</h4>
                                    <hr>
                                    <div style="height:65%;">
                                        <div class="d-flex justify-content-center mb-3">
                                            <small class="mr-3"><i class="fa fa-plus"></i>
                                                Condition</small>
                                        </div>
                                        <ul>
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
                                    <form action="{{ route('formulaire.universitaire') }}" method="GET">
                                        @csrf 
                                        <input type="hidden" name ="universitaire_id" value="{{ $item->id }}">
                                        <input type="hidden" name ="universitaire_pays" value="{{  $item->pays->PAYS  }}">
                                        <input type="hidden" name ="universitaire_diplome" value="{{  $item->DIPLOME }}">
                                        <input type="hidden" name ="universitaire_filiere" value="{{  $item->FILIERE }}">
                                        <input type="hidden" name ="universitaire_age" value="{{  $item->AGE }}">
                                        <button type="submit" class="btn btn-primary px-4 mx-auto my-2"><i class="fas fa-pen"></i> S'inscrire</button>
                                    </form>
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

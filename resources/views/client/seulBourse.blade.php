@extends('layouts.headerClient')


@section('content')

    <!-- Header Start -->
    <div class="container-fluid bg-primary2 mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center text-center" style="min-height: 50px">
            <p>infromation sur cette bourse</p>
        </div>
    </div>
    <!-- Header End -->

    <!-- Blog Start -->
    <div class="container-fluid pt-5">
        <div class="container">

            <div class="row pb-3 d-flex flex-wrap align-items-center justify-content-center">
                @if (empty($bourse))
                    <p>Aucun pays dans l'Admin</p>
                @else
                    <div class="col-lg-4 mb-4">
                        <div class="card border-0 shadow-sm mb-2">
                            <div class="card-body shadow bourse2 border rounded-5" style="height:60vh;">

                                <h4 class="text-center text-white">{{ $bourse->pays->PAYS }}</h4>
                                <hr>
                                <div style="height:60%;">
                                    <div class="d-flex justify-content-center mb-3">
                                        <small class="mr-3 text-white"><i class="fa fa-plus text-light"></i>
                                            Condition</small>
                                    </div>
                                    <ul class="text-white">
                                        @if (!empty($bourse->DIPLOME))
                                            <li>Diplome nécessaire : {{ $bourse->DIPLOME }}</li>
                                        @endif
                                        @if (!empty($bourse->FILIERE))
                                            <li>{{ $bourse->FILIERE }}</li>
                                        @endif
                                        @if (!empty($bourse->SANTE))
                                            <li>{{ $bourse->SANTE }}</li>
                                        @endif
                                        @if (!empty($bourse->LANGUES))
                                            <li>{{ $bourse->LANGUES }}</li>
                                        @endif
                                        @if (!empty($bourse->AGE))
                                            <li>{{ $bourse->AGE }}</li>
                                        @endif
                                        @if (!empty($bourse->AUTRE))
                                            <li>{{ $bourse->AUTRE }}</li>
                                        @endif
                                    </ul>
                                </div>
                                <div class="d-flex justify-content-between">
                                        <button class="btn btn-primary  px-4 mx-auto my-2" onclick="window.history.back()">
                                            Prédent <i class="fas fa-arrow-alt-circle-right"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>


        </div>
    </div>
    <!-- Blog End -->

@endsection

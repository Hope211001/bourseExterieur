@extends('layouts.headerClient')


@section('content')
    <!-- Header Start -->
    <div class="container-fluid bg-primary2 mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
            <h3 class="display-3 font-weight-bold text-white"> Contact</h3>
            <div class="d-inline-flex text-white">
                <p class="m-0"><a class="text-white" href="{{ route('client') }}">précedent</a></p>
                <p class="m-0 px-2">/</p>
                <p class="m-0">Voila nos constacts</p>
            </div>
        </div>
    </div>
    <!-- Header End -->
    <!-- Contact Start -->
    <div class="container-fluid pt-5">
        <div class="container">
            <div class="text-center pb-2">
                <p class="section-title px-5">
                    <span class="px-2">nos contacts</span>
                </p>
                <h1 class="mb-4">Bourse éxterieure</h1>
            </div>
            <div class="row">
                <div class="col-lg-7 mb-5"
                    style=" background: url('{{ asset('image/bachelier.jpg') }}');
                background-size:cover;background-repeat:none;">
                </div>
                <div class="col-lg-5 mb-5">
                    <p>
                        Si vous avez besoin de plus d'informations, vous pouvez nous contacter directement. Nous espérons
                        que notre offre de bourse extérieure répondra à vos attentes.
                    </p>
                    <div class="d-flex">
                        <i class="fa fa-map-marker-alt d-inline-flex align-items-center justify-content-center bg-primary text-light rounded-circle"
                            style="width: 45px; height: 45px"></i>
                        <div class="pl-3">
                            <h5>Adresse</h5>
                            <p>Vous pouvez trouvez notre siège au CNTMAD Ankadifotsy</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <i class="fa fa-envelope d-inline-flex align-items-center justify-content-center bg-primary text-light rounded-circle"
                            style="width: 45px; height: 45px"></i>
                        <div class="pl-3">
                            <h5>Email</h5>
                            <p>info@example.com</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <i class="fa fa-phone-alt d-inline-flex align-items-center justify-content-center bg-primary text-light rounded-circle"
                            style="width: 45px; height: 45px"></i>
                        <div class="pl-3">
                            <h5>Phone</h5>
                            <p>+012 345 67890</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <i class="far fa-clock d-inline-flex align-items-center justify-content-center bg-primary text-light rounded-circle"
                            style="width: 45px; height: 45px"></i>
                        <div class="pl-3">
                            <h5>Opening Hours</h5>
                            <strong>Sunday - Friday:</strong>
                            <p class="m-0">08:00 AM - 05:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
@endsection

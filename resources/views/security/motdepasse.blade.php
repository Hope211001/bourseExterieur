<!DOCTYPE html>
<html lang="en">
<!-- [Head] start -->

<head>
    <title>Login | bourse exterieure</title>
    <!-- [Meta] -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description"
        content="Berry is made using Bootstrap 5 design framework. Download the free admin template & use it for your project." />
    <meta name="keywords"
        content="Berry, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template" />
    <meta name="author" content="CodedThemes" />

    <link rel="icon" href="{{ asset('template/images/favicon.svg') }}" type="image/x-icon" />
    <!-- [Google Font] Family -->
    {{-- <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap"
        id="main-font-link" /> --}}
    <!-- [Tabler Icons] https://tablericons.com -->
    <link rel="stylesheet" href="{{ asset('template/fonts/tabler-icons.min.css') }}" />
    <!-- [Material Icons] https://fonts.google.com/icons -->
    <link rel="stylesheet" href="{{ asset('template/fonts/material.css') }}" />
    <!-- [Template CSS Files] -->
    <link rel="stylesheet" href="{{ asset('css/style-preset.css') }}" id="preset-style-link" />
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}" id="main-style-link" />
    <script>
        window.history.pushState(null, null, window.location.href);
        window.onpopstate = function() {
            window.history.go(1);
        };
    </script>
</head>
<!-- [Head] end -->
<!-- [Body] Start -->
<!-- [ Pre-loader ] start -->
<div class="loader-bg">
    <div class="loader-track">
        <div class="loader-fill"></div>
    </div>
</div>
<!-- [ Pre-loader ] End -->

<div class="auth-main">
    <div class="auth-wrapper v3">
        <div class="auth-form">
            <div class="card my-5">
                <div class="card-body">
                    @if (Session::has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ Session::get('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                    @if (Session::has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ Session::get('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="d-flex justify-content-center">
                            <div class="auth-header">
                                <a href="#" class="d-flex justify-content-center w-100">
                                    <img src="{{ asset('image/logo.png') }}" style="width: 200px; height:100px;" />
                                </a>
                                <h2 class="text-secondary mt-2"><b> Bourse extérieure</b></h2>
                                <p class="f-16 mt-2">Reinitialiser votre mot de passe</p>
                            </div>
                        </div>

                    </div>

                    <form class="login-content w-100 " method="POST"
                        action="{{ route('user.reinitiliser', ['id' => $id]) }}">
                        @csrf
                        @method('PUT')
                        <div class="form-floating mb-3">
                            <input type="password" id="floatingInput"
                                class="form-control @error('password') is-invalid @enderror" name="nouveau" required
                                autocomplete="current-password">
                            @error('nouveau')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <label for="floatingInput">Nouveau Mot de passe</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" id="floatingInput"
                                class="form-control @error('password') is-invalid @enderror" name="nouveau" required
                                autocomplete="current-password">
                            @error('nouveau')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <label for="floatingInput">Confirmer Mot de passe</label>
                        </div>
                        <div class="d-grid text-center">
                            <button type="submit" class="btn btn-secondary mb-3">Réinitialiser</button>
                            <a href="{{ route('auth.login') }}" style="color: blue; text-decoration: underline;"
                                data-toggle="tooltip" data-placement="top" title="Cliquez ici pour annuler">
                                Annuler la réinitiliser
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

</div>




<!-- [ Main Content ] end -->

<!-- Required Js -->
<script src="{{ asset('template/js/plugins/popper.min.js') }}"></script>
<script src="{{ asset('template/js/plugins/simplebar.min.js') }}"></script>
<script src="{{ asset('template/js/plugins/bootstrap.min.js') }}"></script>
<script src="{{ asset('template/js/config.js') }}"></script>
<script src="{{ asset('template/js/pcoded.js') }}"></script>

</body>
<!-- [Body] end -->

</html>

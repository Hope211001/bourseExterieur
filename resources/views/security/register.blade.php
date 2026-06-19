@extends('base.base')
@section('content')
    <div class="container-fluid d-flex justify-content-center ">
        <form class="login-content p-5 shadow w-50 " method="POST" action="{{ route('post.register') }}">
            @if (Session::has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ Session::get('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @csrf
            <h1>MesSupreS</h1>
            <hr>
            <div class="form-login">
                <label for="password">Name</label>
                <input type="tet" id="name" class="form-control @error('name') is-invalid @enderror" name="name"
                    required>
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
                <div class="form-login">
                    <label for="email">Email</label>
                    <input type="text" id="email" class="form-control @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="form-login">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                        name="password" required autocomplete="current-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="form-login">
                    <label for="">Rôle</label>
                    <select name="utilisateur" id="" class="form-select">
                        <option value="1">Admin</option>
                        <option value="0">Utilisateur</option>
                    </select>
                </div>
                <div class="btn-login mt-3 gap-2 d-flex align-items-between justify-content-center">
                    <button type="submit" class="connecter btn btn-primary"><i class="fas fa-plus"></i>Ajouter</button>
                    <button class="btn btn-primary" onclick="window.history.back()">Précédent <i
                            class="fas fa-arrow-right"></i></button>
                </div>
        </form>
    </div>
@endsection

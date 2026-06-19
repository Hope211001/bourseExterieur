@extends('layouts.header')

@section('link')
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
@endsection

@section('nav')
    <div class="login">
        <form class="login-content" method="POST" action="{{ route('dologin') }}">
            @csrf
            <h1>MesSupreS</h1>
            <div class="form-login">
                <label for="email">Email</label>
                <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" name="email"
                    value="{{ old('email') }}" required autocomplete="email" autofocus>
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
            
            <div class="btn-login">
                <button type="submit" class="connecter">Se connecter</button>
            </div>
        </form>
    </div>
@endsection

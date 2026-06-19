@extends('base.base')
@section('title')
    <span class="dashbord">LANGUES</span>
@endsection
@section('content')
    <div class="container ">
        <form action="{{ route('langues.update', ['id' => encrypt($langue->id)]) }}" method="POST" class="w-50 shadow p-5">
            <h3>MODIFICATION LANGUES</h3>
            @csrf              
            <div class="form-group">
                <input value="{{ $langue->LANGUE }}" type="text" class="form-control mt-3 m-3" placeholder="entrer le langue" name="langues">
                @error("nom")
                    <p>{{ $message }}</p>
                @enderror
                <button type="submit" class="btn btn-success"><i class="fas fa-edit"></i>Modifier</button>
                <a class="btn btn-danger" href="{{ route('langues.index') }}"><i class="fas fa-arrow-right"></i> Annuler</a>
            </div>
        </form>
    </div>
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        {{-- Effacer l'erreur de la session --}}
        {{ session()->forget('error') }}
    @endif
@endsection

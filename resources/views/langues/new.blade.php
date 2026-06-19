@extends('base.base')
@section('title')
    <span class="dashbord">LANGUES</span>
@endsection
@section('content')
    <div class="container ">
        <form action="{{ route('langues.store') }}" method="POST" class="w-50 shadow p-5">
            <h3>AJOUTER UNE LANGUE</h3>
            @csrf              
            <div class="form-group">
                <input type="text" class="form-control mt-3 m-3" placeholder="entrer le langue" name="langues">
                @error("langues")
                    <p class="text-danger">{{ $message }}</p>
                @enderror
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Enregistrer</button>
                <a class="btn btn-danger" href="{{ route('langues.index') }}"><i class="fas fa-arrow-right"></i> Annuler</a>
            </div>
        </form>
    </div>
    @if (session('error2'))
        <div class="alert alert-danger">
            {{ session('error2') }}
        </div>
        {{-- Effacer l'erreur de la session --}}
        {{ session()->forget('error2') }}
    @endif
@endsection

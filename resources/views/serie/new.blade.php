@extends('base.base')
@section('title')
    <span class="dashbord">SERIE</span>
@endsection
@section('content')
    <div class="container ">
        @if (Session::has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <form action="{{ route('serie.store') }}" method="POST">
            @csrf
            <div class="container w-50 shadow p-5">
                <h3 class="mb-3">AJOUTER UNE SERIE</h3>
                <div class="row mb-3">
                    <input type="text" class="form-control" placeholder="entrer le série" name="serie"
                        value="{{ old('serie') }}" required>
                    <div class="invalid-feedback"></div>
                    @error('serie')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="row mb-3">
                    <select class="form-select form-control form-control-sm" name="type_serie" id="type_serie"
                        value="{{ old('type_serie') }}" required>
                        <option value="GENERALE">GENERALE</option>
                        <option value="TECHNIQUE">TECHNIQUE</option>
                    </select>
                </div>
                <div class="d-flex mb-3 justify-content-between gap-2">
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Enregistrer</button>
                    <a class="btn btn-danger" href="{{ route('serie.index') }}"><i class="fas fa-arrow-right"></i>
                        Annuler</a>
                </div>
            </div>
        </form>
    </div>
@endsection

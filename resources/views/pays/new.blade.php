@extends('base.base')
@section('title')
<h5 class="dashbord">LISTE PAYS<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt=""
    style="width: 30px; height:30px;">
</h5>
@endsection
@section('content')
    <div class="container ">
        @if (Session::has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <form action="{{ route('pays.store') }}" method="POST">
            @csrf
            <div class="container w-50 shadow p-5">
                <h3 class="mb-3">AJOUTER UN PAYS</h3>
                <div class="row mb-3">
                    <input type="text" class="form-control" placeholder="entrer le série" name="pays"
                        value="{{ old('pays') }}" required>
                    <div class="invalid-feedback"></div>
                    @error('pays')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="d-flex mb-3 justify-content-between gap-2">
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Enregistrer</button>
                    <a class="btn btn-danger" href="{{ route('pays.index') }}"><i class="fas fa-arrow-right"></i>
                        Annuler</a>
                </div>
            </div>
        </form>
    </div>
@endsection

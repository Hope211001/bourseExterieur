@extends('base.base')
@section('title')
    <span class="dashbord">SERIE</span>
@endsection
@section('content')
    <div class="container ">
        <div class="container ">
            @if (Session::has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ Session::get('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @else
                {{ session()->forget('error') }}
            @endif
            <form action="{{ route('serie.update', ['id' => encrypt($serie->id)]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="container w-50 shadow p-5">
                    <h3 class="mb-3">AJOUTER UNE SERIE</h3>
                    <div class="row mb-3">
                        <input type="text" class="form-control" placeholder="entrer le série" name="serie"
                            value="{{$serie->SERIE}}" required>
                        <div class="invalid-feedback"></div>
                        @error('serie')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="row mb-3">
                        <select name="type_serie" id="type_serie" class="form-select">
                            @if ($serie->TYPE === 'GENERALE')
                                <option value="GENERALE" selected>Générale</option>
                                <option value="TECHNIQUE">Technique</option>
                            @else
                                <option value="TECHNIQUE" selected>Technique</option>
                                <option value="GENERALE">Générale</option>
                            @endif
                        </select>
                    </div> 
                    <div class="d-flex mb-3 justify-content-between gap-2">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Modifier</button>
                        <a class="btn btn-danger" href="{{ route('serie.index') }}"><i class="fas fa-arrow-right"></i>
                            Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

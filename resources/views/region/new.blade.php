@extends('base.base')
@section('title')
    <span class="dashbord">REGION</span>
@endsection
@section('content')
    <div class="container d-flex justify-content-center align-items-center">
        <form action="{{ route('region.store') }}" method="POST" class="w-50 shadow p-5" class="form-content  shadow w-50 p-5 text-center" style="border-radius: 10px;">
            <h3>AJOUTER UNE REGON</h3>
            @csrf              
            <div class="form-group">
                <input type="text" class="form-control mt-3 m-3" placeholder="entrer le langue" name="region">
                @error("region")
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Enregistrer</button>
                <a href="{{ route('region.index') }}" class="btn btn-primary"> <i class="fas fa-arrow-right"></i> Annuler</a>
            </div>

        </form>
    </div>
@endsection

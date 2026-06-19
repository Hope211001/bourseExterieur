@extends('base.base')
@section('title')
    <h5 class="dashbord">LISTE REGION<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt=""
            style="width: 30px; height:30px;">
    </h5>
@endsection
@section('content')
    <div class="container d-flex justify-content-center align-items-center">
        <form action="{{ route('region.update', ['id' => encrypt($region->id)]) }}" method="POST" class="w-50 shadow p-5"
            class="form-content  shadow w-50 p-5 text-center" style="border-radius: 10px;">
            <h3>MODIFICATION D'UNE REGON</h3>
            @csrf
            @method('PUT')
            <div class="form-group">
                <input type="text" class="form-control mt-3 m-3" placeholder="entrer le langue" name="region"
                    value="{{ $region->PROVINCE }}">
                @error('region')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Confirmer</button>
                <a href="{{ route('region.index') }}" class="btn btn-primary"> <i class="fas fa-arrow-right"></i>
                    Annuler</a>
            </div>

        </form>
    </div>
@endsection

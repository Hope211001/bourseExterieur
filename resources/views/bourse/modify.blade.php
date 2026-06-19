@extends('base.base')
@section('title')
    <h5 class="dashbord">OFFRE DE BOURSE<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt=""
            style="width: 30px; height:30px;">
    </h5>
@endsection
@section('content')
    <div class="container d-flex align-items-center justify-content-center">
        <div class="border shadow w-50 p-4 " style="border-radius: 10px;background:#E3F2FD;">
            <h2 class="text-center">MODIFICATION</h2>

            <form id="formulairePays" action="{{ route('bourse.update', ['id' => encrypt($bourse->id)]) }}" method="POST"
                onsubmit="return confirm('Etes-vous sur de vouloir modifier cette bourse?');">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col">
                        <label for="pays" class="form-label">Nom de pays </label>
                        <select class="form-control @error('pays') is-invalid @enderror" name="pays">
                            <option value="{{ $bourse->pays_id }}">{{ $bourse->pays->PAYS }}</option>
                            @foreach ($pays as $item)
                                @if ($item->id !== $bourse->pays_id)
                                    <option value="{{ $item->id }}">{{ $item->PAYS }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('pays')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="fiche" class="form-label">Choisir le type de bourse</label>
                        <select name="fiche" id="fiche" class="form-select">
                            @if ($bourse->FICHE)
                                <option value="1" {{ $bourse->FICHE == 1 ? 'selected' : '' }}>Fiche Rose</option>
                                <option value="0">Fiche Jaune</option>
                            @else
                                <option value="1">Fiche Rose</option>
                                <option value="0" {{ $bourse->FICHE == 0 ? 'selected' : '' }}>Fiche Jaune</option>
                            @endif
                        </select>
                    </div>

                </div>
                <div class="row mb-3">
                    <div class="col ">
                        <label for="age" class="form-label">Age limite </label>
                        <input type="text" class="form-control @error('age') is-invalid @enderror" name="age"
                            value="{{ $bourse->AGE }}">
                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="sante" class="form-label">santé</label>
                        <input type="text" class="form-control @error('sante') is-invalid @enderror" name="sante"
                            value="{{ $bourse->SANTE }}">
                        @error('sante')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <textarea type="text" class="form-control @error('diplome') is-invalid @enderror" name="diplome" cols="30"
                            rows="5" placeholder="Déscription du diplome">{{ $bourse->DIPLOME }}</textarea>
                        @error('diplome')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <textarea type="text" class="form-control @error('filiere') is-invalid @enderror" name="filiere" cols="30"
                            rows="5" placeholder="Désciption du filière">{{ $bourse->FILIERE }}</textarea>
                        @error('filiere')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <textarea type="text" class="form-control @error('langues') is-invalid @enderror" name="langues" cols="30"
                            rows="5" placeholder="Déscription des connaissances linguistiques">{{ $bourse->LANGUES }}</textarea>
                        @error('sante')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <textarea type="text" name="autre" class="form-control" cols="30" rows="5"
                            placeholder="Autres informations">{{ $bourse->AUTRE }}</textarea>
                    </div>
                </div>

                <div class="col d-flex justify-content-between">
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Confirmer</button>
                    <button class="btn btn-primary" onclick="window.history.back()"> Annuler <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </form>

        </div>
    </div>
@endsection

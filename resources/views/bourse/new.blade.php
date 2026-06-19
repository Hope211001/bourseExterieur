@extends('base.base')
@section('title')
    <h5 class="dashbord">OFFRE DE BOURSE<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt=""
            style="width: 30px; height:30px;">
    </h5>
@endsection
@section('content')
    <div class="container d-flex align-items-center justify-content-center">
        <div class="border shadow w-50 p-4 text-primary" style="border-radius: 10px;background:#E3F2FD;">
            <h2 class="text-center">AJOUTER UNE BOURSE</h2>

            <form id="formulairePays" action="{{ route('bourse.store') }}" method="POST" onsubmit="return validationPays">
                @csrf
                <div class="row mb-3">
                    <div class="col">
                        <label for="pays" class="form-label">Choisir le pays donnateur</label>
                        <select class="form-control border border-primary @error('pays') is-invalid @enderror" name="pays">
                            @foreach ($listpays as $item)
                                <option value="{{ $item->id }}">{{ $item->PAYS }}</option>
                            @endforeach
                        </select>
                        @error('pays')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col ">
                        <label for="fiche" class="form-label">Choisir le type de bourse</label>
                        <select name="fiche" id="fiche" class="form-select border border-primary">
                            <option value="0">Fiche Jaune</option>
                            <option value="1">Fiche Rose</option>
                        </select>
                    </div>
                </div>
                <div class="row  mb-3">
                    <div class="col ">
                        <label for="age" class="form-label"> Age limite </label>
                        <input type="text" class="form-control border border-primary @error('age') is-invalid @enderror" name="age"
                            value="{{ old('age_limite') }}">
                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="sante" class="form-label">Condition santé</label>
                        <input type="text" class="form-control border border-primary @error('sante') is-invalid @enderror" name="sante"
                            value="{{ old('sante') }}">
                        @error('sante')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row  mb-3">
                    <div class="col">
                        <textarea  class="form-control border border-primary @error('diplome') is-invalid @enderror" name="diplome"
                            value="{{ old('diplome') }}" cols="30" rows="5" placeholder="Ecrire la Description de diplome "></textarea>
                        @error('diplome')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <textarea type="text-area" class="form-control border border-primary  @error('filiere') is-invalid @enderror" name="filiere"
                            value="{{ old('filiere') }}"  cols="30" rows="5" placeholder="Ecrire le description de filière"></textarea>
                        @error('filiere')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row  mb-3">
                    <div class="col">
                        <textarea type="text" name="autre" class="form-control border border-primary " cols="30" rows="5" placeholder="Ecrire autre information"></textarea>
                    </div>
                    <div class="col">
                        <textarea type="text" class="form-control border border-primary @error('langues') is-invalid @enderror" name="langues"
                            value="{{ old('langues') }}"cols="30" rows="5" placeholder="Ecrire les Connaissance linguistiques"></textarea>
                        @error('sante')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col d-flex justify-content-between">
                    <button type="button" class="btn btn-primary" 
                        data-bs-toggle="modal" data-bs-target="#modalBourse">
                        Enregistrer <i class="fas fa-save"></i>
                    </button>
                    <button class="btn btn-danger" onclick="window.history.back()"> Annuler <i
                            class="fas fa-arrow-right"></i></button>
                </div>
                <!-- Modal -->
                <div class="modal fade" id="modalBourse" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">

                                <h5 class="modal-title text-primary" id="exampleModalLabel">NOUVELLE BOURSE</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body " id="textQuestion">
                                Voulez-vous enregistrer cette bourse?
                            </div>
                            <div class="modal-footer" id="btn-oui-non">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                                    id="btn-ferme-modal">Non</button>
                                <button class="btn btn-primary" type="submit">Oui</button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>
@endsection

@extends('layouts.formulaire')
@section('candidat')
    <div class=" container-fluid  ">
        {{-- etape1 --}}
        <div class="row etape" id="etape1">

            <h3 class="text-center">BOURSE D'ETUDES</h3>

            <div class="row2">
                <label class="form-label">Nom :</label>
                <input type="text" class="form-control form-control-sm" name="nom" id="nom"
                    value="{{ old('nom') }}" required placeholder="Veuillez entrer votre nom">
                @error('nom')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
                <div class="invalid-feedback"></div>
            </div>

            <div class="row2">
                <label class="form-label">Prénom(s) :</label>
                <input type="text" class="form-control form-control-sm" name="prenom" id="prenom"
                    value="{{ old('prenom') }}" required placeholder="Veuillez entrer votre prénom">
                @error('prenom')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
                <div class="invalid-feedback"></div>

            </div>

            <div class="row2">
                <label class="form-label">date de naissance :</label>
                <input type="date" class="form-control form-control-sm" name="DN" id="DN"
                    value="{{ old('DN') }}" required placeholder="Veuillez entrer votre date de naissance">
                @error('DN')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
                <div class="invalid-feedback"></div>

            </div>

            <div class="row2">
                <label class="form-label">Lieu de naissance :</label>
                <input type="text" class="form-control form-control-sm" name="LN" id="LN"
                    value="{{ old('LN') }}" required placeholder="Veuillez entrer votre lieu de naissance">
                @error('LN')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
                <div class="invalid-feedback"></div>
            </div>
            <div class="row2">
                <label class="form-label">Votre âge:</label>
                <input type="number" class="form-control form-control-sm" name="age" id="age"
                    value="{{ old('age') }}" required readonly min="12" max="50"
                    placeholder="Veuillez entrer votre âge">

                @error('age')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- etape2 --}}

        <div class="row etape" id="etape2" style="display: none;">
            <h3 class="text-center">SUITE DU FORMULAIRE</h1>

                <div class="row2">
                    <label class="form-label">Adresse :</label>
                    <input type="text" class="form-control form-control-sm" name="adresse" value="Androndra"
                        id="adresse" value="{{ old('adresse') }}" required placeholder="Veuillez entrer votre adresse">
                    @error('adresse')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>

                </div>

                <div class="row2">
                    <label class="form-label">Numéro de téléphone :</label>
                    <input type="text" class="form-control form-control-sm" name="telc" id="telc"
                        placeholder="Veuillez entrer votre numéro de téléphone" value="{{ old('telc') }}" required>
                    @error('telc')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>
                </div>

                <div class="row2">
                    <label class="form-label">Numéro de téléphone urgent:</label>
                    <input type="text" class="form-control form-control-sm" name="telu" id="telu"
                        placeholder="Veuillez entrer votre numéro de téléphone (urgent)" value="{{ old('telu') }}" required>
                    @error('telu')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>

                </div>

                <div class="row2">
                    <label class="form-label">Adresse d'urgence</label>
                    <input type="text" class="form-control form-control-sm" name="adresseu" id="adresseu"
                        placeholder="Veuillez entrer votre adresse (urgence)." value="{{ old('adresseu') }}" required>
                    @error('adresseu')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>

                </div>

                <div class="row2">
                    <label class="form-label">Adresse e-mail :</label>
                    <input type="email" class="form-control form-control-sm" name="email" id ="email"
                        placeholder="Veuillez entrer votre adresse e-mail." value="{{ old('email') }}" required>
                    @error('email')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>
                </div>

        </div>

    </div>

    {{-- etape3 --}}
    <div class="row etape" id="etape3" style="display: none;">
        <h3 class="text-center">SUITE DU FORMULAIRE</h1>
            <div class="row2">
                <label class="form-label">Veuillez sélectionner votre genre:</label>
                <select class="form-select  form-select-sm" name="sexe" id="sexe"
                    value="{{ old('sexe') }}" required>
                    <option value="MASCULIN">Masculin</option>
                    <option value="FEMININ">Feminin</option>
                </select>
                @error('sexe')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="row2">
                <label class="form-label"> Veuillez sélectionner votre situation familiale: </label>
                <select class="form-select form-select-sm" name="SF" id="SF"
                    value="{{ old('SF') }}" required>
                    <option value="MARIE(E)">MARIE(E)</option>
                    <option value="DIVORCE(E)">DIVORCE(E)</option>
                    <option value="CELIBATAIRE">CELIBATAIRE</option>
                    <option value="VEU(F)(VE)">VEU(F)(VE)</option>
                </select>
                @error('SM')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="row2">
                <label class="form-label">Veuillez sélectionner votre nationalité: </label>
                <select class="form-select form-select-sm" name="nationalite" id="nationalite"
                    value="{{ old('nationalite') }}" required>
                    <option value="MALAGASY">Malagasy</option>
                    <option value="ETRANGERE">Etrangèr(e)</option>
                </select>
                @error('nationalite')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="row2">
                <label class="form-label">Nombre de frère et soeur :</label>
                <input type="text" class="form-control form-control-sm" name="nbrsf" id="nbrsf"
                    placeholder="Veuillez entrer le nombre de frères et sœurs.">
                @error('nbrsf')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="row2">
                <label class="form-label">Nom du Père :</label>
                <input type="text" class="form-control form-control-sm" name="nomP" id="nomP"
                    placeholder="Veuillez entrer le nom de votre père.">
                @error('nomP')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
    </div>
@endsection

{{-- etape4 --}}

@section('bachelier')
    <div class="container-fluid">
        <div class="row etape" id="etape4" style="display: none;">

            <h3 class="text-center">SUITE DU FORMULAIRE</h1>

                <div class="row2">
                    <label class="form-label">Profession du Père :</label>
                    <input type="text" class="form-control form-control-sm" name="profP" id="profP"
                        placeholder="Veuillez entrer la profession de votre père.">
                    @error('profP')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="row2">
                    <label class="form-label">Nom de la Mère :</label>
                    <input type="text" class="form-control form-control-sm" name="nomM" id="nomM"
                        placeholder="Veuillez entrer le nom de votre mère.">
                    @error('nomM')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="row2">
                    <label class="form-label">Prefession de Mère :</label>
                    <input type="text" class="form-control form-control-sm" name="profM" id="profM"
                        placeholder="Veuillez entrer la profession de votre mère.">
                    @error('profM')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="row2">
                    <label class="form-label">Nom du Tuteur :</label>
                    <input type="text" class="form-control form-control-sm" name="nomT" id="nomT"
                        placeholder="Veuillez entrer le nom de votre tuteur.">
                    @error('nomT')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="row2">
                    <label class="form-label">Profession du tuteur :</label>
                    <input type="text" class="form-control form-control-sm" name="profT" id="profT"
                        placeholder="Veuillez entrer la profession de votre tuteur.">
                    @error('profT')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

        </div>
    </div>

    {{-- etape5 --}}
    <div class="row etape" id="etape5" style="display: none;">
        <h3 class="text-center">BACCALAUREAT</h1>
            <div class="d-flex gap-1 flex-wrap">
                <label class="form-label">Veuillez choisir votre option du baccalauréat :</label>
                <label><input type="checkbox" id="checkbox1" checked> Générale </label>
                <label><input type="checkbox" id="checkbox2"> Téchnique</label>
            </div>

            <div id="select1">
                <select id="select1-field" class="form-select" name="">
                    @if (empty($generale))
                        <p>vide</p>
                    @else
                        @foreach ($generale as $item)
                            <option value="{{ $item->id }}">{{ $item->SERIE }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div id="select2" style="display: none;">
                <select id="select2-field" class="form-select" name="">
                    @if (empty($technique))
                        <p>vide</p>
                    @else
                        @foreach ($technique as $item)
                            <option value="{{ $item->id }}">{{ $item->SERIE }}</option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="row2">
                <label class="form-label">Veuillez sélectionner votre mention du baccalauréat: </label>
                <select class="form-select" name="bacc_mention" id="bacc_mention" value="{{ old('bacc_mention') }}"
                    required>
                    <option value="TRES BIEN">Très bien</option>
                    <option value="BIEN">bien</option>
                    <option value="ASSEZ BIEN">Assez bien</option>
                    <option value="PASSABLE">Pasable</option>
                </select>
            </div>
            <div class="row2">
                <Label class="form-label">Veuillez choisir l'année d'obtention du baccalauréat : </Label>
                <select id="yearSelect" class="form-select form-select-sm" name="bacc_annee">
                    <!-- Les options seront générées dynamiquement -->
                </select>
            </div>

            <div class="row2">
                <label class="form-label">Moyenne figurant sur le relevé de notes du baccalauréat:</label>
                <input type="text" class="form-control form-control-sm" name="moyenne_generale" id="moyenne_generale"
                    placeholder="entrer votre moyenne générale du bacc" value="{{ old('moyenne_generale') }}" required>
                <div class="invalid-feedback"></div>
                @error('moyenne_generale')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="row2">
                <label class="form-label">Baccalauréat obtenu à (lieu) :</label>
                <input type="text" class="form-control form-control-sm" name="bacc_lieu"
                    placeholder="Veuillez entrer le lieu ou vous avez obtenu le bacc" value="{{ old('bacc_lieu') }}"
                    requiredid="bacc_lieu">
                <div class="invalid-feedback"></div>
                @error('bacc_lieu')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <input type="hidden" value="{{ $baccalaureat->id }}" name="baccalaureat">
    </div>
@endsection


{{-- etape6 --}}
@section('formation')
    <div class="container-fluid etape etape-tableau p-3 text-center" id="etape6" style="display: none;">

        <div class="row">
            <h3 class="text-center">FORMATIONS SUIVIES</h3>

            <p>(Écrire la formation depuis la classe de seconde.) </p>
        </div>



        <div id="formationsContainer">
            <table class="table table-hover small">
                <thead>
                    <tr>
                        <th>Classe</th>
                        <th>Année scolaire</th>
                        <th>Etablissement</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td id="seconde" style="display: none;">
                            <select class="form-control form-control-sm" id="seconde1">
                                <option value="{{ $seconde->id }}">{{ $seconde->DIPLOME }}</option>
                            </select>
                        </td>
                        <td id="licence1" style="display: none;">
                            <select class="form-control form-control-sm" id="licence11">
                                <option value="{{ $licence1->id }}">{{ $licence1->DIPLOME }}</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="classe1_annee" id="classe1_annee"
                                class="form-control form-control-sm @error('classe1_annee') is-invalid @enderror"
                                value="{{ old('classe1_annee') }}">
                            @error('classe2_annee')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </td>
                        <td>
                            <input type="text" name="classe1_lieu" id="classe1_lieu"
                                class="form-control form-control-sm @error('classe1_lieu') is-invalid @enderror"
                                value="{{ old('classe1_lieu', 'LAA') }}">
                            @error('classe1_lieu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </td>
                    </tr>
                    <tr>
                        <td id="premiere" style="display: none;">
                            <select class="form-control form-control-sm" id="premiere1">
                                <option value="{{ $premiere->id }}">{{ $premiere->DIPLOME }}</option>
                            </select>
                        </td>
                        <td id="licence2" style="display: none;">
                            <select class="form-control form-control-sm" id="licence21">
                                <option value="{{ $licence2->id }}">{{ $licence2->DIPLOME }}</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="classe2_annee" id="classe2_annee"
                                class="form-control form-control-sm @error('classe2_annee') is-invalid @enderror"
                                value="{{ old('classe2_annee') }}">
                            @error('classe2_annee')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </td>
                        <td>
                            <input type="text" name="classe2_lieu" id="classe2_lieu"
                                class="form-control form-control-sm @error('classe2_lieu') is-invalid @enderror"
                                value="{{ old('classe2_lieu') }}">
                            @error('classe2_lieu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <button class="btn btn-success" id="ajouterFormation"><i class="fas fa-plus-circle"></i> Autre
                formation</button>
        </div>
        <input type="hidden" name="type_formation" value="PROFESSIONNEL">

        <!-- Modèle de formation caché pour le clonage -->
        <div class="autreFormation" style="display:none;">
            <div class="formation">
                <div class="container">
                    <div class="row mb-1">
                        <div class="col">
                            <input type="text" class="form-control form-control-sm" id="autre_formation"
                                placeholder="Diplôme">
                        </div>
                        <div class="col">
                            <input type="text" class="form-control form-control-sm" id="duree_formation"
                                placeholder="Année">
                        </div>
                        <div class="col">
                            <input type="text" class="form-control form-control-sm" id="lieu_formation"
                                placeholder="Lieu">
                        </div>
                        <div class="col m-auto">
                            <button type="button" class="btn btn-secondary btn-sm supprimerFormation"><i
                                    class="fas fa-trash"></i> supprimer</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection




{{-- etape7 --}}
@section('langues')
    <div class=" container-fluid etape etape-tableau p-3 text-center" id="etape7" style="display: none;">
        <div class="row">
            <h3>CONNAISSANCES LINGUISTIQUES</h3>
            <p>Actualiser vos compétences linguistiques</p>
        </div>
        <div id="languesContainer">

            <table class="table table-hover small">
                <thead>
                    <tr>
                        <th>Langue</th>
                        <th>Comprendre</th>
                        <th>Lire</th>
                        <th>Parler</th>
                        <th>Écrire</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            @if (empty($francais))
                                <p>Aucun langue</p>
                            @else
                                <input type="hidden" name="francais" id="francais"
                                    class="form-control form-control-sm" value="{{ $francais->id }}">Francais
                            @endif
                        </td>
                        </td>
                        <td>
                            <select name="francais_comprendre" class="form-select form-select-sm">
                                <option value="BIEN">Bien</option>
                                <option value="MOYEN">Moyen</option>
                                <option value="DIFFICILE">Difficile</option>
                            </select>
                        </td>
                        <td>
                            <select name="francais_lire" class="form-select form-select-sm">
                                <option value="BIEN">Bien</option>
                                <option value="MOYEN">Moyen</option>
                                <option value="DIFFICILE">Difficile</option>
                            </select>
                        </td>
                        <td>
                            <select name="francais_parler" class="form-select form-select-sm">
                                <option value="BIEN">Bien</option>
                                <option value="MOYEN">Moyen</option>
                                <option value="DIFFICILE">Difficile</option>
                            </select>
                        </td>
                        <td>
                            <select name="francais_ecrire" class="form-select form-select-sm">
                                <option value="BIEN">Bien</option>
                                <option value="MOYEN">Moyen</option>
                                <option value="DIFFICILE">Difficile</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            @if (empty($francais))
                                <p>Aucun langue</p>
                            @else
                                <input type="hidden" name="anglais" id="anglais" class="form-control form-control-sm"
                                    value="{{ $anglais->id }}">Anglais
                            @endif
                        </td>
                        <td>
                            <select name="anglais_comprendre" class="form-select form-select-sm">
                                <option value="BIEN">Bien</option>
                                <option value="MOYEN">Moyen</option>
                                <option value="DIFFICILE">Difficile</option>
                            </select>
                        </td>
                        <td>
                            <select name="anglais_lire" class="form-select form-select-sm">
                                <option value="BIEN">Bien</option>
                                <option value="MOYEN">Moyen</option>
                                <option value="DIFFICILE">Difficile</option>
                            </select>
                        </td>
                        <td>
                            <select name="anglais_parler" class="form-select form-select-sm">
                                <option value="BIEN">Bien</option>
                                <option value="MOYEN">Moyen</option>
                                <option value="DIFFICILE">Difficile</option>
                            </select>
                        </td>
                        <td>
                            <select name="anglais_ecrire" class="form-select form-select-sm">
                                <option value="BIEN">Bien</option>
                                <option value="MOYEN">Moyen</option>
                                <option value="DIFFICILE">Difficile</option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        {{-- button ajouter autre langues --}}
        <div class=" mt-3 ">
            <button class="btn btn-success" id="ajouterLangues"><i class="fas fa-plus-circle"></i> Autre langues</button>
        </div>

        <!-- Modèle de langue caché pour le clonage -->
        <div class="autreLangues " style="display:none;">
            {{-- autre langues --}}
            <div class="row langues">
                <div class="container border border-secondary rounded-2 p-3 mb-2">
                    <div class="row">
                        <input type="text" id="autre_langues"
                            placeholder="Veuillez entrer une autre langues que vous connaissez"
                            class="form-control form-control-sm">
                    </div>
                    <div class="row ">
                        <div class="col">
                            <label class="form-label">comprendre</label>
                            <select id="autre_comprendre" class="form-select form-select-sm">
                                <option value="BIEN"> bien</option>
                                <option value="MOYEN"> moyen</option>
                                <option value="DIFFICILE"> difficile</option>
                            </select>
                        </div>

                        <div class="col">
                            <label class="form-label">lire</label>
                            <select id="autre_lire" class="form-select form-select-sm">
                                <option value="BIEN"> bien</option>
                                <option value="MOYEN"> moyen</option>
                                <option value="DIFFICILE"> difficile</option>
                            </select>
                        </div>

                        <div class="col">
                            <label class="form-label">parler</label>
                            <select id="autre_parler" class="form-select form-select-sm">
                                <option value="BIEN"> bien</option>
                                <option value="MOYEN"> moyen</option>
                                <option value="DIFFICILE"> difficile</option>
                            </select>
                        </div>

                        <div class="col">
                            <label class="form-label">écrire</label>
                            <select id="autre_ecrire" class="form-select form-select-sm">
                                <option value="BIEN"> bien</option>
                                <option value="MOYEN"> moyen</option>
                                <option value="DIFFICILE"> difficile</option>
                            </select>
                        </div>
                        <div class="col m-auto">
                            <button type="button" class="btn btn-secondary btn-sm supprimerLangues">supprimer</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

{{-- etape8 --}}
@section('piece')
    <div class="row etape p-2 text-center" id="etape8" style="display: none;">
        <div class="row">
            <div class="d-flex flex-wrap justify-content-between">
                <div>
                    <h3>PIECES JOINTES</h3>
                </div>
                <div style="width:100px;height:100px">
                    <img class="border rounded-3 border-secondary" src="" alt="" id="placeImg"
                        style="width: 100%;height:100%;" accept="image/jpeg, image/png, image/jpg, application/pdf">
                </div>
            </div>
        </div>
        <div id="piecesContainer">
            <div class="container">
                <!-- Champ de téléchargement pour la photo du candidat -->
                <div class="row">
                    <label for="photo_candidat" class="form-label">Veuillez sélectionner votre photo:</label>
                    <div class="input-group">
                        <input type="file" class="form-control border border-primary" id="photo_candidat"
                            name="photo_candidat" accept="image/jpeg, image/png, image/jpg">
                    </div>
                </div>
                <div class="row">
                    <label for="photo_diplome" class="form-label">Veuillez sélectionner le diplôme de baccalauréat certifié :</label>
                    <div class="input-group">
                        <input type="file" class="form-control border border-primary" id="photo_diplome"
                            name="photo_diplome" accept="image/jpeg, image/png, image/jpg">
                    </div>
                </div>
                <div class="row">
                    <label for="photo_releve" class="form-label">Sélectionnez le relevé de notes du baccalauréat certifié :</label>
                    <div class="input-group">
                        <input type="file" class="form-control border border-primary" id="photo_releve"
                            name="photo_releve" accept="image/jpeg, image/png, image/jpg">
                    </div>
                </div>
                <div class="row">
                    <label for="photo_bulletin1" class="form-label"> Sélectionnez le bulletin de notes de la classe terminale:</label>
                    <div class="input-group">
                        <input type="file" class="form-control border border-primary" id="photo_bulletin1"
                            name="photo_bulletin1" accept="image/jpeg, image/png, image/jpg">
                    </div>
                </div>
                <div class="row">
                    <label for="photo_bulletin2" class="form-label">Selectionnez autre bulletion de notes dans classe terminale:</label>
                    <div class="input-group">
                        <input type="file" class="form-control border border-primary" id="photo_bulletin2"
                            name="photo_bulletin2" accept="image/jpeg, image/png, image/jpg, application/pdf">
                    </div>
                </div>
                <div class="row">
                    <label for="photo_copie" class="form-label">Sélectionnez votre certificat de naissance :</label>
                    <div class="input-group">
                        <input type="file" class="form-control border border-primary" id="photo_copie"
                            name="photo_copie" accept="image/jpeg, image/png, image/jpg">
                    </div>
                </div>

            </div>

        </div>

        {{-- button ajouter autre piece --}}
        <div class="col">
            <button class="btn btn-success" id="ajouterPiece"><i class="fas fa-plus-circle"></i> Autre pièce</button>
        </div>
        <!-- Modèle de autre pièce caché pour le clonage -->
        <div class="autrePiece" style="display:none;">
            <div class="row Piece ">
                <div class="row">
                    <div class="col-9">
                        <input class="custom-file" id="autre_img" type="file" alt="Aucune image sélectionnée"
                            accept="image/jpeg, image/png, image/jpg, application/pdf">
                    </div>
                    <div class="col-3">
                        <button type="button" class="btn btn-secondary btn-sm supprimerPiece"><i
                                class="fas fa-trash"></i> Supprimer</button>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection

{{-- Etape9 --}}
{{-- demande --}}
@section('demande')
    <div class="container-fluid etape" id="etape9" style="display: none;">

        <h3 class="text-center">DETAIL DE DEMANDE</h1>
            @if (Session::has('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    {{ Session::get('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row2">
                <label class="form-label">Veuillez sélectionner votre province d'origine : </label>
                <select name="province" id="province" class="form-select form-select-sm">
                    @foreach ($provinces as $item)
                        <option value="{{ $item->id }}">{{ $item->PROVINCE }}</option>
                    @endforeach
                </select>
            </div>

            @if ($bachelier_id)
                <div class="row bg-primary text-center   text-light rounded-2 m-3">
                    <input type="hidden" name="bourse_id" value="{{ $bachelier_id }}">
                    <h6 class="mt-3">Conditions nécessaires pour la bourse</h6>
                    <p>Pays : {{ $bachelier_pays }}</p>
                    <p>Diplome : {{ $bachelier_diplome }}</p>
                    <p>filiere : {{ $bachelier_filiere }}</p>
                    <p>limite d'âge : {{ $bachelier_age }}</p>
                </div>
                <div class="row">
                    <label class="form-label">Votre spécialité demandée :</label>
                    <input type="text" class="form-control form-control-sm" name="specialite_id"
                        placeholder="Entrer specialite" required>
                </div>
            @else
                <div class="row">
                    <p>Veuillez cocher la bourse demandée pour le pays et la spécialité : </p>
                    <!-- Boucle foreach pour afficher les bourses -->
                    @if (empty($bourseBachelier))
                        <p>aucune bourse</p>
                    @else
                        <!-- Début du tableau -->
                        <table class="table table-hover table-border small">
                            <thead>
                                <tr>
                                    <th>pays</th>
                                    <th>plus info</th>
                                    <th>spécialité</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Boucle foreach pour afficher les bourses -->
                                @foreach ($bourseBachelier as $bourse)
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input checkbox-bourse"
                                                    id="checkbox_bourse_{{ $bourse->id }}"
                                                    data-input-id="input_bourse_{{ $bourse->id }}"
                                                    value="{{ $bourse->id }}">
                                                <label class="form-check-label"
                                                    for="checkbox_bourse_{{ $bourse->id }}">{{ $bourse->pays->PAYS }}</label>
                                            </div>
                                        </td>
                                        <td>
                                            <a class="text-primary"
                                                href="{{ route('seul.bourse', ['id' => encrypt($bourse->id)]) }}"><i
                                                    class="fas fa-eye"></i></a>
                                        </td>
                                        <td>
                                            <input type="text" id="input_bourse_{{ $bourse->id }}"
                                                class="form-control form-control-sm" style="display: none;"
                                                placeholder="Entrer le spécialité choisie {{ $bourse->FILIERE }}">
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                        <!-- Fin du tableau -->
                    @endif
                </div>
                <input type="hidden" id="tablePays" name="tablePays">
            @endif

    </div>
@endsection




@section('script')
    {{-- jquery --}}
    <script src={{ asset('/js/jquery-3.6.0.min.js') }}></script>
    <script src={{ asset('/js/jquery.inputmask.bundle.min.js') }}></script>

    <script>
        $(document).ready(function() {
            var formationCount = 1;
            var languesCount = 1;

            // autre diplome
            $('#ajouterFormation').click(function() {
                var nouvelleFormation = $('.autreFormation').clone();
                nouvelleFormation.removeClass('autreFormation').show();

                // Modifier les attributs 'name' des champs pour inclure l'indice de formation
                nouvelleFormation.find('#autre_formation').attr('name', 'autre_formation[' +
                    formationCount + ']');
                nouvelleFormation.find('#duree_formation').attr('name', 'duree_formation[' +
                    formationCount + ']');
                nouvelleFormation.find('#lieu_formation').attr('name', 'lieu_formation[' + formationCount +
                    ']');

                // Ajouter la nouvelle formation au conteneur
                $('#formationsContainer').append(nouvelleFormation);

                // Gestionnaire de clic pour supprimer la formation
                nouvelleFormation.find('.supprimerFormation').click(function() {
                    $(this).closest('.formation').remove();
                });

                formationCount++; // Incrémenter le compteur pour la prochaine formation
            });

            // autre langues
            $('#ajouterLangues').click(function() {
                var nouvelleLangues = $('.autreLangues').clone();
                nouvelleLangues.removeClass('autreLangues').show();

                // Modifier les attributs 'name' des champs pour inclure l'indice de langues
                nouvelleLangues.find('#autre_langues').attr('name', 'autre_langues[' + languesCount + ']');
                nouvelleLangues.find('#autre_comprendre').attr('name', 'autre_comprendre[' + languesCount +
                    ']');
                nouvelleLangues.find('#autre_lire').attr('name', 'autre_lire[' + languesCount + ']');
                nouvelleLangues.find('#autre_parler').attr('name', 'autre_parler[' + languesCount + ']');
                nouvelleLangues.find('#autre_ecrire').attr('name', 'autre_ecrire[' + languesCount + ']');

                // Ajouter la nouvelle langues au conteneur
                $('#languesContainer').append(nouvelleLangues);

                // Gestionnaire de clic pour supprimer la langues
                nouvelleLangues.find('.supprimerLangues').click(function() {
                    $(this).closest('.langues').remove();
                });

                languesCount++; // Incrémenter le compteur pour la prochaine langues
            });


            //bourse
            var increment = 1;
            $('.checkbox-bourse').change(function() {
                var inputId = $(this).data('input-id');
                var inputElement = $('#' + inputId);

                if ($(this).is(':checked')) {
                    inputElement.show();
                    inputElement.attr('name', 'specialite[' + increment + ']');
                    $(this).attr('name', 'bourse[' + increment + ']');
                    increment++;
                } else {
                    inputElement.hide();
                    inputElement.removeAttr('name');
                    $(this).removeAttr('name');
                }
            });


            //autre piece
            var pieceCount = 1;

            $('#ajouterPiece').click(function() {
                var nouveaupiece = $('.autrePiece').clone();
                nouveaupiece.removeClass('autrePiece').show();

                // Modifier les attributs 'name' des champs pour inclure l'indice de pièce
                nouveaupiece.find('#autre_img').attr('name', 'autre_img[' + pieceCount + ']');

                // Ajouter la nouvelle pièce au conteneur
                $('#piecesContainer').append(nouveaupiece);

                // Gestionnaire de clic pour supprimer la pièce
                nouveaupiece.find('.supprimerPiece').click(function() {
                    $(this).closest('.Piece').remove();
                });

                pieceCount++; // Incrémenter le compteur pour la prochaine pièce
            });



            //chebox serie
            $("#checkbox1, #checkbox2").change(function() {
                if ($(this).is(":checked")) {
                    if ($(this).attr("id") === "checkbox1") {
                        $("#select1, #seconde, #premiere").show();
                        $("#select1-field").attr("name", "generale");
                        $("#seconde1").attr("name", "seconde");
                        $("#premiere1").attr("name", "premiere");
                        $("#checkbox2").prop("checked", false);
                        $("#select2, #licence1, #licence2").hide();
                        $("#select2-field").attr("name", "");
                        $("#licence11").attr("name", "");
                        $("#licence21").attr("name", "");
                    } else {
                        $("#select2, #licence1, #licence2").show();
                        $("#select2-field").attr("name", "technique");
                        $("#licence11").attr("name", "licence1");
                        $("#licence21").attr("name", "licence2");
                        $("#checkbox1").prop("checked", false);
                        $("#select1, #seconde, #premiere").hide();
                        $("#select1-field").attr("name", "");
                        $("#seconde1").attr("name", "");
                        $("#premiere1").attr("name", "");
                    }
                } else {
                    if ($(this).attr("id") === "checkbox1") {
                        $("#select1, #seconde, #premiere").hide();
                    } else {
                        $("#select2, #licence1, #licence2").hide();
                    }
                }
            });

            // Cocher la checkbox 1 par défaut
            $("#checkbox1").prop("checked", true);
            $("#checkbox1").trigger("change");


            //année
            // Obtenir l'année en cours
            var currentYear = new Date().getFullYear();

            // Ajouter les options au select dans l'ordre décroissant
            for (var year = currentYear; year >= 1960; year--) {
                $('#yearSelect').append('<option value="' + year + '">' + year + '</option>');
            }

        });
    </script>

    <script src={{ asset('/js/select2.min.js') }}></script>

    {{-- validation --}}
    <script src={{ asset('/js/validation/bachelier.js') }}></script>
    <script src={{ asset('/js/validation/formulaireBachelier.js') }}></script>


    {{-- demande enregistrer --}}
    <script src={{ asset('/js/formulaire/bachelier/demande.js') }}></script>
@endsection

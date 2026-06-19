@extends('layouts.universitaire')
@section('candidat')
    {{-- etape1 --}}

    <div class=" container-fluid  ">

        <div class="row etape" id="etape1">

            <h3 class="text-center">BOURSE DE FORMATION</h3 class="text-center">
            <div class="container">
                <div class="row">
                    <label class="form-label">Nom :</label>
                    <input type="text" class="form-control form-control-sm @error('nom') is-invalid @enderror"
                        name="nom" id="nom" value="{{ old('nom') }}" required placeholder="Veuillez entrer votre nom">
                    @error('nom')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>
                </div>
                <div class="row">
                    <label class="form-label">Prénom(s) :</label>
                    <input type="text" class="form-control form-control-sm @error('prenom') is-invalid @enderror "
                        name="prenom" id="prenom" value="{{ old('prenom') }}" required
                        placeholder="Veuillez entrer votre prénom">
                    @error('prenom')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>
                </div>
                <div class="row">
                    <label class="form-label">date de naissance :</label>
                    <input type="date" class="form-control form-control-sm @error('DN') is-invalid @enderror"
                        name="DN" id="DN" value="{{ old('DN') }}" required
                        placeholder="Entrer votre date de naissance">
                    @error('DN')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>
                </div>
                <div class="row">
                    <label class="form-label">Lieu de naissance :</label>
                    <input type="text" class="form-control form-control-sm @error('LN') is-invalid @enderror"
                        name="LN" id="LN" value="{{ old('LN') }}" required
                        placeholder="Veuillez entrer votre lieu de naissance">
                    @error('LN')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>
                </div>
                <div class="row">
                    <label class="form-label">Votre âge:</label>
                    <input type="text" class="form-control form-control-sm @error('age') is-invalid @enderror"
                        name="age" id="age" value="{{ old('age') }}" required readonly
                        placeholder="Veuillez entrer votre âge">
                    @error('age')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>
                </div>
            </div>
        </div>


        {{-- etape2 --}}

        <div class="row etape" id="etape2" style="display: none;">
            <h3 class="text-center">SUITE DU FORMULAIRE</h3 class="text-center">
            <div class="container">
                <div class="row">
                    <label class="form-label">Numéro de téléphone :</label>
                    <input type="text" class="form-control form-control-sm @error('telc') is-invalid @enderror"
                        name="telc" id="telc" value="{{ old('telc') }}"
                        placeholder="Veuillez entrer votre numéro de téléphone">
                    @error('telc')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>
                </div>

                <div class="row">
                    <label class="form-label">Numéro de téléphone urgent:</label>
                    <input type="text" class="form-control form-control-sm @error('telu') is-invalid @enderror"
                        name="telu" id="telu" value="{{old ('telu')}}"
                        placeholder="Veuillez entrer votre numéro de téléphone (urgent)">
                    @error('telu')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>
                </div>

                <div class="row">
                    <label class="form-label">Adresse d'urgence</label>
                    <input type="text" class="form-control form-control-sm" name="adresseu" id="adresseu"
                        value="{{old('adresseu')}}" placeholder="Veuillez entrer votre adresse (urgence).">
                    @error('adresseu')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>

                </div>

                <div class="row">
                    <label class="form-label">Adresse :</label>
                    <input type="text" class="form-control form-control-sm" name="adresse" value="{{old('adresse')}}"
                        id="adresse" placeholder="Veuillez entrer votre adresse">
                    @error('adresse')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>

                </div>
                <div class="row">
                    <label class="form-label">Adresse e-mail :</label>
                    <input type="email" class="form-control form-control-sm @error('DN') is-invalid @enderror"
                        name="email" id="email" value="{{ old('email') }}" placeholder="Veuillez entrer votre adresse e-mail.">
                    @error('email')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="invalid-feedback"></div>
                </div>
            </div>

        </div>


        {{-- etape3 --}}
        <div class="row etape" id="etape3" style="display: none;">
            <div class="container">
                <h3 class="text-center">SUITE DU FORMULAIRE</h3 class="text-center">
                <div class="row">
                    <label class="form-label">Choisir votre province d'origine :</label>
                    <select name="province" id="province" class="form-select form-select-sm">
                        @foreach ($provinces as $item)
                            <option value="{{ $item->id }}">{{ $item->PROVINCE }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <label class="form-label">Veuillez sélectionner votre genre :</label>
                    <select class="form-select form-select-sm" name="sexe" id="sexe">
                        <option value="MASCULIN">Masculin</option>
                        <option value="FEMININ">Feminin</option>
                    </select>
                    @error('sexe')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="row">
                    <label class="form-label">Veuillez sélectionner votre situation familiale: </label>
                    <select class="form-select form-select-sm" name="SF" id="SF">
                        <option value="MARIE(E)">MARIE(E)</option>
                        <option value="DIVORCE(E)">DIVORCE(E)</option>
                        <option value="CELIBATAIRE">CELIBATAIRE</option>
                        <option value="VEU(F)(VE)">VEU(F)(VE)</option>
                    </select>
                    @error('SM')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="row">
                    <label class="form-label">Veuillez sélectionner votre nationalité: </label>
                    <select class="form-select form-select-sm" name="nationalite" id="nationalite">
                        <option value="MALAGASY">Malagasy</option>
                        <option value="ETRANGERE">Etrangèr(e)</option>
                    </select>
                    @error('nationalite')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>


            </div>
        </div>

    </div>
@endsection



@section('universitaire')
    {{-- etape4 --}}

    <div class="row etape p-3" id="etape4" style="display: none;">

        <div class=" container-fluid ">
            <h3 class="text-center">SUITE DU FORMULAIRE</h3 class="text-center">

            <div class="row">
                <label class="form-label">Nom Conjoint :</label>
                <input type="text" class="form-control form-control-sm" name="nomC" id="nomC"
                    placeholder="Veuillez entrer le nom de votre Conjoint">
                @error('nomC')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="row">
                <label class="form-label">adresse de l'organisme employeur du Conjoint:</label>
                <input type="text" class="form-control form-control-sm" name="profC" id="profC"
                    placeholder="Veuillez entrer l'adresse de l'organisme employeur du Conjoint">
                @error('profC')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="row">
                <label class="form-label">Nombre d'enfant :</label>
                <input type="number" class="form-control form-control-sm" name="nbrenf" id="nbrenf"
                    placeholder="Veuillez entrer le nombre de votre enfant">
                @error('nbrenf')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="row">
                <label class="form-label">Nombre d'enfant à charger :</label>
                <input type="number" class="form-control form-control-sm" name="acharge" id="acharge"
                    placeholder="Veuillez enter le nombre d'enfant à charger">
                @error('acharge')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="row">
                <label class="form-label">Nombre d'enfant pour dont :</label>
                <input type="number" class="form-control form-control-sm" name="dont" id="dont"
                    placeholder="Veuillez entrer nombre d'enfant pour dont">
                @error('dont')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
        </div>

    </div>


    {{-- etape5 --}}
    <div class="row etape p-3" id="etape5" style="display: none;">
        <div class=" container-fluid ">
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

                <div class="row">
                    <label class="form-label">Veuillez sélectionner votre mention du baccalauréat: </label>
                    <select class="form-select form-select-sm" name="bacc_mention" id="bacc_mention" value="{{ old('bacc_mention') }}"
                        required>
                        <option value="TRES BIEN">Très bien</option>
                        <option value="BIEN">bien</option>
                        <option value="ASSEZ BIEN">Assez bien</option>
                        <option value="PASSABLE">Pasable</option>
                    </select>
                </div>

                <div class="row">
                    <Label class="form-label">Veuillez choisir l'année d'obtention du baccalauréat :  </Label>
                    <select id="yearSelect" class="form-select form-select-sm" name="bacc_annee">
                        <!-- Les options seront générées dynamiquement -->
                    </select>
                </div>

                <div class="row">
                    <label class="form-label">Baccalauréat obtenu à (lieu) :</label>
                    <input type="text" class="form-control form-control-sm" name="bacc_lieu"
                        value="{{ old('bacc_lieu') }}" required id="bacc_lieu_rose"
                        placeholder="Entrer le lieu que vous obténu le baccalauréat">
                    <div class="invalid-feedback"></div>
                    @error('bacc_lieu')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <input type="hidden" value="{{ $baccalaureat->id }}" name="baccalaureat">
        </div>
    </div>

@endsection



@section('formation')
    {{-- etape6 --}}

    <div class="row etape p-3 " id="etape6" style="display: none;">

        <div class="row">
            <h3 class="text-center">FORMATIONS SUIVIES</h3>
        </div>

        <div class=" container" id="formationsContainer">
            <div class="row mb-3 mt-3">
                <div class="col">
                    <label class="form-label">Veuillez choisir votre dernier diplôme universitaire :</label>
                </div>
                <div class="col">
                    <select name="dernier_diplome" id="dernier_diplome"
                        class="form-select form-select-sm @error('dernier_diplome') is-invalid @enderror">
                        @foreach ($diplome as $item)
                            <option value="{{ $item->id }}">{{ $item->DIPLOME }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label class="form-label">Veuillez choisir votre mention de ce diplome :</label>
                </div>
                <div class="col">
                    <select class="form-select form-select-sm" name="diplome_mention" id="diplome_mention"
                        value="{{ old('diplome_mention') }}" required>
                        <option value="TRES BIEN">Très bien</option>
                        <option value="BIEN">bien</option>
                        <option value="ASSEZ BIEN">Assez bien</option>
                        <option value="PASSABLE">passable</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label class="form-label">Veuillez choisir l'année d'obtention de ce diplome :</label>
                </div>
                <div class="col">
                    <select id="yearSelect2" class="form-select form-select-sm" name="annee_dernier_diplome">
                        <!-- Les options seront générées dynamiquement -->
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label class="form-label">ce diplome obtenu à (lieu) :</label>
                </div>
                <div class="col">
                    <input type="text" class="form-control form-control-sm" name="etablissement_dernier_diplome"
                        id="etablissement_dernier_diplome" placeholder="Entrer l'Etablissement de ce dernier diplome ">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label class="form-label">Votre filière dans ce diplome</label>
                </div>
                <div class="col">
                    <input type="text" class="form-control form-control-sm" name="filiere_dernier_diplome"
                        id="filiere_dernier_diplome" placeholder="Entrer Votre filière dans ce dernier diplome">
                </div>
            </div>
        </div>
        <input type="hidden" name="type_formation" value="PROFESSIONNEL">
        <div class="d-flex justify-content-center">
            <button class="btn btn-success" id="ajouterFormation"><i class="fas fa-plus-circle"></i> autre formation
            </button>
        </div>

        <!-- Modèle de formation  caché pour le clonage -->
        <div class="autreFormation" style="display:none;">
            <div class="formation">
                <div class=" container-fluid mt-3">
                    <div class="row">
                        <div class="col">
                            <input type="text" class="form-control form-control-sm" id="autre_formation"
                                placeholder="Diplôme" placeholder="Entrer votre autre diplome">
                        </div>
                        <div class="col">
                            <input type="text" class="form-control form-control-sm" id="duree_formation"
                                placeholder="Année" placeholder="Enter l'année d'obtenir ce diplome">
                        </div>
                        <div class="col">
                            <input type="text" class="form-control form-control-sm" id="lieu_formation"
                                placeholder="Lieu" placeholder="Enter le lieu d'obtenir ce diplome">
                        </div>
                        <div class="col">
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
                <div class="container mt-3 border border-secondary  rounded-2">
                    <div class="row">
                        <input type="text" id="autre_langues"
                            placeholder="Veuillez entrer une autre langues que vous connaissez"
                            class="form-control form-control-sm">
                    </div>
                    <div class="row mb-3">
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


@section('activite')
    {{-- etape8 --}}

    <div class="container-fluid etape etape-tableau p-3 " id="etape8" style="display: none;">
        <div id="ActiviteContainer">
            <div class="row">
                <h3 class="text-center">VOS PROFESSIONS</h3>
            </div>
            <div class="container">
                <div class="row">
                    <label class="form-label">Type activité :</label>
                    <select class="form-select form-select-sm" name="type" id="type">
                        <option value="ANTERIEURE">activité antérieure</option>
                        <option value="ACTUELLE">activité actuelle</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col">
                        <label class="form-label">Fonction :</label>
                        <input type="text" class="form-control form-control-sm" name="fonction" id="fonction"
                            placeholder="Enter votre fonction">
                    </div>
                    <div class="col">
                        <label class="form-label">Responsabilité :</label>
                        <input type="text" class="form-control form-control-sm" name="responsabilite"
                            id="responsabilite" placeholder="Enter votre responsabilité">
                    </div>
                </div>
                <div class="row">
                    <label class="form-label">Lieu d'activité :</label>
                    <input type="text" class="form-control form-control-sm" name="lieu_activite" id="lieu_activite"
                        placeholder=" Enter le lieu d'activité">
                </div>
                <div class="row">
                    <label class="form-label">Durée d'activité :</label>
                </div>
                <div class="row">
                    <div class="col">
                        <input type="date" class="form-control form-control-sm" name="date_debut_activite"
                            id="date_debut_activite" placeholder="Enter le durée d'activité">
                    </div>
                    <div class="col">
                        <input type="date" class="form-control form-control-sm" name="date_fin_activite"
                            id="date_fin_activite">
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 text-center">
            <button class="btn btn-success" id="ajouterActivite"><i class="fas fa-plus-circle"></i> Autre
                Activité</button>
        </div>

        <!-- Modèle d'activité caché pour le clonage -->
        <div class="autreActivite" style="display:none;">
            <div class="container p-3 border border-secondary rounded-2 mt-3 activite">
                <div class="row">
                    <label class="form-label">Type activité :</label>
                    <select class="form-select form-control form-control-sm " id="autre_type">
                        <option value="ANTERIEURE">activité antérieure</option>
                        <option value="ACTUELLE">activité actuelle</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col">
                        <label class="form-label">Fonction :</label>
                        <input type="text" class="form-control form-control-sm " id="autre_fonction"
                            placeholder="Enter la fonction">
                    </div>
                    <div class="col">
                        <label class="form-label">Responsabilité :</label>
                        <input type="text" class="form-control form-control-sm " id="autre_responsabilite"
                            placeholder="Enter la responabilité">
                    </div>
                </div>
                <div class="row">
                    <label class="form-label">Lieu d'activité :</label>
                    <input type="text" class="form-control form-control-sm " id="autre_lieu_activite"
                        placeholder="Enter le lieu d'activité">
                </div>
                <div class="row">
                    <label class="form-label">Durée d'activité :</label>
                </div>
                <div class="row">
                    <div class="col">
                        <input type="date" class="form-control form-control-sm " id="autre_date_debut_activite"
                            placeholder="Enter la durée d'activitée">
                    </div>
                    <div class="col">
                        <input type="date" class="form-control form-control-sm " id="autre_date_fin_activite">
                    </div>
                </div>
                <div class="mt-2">
                    <button class="btn btn-danger supprimerActivite">Supprimer Activité</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('sejours')
    {{-- etape9 --}}

    <div class="container-fluid etape etape-tableau p-3 " id="etape9" style="display: none;">
        <div id="sejoursContainer">
            <div class="row">
                <h3 class="text-center">AUTRE SEJOURS</h3 class="text-center">
            </div>

            <div class="container">
                <div class="row">
                    <label class="form-label">Choisir la bourse financement :</label>
                    <select class="form-select form-control form-control-sm" name="bourse_financement"
                        id="bourse_financement">
                        <option value="NATIONAL">National</option>
                        <option value="ETRANGERE">Etrangère</option>
                    </select>
                </div>
                <div class="row">
                    <label class="form-label">Année :</label>
                    <input type="text" class="form-control form-control-sm" name="annee_sejours" id="annee_sejours"
                        placeholder="Entrer l'année de sejours">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="row">
                    <label class="form-label">Nature de sejours :</label>
                    <input type="text" class="form-control form-control-sm" name="nature_sejours" value=""
                        id="nature_sejours" placeholder="Enter la nature de sejours">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="row">
                    <label class="form-label">Organisme d'accueil :</label>
                    <input type="text" class="form-control form-control-sm" name="organisme_accueil" value=""
                        id="organisme_accueil" placeholder="Entrer l'organisme d'accueil">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
        </div>
        <div class="mt-3 text-center">
            <button class="btn btn-success" id="ajouterSejours"><i class="fas fa-plus-circle"></i> Autre
                Sejours</button>
        </div>
        <!-- Modèle d'sejours caché pour le clonage -->
        <div class="autreSejours" style="display:none;">
            <div class="container p-3 border border-secondary rounded-2 mt-3 sejours">
                <div class="row">
                    <label class="form-label">Veuillez choisir la bourse financement :</label>
                    <select class="form-select form-control form-control-sm" id="autre_bourse_financement">
                        <option value="NATIONAL">National</option>
                        <option value="ETRANGERE">Etrangère</option>
                    </select>
                </div>
                <div class="row">
                    <label class="form-label">Année :</label>
                    <input type="text" class="form-control form-control-sm" id="autre_annee_sejours"
                        placeholder="Entrer l'année de séjours">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="row">
                    <label class="form-label">Nature de sejours :</label>
                    <input type="text" class="form-control form-control-sm" id="autre_nature_sejours"
                        placeholder="Entrer la nature de séjours">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="row">
                    <label class="form-label">Organisme d'accueil :</label>
                    <input type="text" class="form-control form-control-sm" id="autre_organisme_accueil"
                        placeholder="Enter l'Organisme d'acceuil de sejours">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="mt-2">
                    <button class="btn btn-danger supprimerSejours">Supprimer Sejours</button>
                </div>
            </div>
        </div>
    </div>
@endsection



{{-- etape10 --}}
@section('piece')
    <div class="row etape p-2 text-center" id="etape10" style="display: none;">
        <div class="row">
            <div class="d-flex flex-wrap justify-content-between">
                <div>
                    <h3>PIECES JOINTES</h3>
                    <ul>
                        <li>Réléve de note bacc cértifié</li>
                        <li>Diplome bacc certifé</li>
                        <li>Acte de naissance</li>
                        <li>Bulletin depuis classe de seconde</li>
                    </ul>
                </div>
                <div style="width:100px;height:100px">
                    <img class="border rounded-3 border-secondary" src="" alt="" id="placeImg2"
                        style="width: 100%;height:100%;" accept="image/jpeg, image/png, image/jpg, application/pdf">
                </div>
            </div>
        </div>
        <div id="piecesContainer">
            <div class="container">
                <!-- Champ de téléchargement pour la photo du candidat -->
                <div class="row">
                    <div class="col-md-3"><label for="photo_candidat" class="form-label">votre photo</label></div>
                    <div class="col input-group">
                        <input type="file" class="form-control" id="photo_candidat2" name="photo_candidat"
                            accept="image/jpeg, image/png, image/jpg">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3"><label for="photo_diplome" class="form-label">diplome certifié</label>
                    </div>
                    <div class="col input-group">
                        <input type="file" class="form-control" id="photo_diplome" name="photo_diplome"
                            accept="image/jpeg, image/png, image/jpg">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3"><label for="photo_releve" class="form-label">rélévé cétifié</label>
                    </div>
                    <div class="col input-group">
                        <input type="file" class="form-control" id="photo_releve" name="photo_releve"
                            accept="image/jpeg, image/png, image/jpg">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3"><label for="photo_bulletin1" class="form-label"> bulletin n°1</label></div>
                    <div class="col input-group">
                        <input type="file" class="form-control" id="photo_bulletin1" name="photo_bulletin1"
                            accept="image/jpeg, image/png, image/jpg">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3"><label for="photo_bulletin12" class="form-label">bulletin n°2</label></div>
                    <div class="col input-group">
                        <input type="file" class="form-control" id="photo_bulletin2" name="photo_bulletin2"
                            accept="image/jpeg, image/png, image/jpg, application/pdf">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3"><label for="photo_copie" class="form-label">copie de
                            naissance</label></div>
                    <div class="col input-group">
                        <input type="file" class="form-control" id="photo_copie" name="photo_copie"
                            accept="image/jpeg, image/png, image/jpg">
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


{{-- etape11 --}}
{{-- demande --}}
@section('demande')
    <div class="container-fluid etape" id="etape11" style="display: none;">

        <h3 class="text-center">DETAIL DE DEMANDE</h1>
            <div class="row">
                <input type="text-area" id="recherche" placeholder="Entrer vous recherche personnel si vous posséde"
                    class="form-control form-control-sm" name="recherche">
            </div>
            @if ($universitaire_id)
                <div class="row  bg-primary text-center   text-light rounded-2 m-3">
                    <input type="hidden" name="bourse_id" value="{{ $universitaire_id }}">
                    <h6 class="mt-3">Condition </h6>
                    <p>Pays : {{ $universitaire_pays }}</p>
                    <p>Diplome : {{ $universitaire_diplome }}</p>
                    <p>filiere : {{ $universitaire_filiere }}</p>
                    <p>limite d'âge : {{ $universitaire_age }}</p>
                </div>
                <div class="row">
                    <input type="text" class="form-control form-control-sm" name="specialite_id"
                        placeholder="Entrer specialite" required>
                </div>
            @else
                <div class="row">
                    <p>Veuillez cocher le bourse à demander avec la spécialité</p>
                    <!-- Boucle foreach pour afficher les bourses -->
                    @if (empty($bourseUniversitaire))
                        <p>aucun bourse</p>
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
                                @foreach ($bourseUniversitaire as $bourse)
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
            @endif


    </div>
@endsection




@section('script')
    {{-- jquery --}}
    <script src={{ asset('/js/jquery-3.6.0.min.js') }}></script>
    <script src={{ asset('/js/jquery.inputmask.bundle.min.js') }}></script>

    <script>
        $(document).ready(function() {

            // autre diplome
            var formationCount = 1;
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
            var languesCount = 1;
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


            // autre activite
            var activiteCount = 1;

            $('#ajouterActivite').click(function() {
                var nouvelleActivite = $('.autreActivite').clone();
                nouvelleActivite.removeClass('autreActivite').show();

                // Modifier les attributs 'name' des champs pour inclure l'indice de l'activité
                nouvelleActivite.find('#autre_type').attr('name', 'autre_type[' + activiteCount + ']');
                nouvelleActivite.find('#autre_fonction').attr('name', 'autre_fonction[' + activiteCount +
                    ']');
                nouvelleActivite.find('#autre_responsabilite').attr('name', 'autre_responsabilite[' +
                    activiteCount + ']');
                nouvelleActivite.find('#autre_lieu_activite').attr('name', 'autre_lieu_activite[' +
                    activiteCount + ']');
                nouvelleActivite.find('#autre_date_debut_activite').attr('name',
                    'autre_date_debut_activite[' + activiteCount + ']');
                nouvelleActivite.find('#autre_date_fin_activite').attr('name', 'autre_date_fin_activite[' +
                    activiteCount + ']');

                // Ajouter la nouvelle activité au conteneur
                $('#ActiviteContainer').append(nouvelleActivite);

                // Gestionnaire de clic pour supprimer l'activité
                nouvelleActivite.find('.supprimerActivite').click(function() {
                    $(this).closest('.activite').remove();
                });

                activiteCount++; // Incrémenter le compteur pour la prochaine activité
            });


            //autre sejours
            var sejoursCount = 1;

            $('#ajouterSejours').click(function() {
                var nouvelleSejours = $('.autreSejours').clone();
                nouvelleSejours.removeClass('autreSejours').show();

                nouvelleSejours.find('#autre_bourse_financement').attr('name', 'autre_bourse_financement[' +
                    sejoursCount + ']');
                nouvelleSejours.find('#autre_annee_sejours').attr('name', 'autre_annee_sejours[' +
                    sejoursCount + ']');
                nouvelleSejours.find('#autre_nature_sejours').attr('name', 'autre_nature_sejours[' +
                    sejoursCount + ']');
                nouvelleSejours.find('#autre_organisme_accueil').attr('name', 'autre_organisme_accueil[' +
                    sejoursCount + ']');

                $('#sejoursContainer').append(nouvelleSejours);

                nouvelleSejours.find('.supprimerSejours').click(function() {
                    $(this).closest('.sejours').remove();
                });

                sejoursCount++;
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


            //piece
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
                        $("#select1").show();
                        $("#select1-field").attr("name", "generale");
                        $("#checkbox2").prop("checked", false);
                        $("#select2").hide();
                        $("#select2-field").attr("name", "");
                    } else {
                        $("#select2").show();
                        $("#select2-field").attr("name", "technique");
                        $("#checkbox1").prop("checked", false);
                        $("#select1").hide();
                        $("#select1-field").attr("name", "");
                    }
                } else {
                    if ($(this).attr("id") === "checkbox1") {
                        $("#select1").hide();
                    } else {
                        $("#select2").hide();
                    }
                }
            });

            //année
            var currentYear = new Date().getFullYear();

            // Ajouter les options au select dans l'ordre décroissant
            for (var year = currentYear; year >= 1960; year--) {
                $('#yearSelect, #yearSelect2').append('<option value="' + year + '">' + year + '</option>');
            }

        });
    </script>



    {{-- suivant precedent --}}
    <script src={{ asset('/js/validation/universitaire.js') }}></script>
@endsection

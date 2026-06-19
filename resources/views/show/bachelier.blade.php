@extends('base.base')
@section('content')
    <div class="imprimer" id="imprimer">
        <div class="row">
            <div class="col-md-3 titre.show border border-secodary rounded-2" style="width:200px; height:200px;">
                @if (empty($demande->candidat->PHOTO))
                    aucune
                @else
                    <img src="{{ Storage::url($demande->candidat->PHOTO) }}" alt="" style="width:100%; height:100%">
                @endif
            </div>

            <div class="col-md-6 pt-3 image.show">
                <h1>DEMANDE DE BOURSE ETUDES EXTERIEURE</h1>
                <p>Demande n°:{{ $demande->matricule }} le :{{ $demande->created_at->format('d-m-Y') }}</p>
                <p>Nom : {{ $demande->candidat->NOM }}</p>
                <p> Prénom: {{ $demande->candidat->PRENOM }}</p>
            </div>
            <div class="col" id= "bouton_demande">
                <button class="btn btn-dark" id="pdf_generator">Export Pdf <i class="fas fa-arrow-right"></i></button>
                <button class="btn btn-primary" onclick="window.history.back()">Précédent <i
                        class="fas fa-arrow-right"></i></button>
            </div>
        </div>
        <div class="row">
            <hr>
            <p>Région d'origne : {{ $demande->candidat->province->PROVINCE }}</p>
            <hr>
            <p>Adresse :{{ $demande->candidat->ADRESSE }}</p>
            <hr>
            <p>Agé de : {{ $demande->candidat->AGE }} Ans</p>
            <hr>
            <p>Née le: {{ $demande->candidat->DATE_NAISSANCE }} à {{ $demande->candidat->LIEU_NAISSANCE }}</p>
            <hr>
            <p>Sexe : {{ $demande->candidat->SEXE }} et Nationalité: {{ $demande->candidat->NATIONALITE }}</p>
            <hr>
            <p>Situation familiale : {{ $demande->candidat->NATIONALITE }}</p>
            <hr>

            <p>
                Père : {{ $demande->candidat->bachelier->NOMP ?? 'aucun' }}
                et Profession du père : {{ $demande->candidat->bachelier->PROFP ?? 'aucun' }}
            </p>
            <hr>
            <p>
                Mère : {{ $demande->candidat->bachelier->NOMM ?? 'aucun' }}
                et Profession de la mère : {{ $demande->candidat->bachelier->PROM ?? 'aucun' }}
            </p>
            <hr>
            <p>
                Tuteur : {{ $demande->candidat->bachelier->NOMT ?? 'aucun' }}
                de Profession Tuteur : {{ $demande->candidat->bachelier->PROFT ?? 'aucun' }}
            </p>
            <hr>
            <p>
                Nombre de frères et soeurs : {{ $demande->candidat->bachelier->NBRFS ?? 'aucun' }}
            </p>
            <hr>
            <p>
                Tel : {{ $demande->candidat->TELC ?? 'aucun' }}
            </p>
            <hr>
            <p>
                Email : {{ $demande->candidat->EMAIL ?? 'aucun' }}
            </p>
            <hr>
            <p>
                Téléphone d'urgence : {{ $demande->candidat->TELU ?? 'aucun' }}
            </p>
            <hr>
            <p>
                Adresse d'urgence : {{ $demande->candidat->ADRU ?? 'aucun' }}
            </p>
            <hr>

            <h2>PAYS DEMANDE</h2>

            @if ($demande->bourses->count() > 0)
                <table class="table table-hover mb-3">
                    <thead>
                        <tr>
                            <th>Bourse n°</th>
                            <th>pays</th>
                            <th>specialité</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($demande->bourses as $bourses)
                            <tr>
                                <td> {{ $bourses->id }}</td>
                                <td> {{ $bourses->pays->PAYS }}</td>
                                <td> {{ $bourses->pivot->SPECIALITE }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>il n'y a pas de pays et spécialité</p>
            @endif

            <hr>

            <h2>PIECE JOINT</h2>
            <div class="row mb-3">
                <ol class="d-flex flex-wrap gap-4 p-5">
                    @if (!empty($demande->pieces[0]->DIPLOME))
                        <li class="rounded-circle">
                            <div class="image-container border rounded-3 shadow p-3">
                                <p>DIPLOME BACC</p>
                                <img class="img-fluid m-auto" src="{{ Storage::url($demande->pieces[0]->DIPLOME) }}"
                                    alt="" style="width: 100px;height: 100px;">
                            </div>
                        </li>
                    @endif
                    @if (!empty($demande->pieces[0]->RELEVE))
                        <li class="rounded-circle">
                            <div class="image-container border rounded-3 shadow p-3">
                                <p>RELEVE DE NOTE BACC</p>
                                <img class="img-fluid m-auto" src="{{ Storage::url($demande->pieces[0]->RELEVE) }}"
                                    alt="" style="width: 100px;height: 100px;">
                            </div>
                        </li>
                    @endif
                    @if (!empty($demande->pieces[0]->COPIE))
                        <li class="rounded-circle">
                            <div class="image-container  border rounded-3 shadow p-3">
                                <p>COPIE DE NAISSANCE</p>
                                <img class="img-fluid m-auto" src="{{ Storage::url($demande->pieces[0]->COPIE) }}"
                                    alt="" style="width: 100px;height: 100px;">
                            </div>
                        </li>
                    @endif
                    @if (!empty($demande->pieces[0]->BULLETIN1))
                        <li class="rounded-circle">
                            <div class="image-container p-3 border rounded-3 shadow">
                                <p>Bulletin de note N°1</p>
                                <img class="img-fluid m-auto" src="{{ Storage::url($demande->pieces[0]->BULLETIN1) }}"
                                    alt="" style="width: 100px;height: 100px;">
                            </div>
                        </li>
                    @endif
                    @if (!empty($demande->pieces[0]->BULLETIN2))
                        <li class="rounded-circle">
                            <div class="image-container  border  p-3 rounded-3 shadow ">
                                <p>Bulletin de note N°2</p>
                                <img class="img-fluid m-auto" src="{{ Storage::url($demande->pieces[0]->BULLETIN2) }}"
                                    alt="" style="width: 100px;height: 100px;">
                            </div>
                        </li>
                    @endif
                    @if (!empty($demande->pieces[0]->AUTRES))
                        @foreach (json_decode($demande->pieces[0]->AUTRES) as $image)
                            <li class="rounded-circle">
                                <div class="image-container  border  p-3 rounded-3 shadow">
                                    <p>Autre</p>
                                    <img class="img-fluid m-auto" src="{{ asset('storage/' . $image) }}" alt="Autre Image"
                                        style="width: 100px; height: 100px;">
                                </div>
                            </li>
                        @endforeach
                    @endif

                </ol>
            </div>


            <!-- Modèle de la boîte modale -->
            <div id="modal" class="modal">
                <div class="modal-header">
                    <a id="downloadBtn" class="download-btn btn btn-success" download="image.jpg"><i
                            class="fas fa-download"></i> Télécharger</a>
                    <span class="close">&times;</span>
                </div>
                <div class="modal-content">
                    <img id="modal-image" class="modal-image">
                </div>
            </div>




            <hr>
            <h2>FORMATION SUIVIE</h2>
            <table class="table table-hover mb-3">
                <thead>
                    <tr>
                        <th>Diplome</th>
                        <th>Année</th>
                        <th>Lieu</th>
                        <th>Mention</th>
                        <th>Serie</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($demande->candidat->formations as $formation)
                        <tr>
                            <td>{{ $formation->diplome->DIPLOME }}</td>
                            <td>{{ $formation->pivot->ANNEE }}</td>
                            <td>{{ $formation->pivot->LIEU }}</td>
                            <td>{{ $formation->MENTION }}</td>
                            @if (empty($formation->serie))
                                <td>-</td>
                            @else
                                <td>{{ $formation->serie->SERIE }}</td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <hr>
            <h2>CONNAISSANCES LINGUSTIQUES</h2>
            <table class="table table-hover mb-3">
                <thead>
                    <tr>
                        <th>Langue</th>
                        <th>comprendre</th>
                        <th>Lire</th>
                        <th>ecrire</th>
                        <th>parler</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($demande->candidat->count() > 0)
                        @foreach ($demande->candidat->langues as $langues)
                            <tr>
                                <td>{{ $langues->LANGUE }}</td>
                                <td>{{ $langues->pivot->COMPRENDRE }}</td>
                                <td>{{ $langues->pivot->LIRE }}</td>
                                <td>{{ $langues->pivot->ECRIRE }}</td>
                                <td>{{ $langues->pivot->PARLER }}</td>
                            </tr>
                        @endforeach
                    @else
                        <p>il n'y a pas de langue trouver</p>
                    @endif
                </tbody>
            </table>
            <hr>
            <div class="row mb-3 p-5 d-flex flex-wrap shadow border rounded-5 " >
                <form action="{{ route('verifier.bachelier.update', ['id' => encrypt($demande->id)]) }}" method="POST"
                    class="d-flex align-items-center justify-content-center  p-3 gap-3" >
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3" id="case_verifier">
                        <label for="bachelier" class="form-label">Cocher si dossier est déjà vérifié :</label>
                        <input type="checkbox" id="verification" name="verification"
                            {{ $demande->VERIFICATION ? 'checked' : '' }}>
                    </div>

                    <div class="d-flex gap-2 mb-3" >
                        <button class="btn btn-success" type="submit" id="bouton_verifier"><i class="fas fa-check"></i> Valider</button>
                        <a class="btn btn-primary" href="{{ route('verifier.bachelier.index') }}" id="bouton_verifier2"> Précédent <i
                                class="fas fa-arrow-alt-circle-right"></i></a>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/image/show.js') }}"></script>
    <script src="{{ asset('js/html2pdf.bundle.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#pdf_generator').click(function() {
                var element = document.getElementById('imprimer');
                $('#bouton_demande').hide();
                $('#bouton_verifier').hide();
                $('#bouton_verifier2').hide();
                $('#case_verifier').hide();
                html2pdf(element, {
                    margin: 1,
                    filename: 'demande.pdf',
                    image: {
                        type: 'jpeg',
                        quality: 0.98
                    },
                    html2canvas: {
                        scale: 2,
                        logging: true,
                        dpi: 192,
                        letterRendering: true
                    },
                    jsPDF: {
                        unit: 'in',
                        format: 'letter',
                        orientation: 'portrait'
                    }
                }).then(function() {
                    $('#pdf_generator').show();
                });
            });
        });
    </script>
@endsection

@extends('base.base')
@section('title')
    <span class="dashbord">Post universitaire sans dossier </span>
@endsection
@section('search')
    <form action="{{ route('candidat.search') }} "method="GET">
        <div class="input-group mb-3 mt-3 ">
            <input type="text" class="form-control border border-secondary" placeholder="recherche..."
                name="recherche_candidat">
            <button type="submit" class="btn btn-primary btn-sm" type="button"><i class="fas fa-search"></i>
                Recherche</button>
            <a class="btn btn-info  btn-sm" type="button" href="{{ route('verifier.universitaire.recu') }}"><i
                    class="fas fa-plus"></i>
                Déja verifier</a>
            <a class="btn btn-danger  btn-sm" type="button" href="{{ route('verifier.universitaire.Non-recu') }}"><i
                    class="fas fa-plus"></i> non verifier</a>
            <a class="btn btn-success btn-sm" type="button" href="{{ route('verifier.universitaire.index') }}"><i
                    class="fas fa-redo-alt"></i> Actualiser</a>


        </div>
    </form>
@endsection
@section('content')
    <div class="table-responsive" style="max-height: 70vh; overflow-x: auto; overflow-y: auto;">
        <table class="table table-responsive table-bordered border-secondary">
            <thead>
                <tr>
                    <th scope="col">Demande</th>
                    <th scope="col">Candidat</th>
                    <th scope="col">nom et prenom</th>
                    <th scope="col">sexe</th>
                    <th scope="col">region</th>
                    <th scope="col">Diplome</th>
                    <th scope="col">filière</th>
                    <th scope="col">année</th>
                    <th scope="col">pays</th>
                    <th scope="col">specialite</th>
                    <th scope="col">Dossier reçu</th>
                    <th scope="col">action</th>
                </tr>
            </thead>
            <tbody>
                @if ($demandes->isEmpty())
                    <tr>
                        <td colspan="7">Aucun candidat trouvé.</td>
                    </tr>
                @else
                    @foreach ($demandes as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->candidat_id }}</td>
                            <td>{{ $item->candidat->NOM }} {{ $item->candidat->PRENOM }}</td>
                            <td>{{ $item->candidat->SEXE }}</td>
                            <td>{{ $item->candidat->region->REGION }}</td>
                            <td> {{ $item->candidat->universitaire->DERNIER_DIPLOME }}</td>
                            <td> {{ $item->candidat->universitaire->DERNIER_FILIERE }}</td>
                            <td> {{ $item->candidat->universitaire->ANNEE }}</td>

                            <td>
                                <ol>
                                    @php
                                        $specialites = [];
                                    @endphp

                                    @foreach ($item->pays as $pays)
                                        <li>{{ $pays->PAYS }}</li>
                                        @php
                                            $specialites[] = $pays->pivot->SPECIALITE;
                                        @endphp
                                    @endforeach
                                </ol>
                            </td>
                            <td>
                                @foreach (array_unique($specialites) as $specialite)
                                    {{ $specialite }}
                                @endforeach

                            <td>
                                @if ($item->VERIFICATION)
                                    <span class="badge bg-success"><i class="fas fa-check"></i> oui</span>
                                @else
                                    <span class="badge bg-danger"><i class="far fa-times-circle"></i> non</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('verifier.universitaire.show', ['id' => encrypt($item->id)]) }}"><i
                                            class="fas fa-check"></i></a>
                                    <a
                                        href=" {{ route('verifier.universitaire.formation', ['id' => encrypt($item->id)]) }} "><i
                                            class="fas fa-graduation-cap"></i></a>
                                    <a href="{{ route('verifier.universitaire.piece', ['id' => encrypt($item->id)]) }}"><i
                                            class="fas fa-paperclip"></i></a>
                                    <a href="text-success"><i class="fas fa-eye"></i></a>
                                </div>
                            </td>


                        </tr>
                    @endforeach
                @endif

            </tbody>
        </table>
    </div>
@endsection

@extends('base.base')
@section('title')
    <span class="dashbord">Liste Bachelier avec dossier</span>
@endsection
@section('search')
    <form action="{{ route('verifier.bachelier.search') }} "method="GET">
        <div class="input-group mb-3 mt-3 ">
            <input type="text" class="form-control border border-secondary" placeholder="recherche..."
                name="query">
            <button type="submit" class="btn btn-primary btn-sm" type="button"><i class="fas fa-search"></i>
                Recherche</button>
            <a class="btn btn-info  btn-sm" type="button" href="{{ route('bachelier.recu') }}"><i class="fas fa-plus"></i>
                Déja verifier</a>
            <a class="btn btn-danger  btn-sm" type="button" href="{{ route('bachelier.Non.recu') }}"><i
                    class="fas fa-plus"></i> non verifier</a>
            <a class="btn btn-success btn-sm" type="button" href="{{route('verifier.bachelier.index')}}"><i
                    class="fas fa-redo-alt"></i> Actualiser</a>
        </div>
    </form>
@endsection
@section('content')
    <div class="table-responsive" style="max-height: 70vh; overflow-x: auto; overflow-y: auto;">
        <table class="table table-responsive table-bordered border-secondary">
            <thead>
                <tr>
                    <th scope="col" style="background: #4D83E5; color:#FFF">n°</th>
                    <th scope="col" style="background: #1A4EAD; color:#FFF">Nom</th>
                    <th scope="col" style="background: #4D83E5; color:#FFF">Prénom</th>
                    <th scope="col" style="background: #1A4EAD; color:#FFF">n°</th>
                    <th scope="col" style="background: #4D83E5; color:#FFF">sexe</th>
                    <th scope="col" style="background: #1A4EAD; color:#FFF">région</th>
                    <th scope="col" style="background: #4D83E5; color:#FFF">série</th>
                    <th scope="col" style="background: #1A4EAD; color:#FFF">mention</th>
                    <th scope="col" style="background: #4D83E5; color:#FFF">année</th>
                    <th scope="col" style="background: #1A4EAD; color:#FFF">MG</th>
                    <th scope="col" style="background: #4D83E5; color:#FFF">pays</th>
                    <th scope="col" style="background: #1A4EAD; color:#FFF">specialité</th>
                    <th scope="col" style="background: #4D83E5; color:#FFF">Verifié</th>
                    <th scope="col" style="background: #1A4EAD; color:#FFF">action</th>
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
                            <td>{{ $item->candidat->NOM }}</td>
                            <td>{{ $item->candidat->PRENOM }}</td>
                            <td>{{ $item->candidat_id }}</td>
                            <td>{{ $item->candidat->SEXE }}</td>
                            <td>{{ $item->candidat->region->REGION }}</td>
                            <td> {{ $item->candidat->BACC_SERIE}}</td>
                            <td> {{ $item->candidat->BACC_MENTION}}</td>
                            <td> {{ $item->candidat->BACC_ANNEE }}</td>
                            <td> {{ $item->candidat->bachelier->MG}}</td>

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

                            {{-- <td>
                                <input type="checkbox" disabled {{ $item->VERIFICATION ? 'checked' : '' }}>
                            </td> --}}
                            <td>
                                @if ($item->VERIFICATION)
                                    <span class="badge bg-success"><i class="fas fa-check"></i> oui</span>
                                @else
                                    <span class="badge bg-danger"><i class="far fa-times-circle"></i> non</span>
                                @endif
                            </td>



                            {{-- @if ($item->candidat->bachelier)
                                <td>{{ $item->candidat->bachelier->NOMP }}</td>
                                <!-- Autres colonnes de la classe fille Bachelier -->
                            @else
                                <td>Non disponible</td>
                                <!-- Ou une autre indication que le bachelier n'est pas disponible -->
                            @endif --}}

                            <td>
                                <div class="d-flex flex-wrap gap-3">
                                    <a href="{{ route('verifier.bachelier.show', ['id' => encrypt($item->id)]) }}"><i
                                            class="fas fa-check"></i></a>
                                    <a href="{{ route('bachelier.formation', ['id' => encrypt($item->candidat_id)]) }}"><i
                                            class="fas fa-graduation-cap"></i></a>
                                    <a href="{{ route('bachelier.piece', ['id' => encrypt($item->candidat_id)]) }}"><i
                                            class="fas fa-paperclip"></i></a>
                                    <a href=""><i class="fas fa-eye"></i></a>
                                </div>
                            </td>

                        </tr>
                    @endforeach
                @endif

            </tbody>
        </table>
    </div>
@endsection

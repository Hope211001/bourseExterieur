@extends('base.base')
@section('title')
    <h5 class="dashbord">LISTE UTILISATEUR<img src="{{ asset('image/icons8_flying_motarboard_60px.png') }}" alt=""
            style="width: 30px; height:30px;">
    </h5>
@endsection
@section('search')
    <div class="container mb-5">
        <div class="row">
            <div class="col-12 col-md-8">
                <form action="{{ route('list.register') }}" method="GET">
                    @csrf
                    <div class="input-group ">
                        <input type="text" class="form-control border-secondary" placeholder="Numéro..." name="search"
                            id="search" value="{{ request('search') }}">
                        <button title="Rechercher" type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Recherche
                        </button>
                        <a title="Export en Excel"
                            href="{{ route('list.register', array_merge(request()->all(), ['export' => true])) }}"
                            class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                        <a title="Nouveau utilisateur" class="btn btn-primary" href="{{ route('auth.register') }}"><i
                                class="fas fa-plus"></i> Nouveau</a>
                        <a title="Actualiser" href="{{ route('list.register') }}" class="btn btn-success"> Actualiser
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </form>
            </div>
            <div class="col-12 col-md-4">
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle w-100" type="button" id="dropdownMenuButton1"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Filtrer
                    </button>
                    <ul class="dropdown-menu p-3 alert alert-dark" aria-labelledby="dropdownMenuButton1">
                        <form action="{{ route('list.register') }}" method="GET">
                            @csrf
                            <div class="row">
                                <label for="type"><i class="fas fa-filter"></i> Type</label>
                                <select class="form-select form-select-sm" id="type" name="type">
                                    <option value="">Veuillez choisir</option>
                                    <option value="superadmin"
                                        {{ request('superadmin') === 'superadmin' ? 'selected' : '' }}>
                                        superadmin
                                    </option>
                                    <option value="admin" {{ request('admin') === 'admin' ? 'selected' : '' }}>
                                        admin
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-12 mt-3 d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Rechercher
                                </button>
                            </div>
                        </form>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('content')

    <table class="table table-hover">
        <thead>
            <tr>
                <th>
                    <a
                        href="{{ route('list.register', ['sort' => 'id', 'direction' => $direction === 'asc' ? 'desc' : 'asc']) }}">
                        ID
                        @if ($sort == 'id')
                            @if ($direction == 'asc')
                                <i class="fas fa-sort-up"></i>
                            @else
                                <i class="fas fa-sort-down"></i>
                            @endif
                        @endif
                    </a>
                </th>
                <th scope="col">login</th>
                <th scope="col">email</th>
                <th scope="col">Admin</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody id="user-table-body"> <!-- Ajout de l'ID user-table-body -->
            @if ($users->count() > 0)
                @foreach ($users as $user)
                    <tr>
                        <th scope="row">{{ $user->id }}</th>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if ($user->is_admin)
                                <span class="small badge bg-green-500 text-light"><i class="fas fa-check-circle"></i>
                                    oui</span>
                            @else
                                <span class="small badge bg-red-500 text-light"><i class="far fa-times-circle"></i>
                                    non</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('user.destroy', ['id' => $user->id]) }}" method="POST"
                                onsubmit="return confirm('Etes-vous sur de vouloir supprimer ce utilisateur?');">
                                @csrf
                                @method('DELETE')
                                <a href="{{ route('show.update', ['id' => encrypt($user->id)]) }}"><i
                                        class="fas fa-edit"></i></a>
                                <button type="submit" class="text-primary border border-none"><i
                                        class="fas fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            @else
                <p>aucun utlisateur</p>
            @endif
        </tbody>
    </table>
    <div class="m-3">
        {{ $users->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
    </div>
@endsection

@extends('base.base')
@section('content')
<div class="container-fluid d-flex justify-content-center ">
    <form class="login-content p-5 shadow w-50 " method="POST" action="{{ route('update.register',['id' => encrypt($user->id)] ) }}">
        @csrf
        @method('PUT')
        <h1>Modification</h1><hr>
        <p>LOGIN : {{$user->email}}</p>
        <p>NOM : {{$user->name}}</p>
        <div class="form-login">
            <label for="">Admin</label>
            <input name="admin" type="checkbox" {{ $user->is_admin ? 'checked' : '' }}>
        </div>
        <div class="btn-login mt-3 gap-2 d-flex align-items-between justify-content-center">
            <button type="submit"  class="connecter btn btn-primary"><i class="fas fa-check"></i>Confirmer</button>
            <button class="btn btn-primary" onclick="window.history.back()">Précédent <i class="fas fa-arrow-right"></i></button>
        </div>
    </form>
</div>
@endsection
@extends('layouts.headerOriginal')
@section('nav')
<div style="font-family: Arial, sans-serif; border: 1px solid #ccc; border-radius: 5px; padding: 20px; max-width: 600px; margin: auto;">
    <h1 class="text-center mb-4">Réinitialiser votre mot de passe</h1>
    <p>Si vous avez oublié votre mot de passe ou souhaitez le modifier pour des raisons de sécurité, veuillez cliquer sur le bouton ci-dessous pour le réinitialiser. Vous recevrez ensuite un e-mail avec des instructions détaillées pour créer un nouveau mot de passe.</p>
    <form action="{{ route('pageReinitialiser') }}" method="POST" class="text-center mt-4">
        @csrf
        <input type="hidden" name="id" value="{{ $recherche->id }}">
        <a type="submit" title="cliquez ici pour réinitilaiser">Réinitialiser votre mot de passe</a>
    </form>
</div>
@endsection

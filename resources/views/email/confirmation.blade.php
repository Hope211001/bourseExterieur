@extends('layouts.headerOriginal')
@section('nav')
    <div
        style="font-family: Arial, sans-serif; border: 1px solid #ccc; border-radius: 5px; padding: 20px; max-width: 600px; margin: auto;">
        <h1 style="text-align: center; color: #28a745;">Demande Confirmée</h1>
        <p class="mt-4">Merci <strong>{{ $demande->candidat->NOM }} {{ $demande->candidat->PRENOM }}</strong>,</p>
        <p style="color: #3528a7;font-siez:20px;">Sous le reference de : <strong>{{ $demande->matricule }} <strong></p>
        <p>Nous avons le plaisir de vous informer que votre demande de bourse extérieure a été confirmée. Votre demande est
            actuellement en attente de traitement sous la référence <span
                class="text-primary">"{{ $demande->matricule }}"</span>.</p>
        <p>Félicitations, vous êtes admis à bénéficier d'une bourse extérieure.</p>
        <p>Pour finaliser votre inscription et nous fournir les informations supplémentaires nécessaires, veuillez vous
            présenter à l'adresse suivante : <strong>Lot III 354 CK CNTMAD Ankadifotsy</strong>, en mentionnant la référence
            de votre demande pour une meilleure identification.</p>
        <p>Merci de votre confiance.</p>
        <p style="color: #28a745;">Ministère de l'Enseignement Supérieur et de la Recherche Scientifique</p>
    </div>
@endsection

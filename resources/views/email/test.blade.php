@extends('layouts.headerOriginal')
@section('nav')
<div style="font-family: Arial, sans-serif; border: 1px solid #ccc; border-radius: 5px; padding: 20px; max-width: 600px; margin: auto;">
    <h1 style="text-align: center; color: #28a745;">Inscription de Bourse Effectuée</h1>
    <p>Merci <strong>{{ $candidats->NOM }} {{ $candidats->PRENOM }}</strong>,</p>
    <p>Nous vous informons que votre demande de bourse a été bien reçue et est actuellement en cours de traitement sous la référence suivante :  <span style="color: #007bff; font-size:20px;">{{ $demandes->matricule }}</span></p>
    <p>Afin de terminer votre dossier, veuillez transmettre les documents requis par courrier postal.</p>
    <p>Veuillez inclure toutes les informations nécessaires ainsi que la référence indiquée précédemment. Si votre demande est confirmée, vous recevrez un courriel de confirmation.</p>
    <p style="color: #dc3545;">Veuillez nous envoyer les documents attachés dans un délai de "trois (03) mois" à partir de la date de votre inscription. </p>
    <p style="color: #28a745;">Ministère de l'Enseignement Supérieur et de la Recherche Scientifique</p>
</div>
@endsection

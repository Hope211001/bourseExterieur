
function soumettre() {
    // Récupérer toutes les entrées de spécialité visibles
    var specialitesRemplies = $('input[name^="specialite"]:visible');
    // Vérifier si au moins une spécialité est remplie
    if (specialitesRemplies.length === 0) {
        alert('Veuillez choisir au moins une spécialité pour les bourses sélectionnées.');
        return false;
    } else {
        // Afficher le spinner
        document.getElementById('chargement-icon').style.display = 'inline-block';
        //cacher ce
        document.getElementById('btn-oui-non').style.display = 'none';
        document.getElementById('textQuestion').style.display = 'none';
        // Soumettre le formulaire
        document.getElementById("myForm").submit();
    }

}

document.getElementById('btn-ferme-modal').onclick = function() {
    // Masquer le spinner
    document.getElementById('chargement-icon').style.display = 'none';
    // Afficher le bouton "Oui/Non"
    document.getElementById('btn-oui-non').style.display = 'inline-block';
    document.getElementById('textQuestion').style.display = 'inline-block';
};




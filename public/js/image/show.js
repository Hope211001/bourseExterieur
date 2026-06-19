// Récupérer les éléments d'image
var images = document.getElementsByClassName('img-fluid');

// Ajouter un événement de clic à chaque image
Array.from(images).forEach(function(image) {
    image.addEventListener('click', function() {
        var modal = document.getElementById('modal');
        var modalImg = document.getElementById("modal-image");
        var downloadBtn = document.getElementById("downloadBtn");
        modal.style.display = "block";
        modalImg.src = this.src;
        // Mettre à jour le lien de téléchargement avec l'URL de l'image agrandie
        downloadBtn.href = this.src;
    });
});

// Fermer la boîte modale lorsque l'utilisateur clique sur le bouton de fermeture
var closeBtn = document.getElementsByClassName("close")[0];
closeBtn.onclick = function() {
    var modal = document.getElementById('modal');
    modal.style.display = "none";
};

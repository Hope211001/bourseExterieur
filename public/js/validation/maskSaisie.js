

// Masque de saisie pour les numéros de téléphone
$('#telc, #telu').inputmask('999 99 999 99', { placeholder: '000 00 000 00' });

// Autres masques de saisie selon vos besoins

$('#bacc_annee, #annee_dernier_diplome').inputmask('9999', { placeholder: '0000' });
$('#classe1_annee, #classe2_annee,#duree_formation, #annee_sejours').inputmask('9999-9999', { placeholder: '0000-0000' });
$('#moyenne_generale').inputmask('99.99', { placeholder: '00.00' });
$('#annee_dernier_diplome','#bacc_annee').inputmask('9999', { placeholder: '0000' });


//champs vide
$(document).ready(function () {
    $('#nom,#prenom,#bacc_mention, #bacc_annee, #email, #adresse, #telu, #adressu, #LN , #specialite').blur(function () {
        var fieldValue = $(this).val().trim();
        var errorContainer = $(this).next('.invalid-feedback');

        if (fieldValue === '') {
            $(this).addClass('is-invalid');
            errorContainer.text('Veuillez remplir le champ.');
        } else {
            $(this).removeClass('is-invalid');
            errorContainer.text('');
        }
    });
});
document.addEventListener('DOMContentLoaded', function() {
    let etapeActuelle = 1;
    let nombreEtapes = 9;

    function validerEtape(etapeId) {
        let champs = $(`#${etapeId} .form-control`);
        let isValid = true;

        if (etapeId === 'etape1' || etapeId === 'etape2' || etapeId === 'etape5' || etapeId === 'etape9') {
            champs.each(function () {
                let valeur = $.trim($(this).val());
                if (valeur === '') {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            return isValid;
        }

        return isValid;
    }


    function validerEtape8() {
        let isValid = true;

        // Valider le champ 'photo_candidat'
        let photoInput = $('#photo_candidat');
        let photo_diplome = $('#photo_diplome');
        let photo_releve = $('#photo_releve');
        let photo_bulletin1 = $('#photo_bulletin1');
        let photo_bulletin2 = $('#photo_bulletin2');
        let photo_copie = $('#photo_copie');
        if (photoInput.prop('files').length === 0 || photo_diplome.prop('files').length === 0 || photo_releve.prop('files').length === 0 || photo_bulletin1.prop('files').length === 0 || photo_bulletin2.prop('files').length === 0 || photo_copie.prop('files').length === 0) {
            photoInput.closest('.custom-file').addClass('has-error');
            photo_diplome.closest('.custom-file').addClass('has-error');
            photo_releve.closest('.custom-file').addClass('has-error');
            photo_bulletin1.closest('.custom-file').addClass('has-error');
            photo_bulletin2.closest('.custom-file').addClass('has-error');
            photo_copie.closest('.custom-file').addClass('has-error');
            isValid = false;
        } else {
            photoInput.closest('.custom-file').removeClass('has-error');
            photo_diplome.closest('.custom-file').removeClass('has-error');
            photo_releve.closest('.custom-file').removeClass('has-error');
            photo_bulletin1.closest('.custom-file').removeClass('has-error');
            photo_bulletin2.closest('.custom-file').removeClass('has-error');
            photo_copie.closest('.custom-file').removeClass('has-error');
        }

        // Valider les autres champs de type 'file' commençant par 'pieces_files_'
        $('[id^=pieces_files_]').each(function () {
            let fileInput = $(this);
            if (fileInput.prop('files').length === 0) {
                fileInput.closest('.row').addClass('has-error');
                isValid = false;
            } else {
                fileInput.closest('.row').removeClass('has-error');
            }
        });

        return isValid;
    }

    function suivant() {

        if (!validerEtape(`etape${etapeActuelle}`)) {
            return; // Arrêter l'avancement si la validation de l'étape échoue
        }

        let isValid = true; // Initialisation de la variable isValid

        if (etapeActuelle === 1) {
            let ageinput = $('#age');
            let errorContainerAge = ageinput.next('.invalid-feedback');
            const regexAge = /^(1[2-9]|[2-4][0-9]|50)$/;
            let ageValue = ageinput.val();
            let boolAge = regexAge.test(ageValue);
            if (!boolAge) {
                ageinput.addClass('is-invalid');
                errorContainerAge.text('Vérifiez votre âge');
                isValid = false;
            } else {
                ageinput.removeClass('is-invalid');
                errorContainerAge.text('');
            }
            if (!isValid) return;
        }

        if (etapeActuelle === 2) {
            let emailinput = $('#email');
            let errorContainer = emailinput.next('.invalid-feedback');
            const regex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@gmail\.com$/;
            let emailValue = emailinput.val();
            let bool = regex.test(emailValue);
            if (!bool) {
                emailinput.addClass('is-invalid');
                errorContainer.text('Veuillez vérifier cette email');
                isValid = false;
            } else {
                emailinput.removeClass('is-invalid');
                errorContainer.text('');
            }
            if (!isValid) return;
        }

        // si la formation est vide
        if (etapeActuelle === 6) {

            let classe1_lieu = $('#classe1_lieu');
            let classe2_lieu = $('#classe2_lieu');
            let classe1_annee = $('#classe1_annee');
            let classe2_annee = $('#classe2_annee');

            let classe1_lieu_val = $.trim(classe1_lieu.val());
            let classe1_annee_val = $.trim(classe1_annee.val());
            let classe2_lieu_val = $.trim(classe2_lieu.val());
            let classe2_annee_val = $.trim(classe2_annee.val());

            if (classe1_lieu_val === '' || classe1_annee_val === '' || classe2_lieu_val === '' || classe2_annee_val === '') {
                isValid = false;
                classe1_lieu.addClass('is-invalid');
                classe1_annee.addClass('is-invalid');
                classe2_lieu.addClass('is-invalid');
                classe2_annee.addClass('is-invalid');
                alert("Veuillez remplir la formation avant de passer à l'étape suivante.");
                return;
            } else {
                classe1_lieu.removeClass('is-invalid');
                classe1_annee.removeClass('is-invalid');
                classe2_lieu.removeClass('is-invalid');
                classe2_annee.removeClass('is-invalid');
            }
        }



        // piece()
        if (etapeActuelle === 8 && !validerEtape8()) {
            alert("Veuillez seléctionner toutes les pièces nécessaire");
            return; // Arrêter l'avancement si la validation de l'étape 8 échoue
        }



        if (etapeActuelle < nombreEtapes && validerEtape(`etape${etapeActuelle}`)) {
            $(`#etape${etapeActuelle}`).hide();
            etapeActuelle++;
            $(`#etape${etapeActuelle}`).show();

            if (etapeActuelle === nombreEtapes) {
                $('#suivantBtn').hide();
                $('#submitBtn').show();
            } else {
                $('#suivantBtn').show();
                $('#submitBtn').hide();
            }
        }
        miseAJourBoutons();
    }


    function precedent() {
        if (etapeActuelle === 1) {
            // Revenir à la page précédente
            history.back();
        } else {
            $(`#etape${etapeActuelle}`).hide();
            etapeActuelle--;
            $(`#etape${etapeActuelle}`).show();
        }

        miseAJourBoutons();
    }

    icon = $('#icon').show();

    function miseAJourBoutons() {
        $('#precedentBtn').prop('disabled', (etapeActuelle === 1));
        if (etapeActuelle === nombreEtapes) {
            $('#suivantBtn').hide();
            $('#submitBtn').show();
        } else {
            $('#suivantBtn').text('Suivant ').attr('classe', 'btn btn-primary').append(icon).show();
            $('#submitBtn').hide();
        }
    }

    // Gestion des clics sur les boutons "Suivant" et "Précédent"
    $('#suivantBtn').click(suivant);
    $('#precedentBtn').click(precedent);

});

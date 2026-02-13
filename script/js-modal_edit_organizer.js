$(document).ready(function() {
    const modalSection = $('.content_modal');
    modalSection.hide(); // Cache toutes les sections au chargement

    $(document).on('click', '.content_list_setting_organizer', function() {
        var organizerId = $(this).closest('tr').find('.hiddenEventId').val();

        if (!organizerId) {
            console.log("ID de l'organisateur non trouvé !");
            return;
        }

        console.log('ID de l\'organisateur récupéré : ' + organizerId);

        // Récupération des données de l'organisateur via AJAX
        $.ajax({
            url: "../../core/handler/organisateur/Get_organizer.php",
            type: "POST",
            data: { id: organizerId },
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    // Remplissage du formulaire
                    $('#nom').val(response.data.nom);
                    $('#prenom').val(response.data.prenom);
                    $('#email').val(response.data.email);
                    $('#telephone').val(response.data.telephone);
                    $('#date_naissance').val(response.data.date_naissance);
                    $('#username').val(response.data.username);
                    $('#statut_organizer').val(response.data.statut_organizer);

                    // Masquer le champ mot de passe lors de la modification
                    $('#password').val('');
                    $('#confirm_password').val('');

                    // Affichage du modal
                    $('.modal').fadeIn();
                    modalSection.hide();
                    $('.organizer .contain_modal_title h3').html('MODIFIER UN ORGANISATEUR');
                    $('.organizer form button').html('Modifier l\'organisateur');
                    $('.setting').hide();
                    $('.content_modal.organizer').slideDown();
                } else {
                    console.log("Erreur : " + response.message);
                    alert("Erreur lors du chargement des données de l'organisateur.");
                }
            },
            error: function(xhr, status, error) {
                console.log("Erreur AJAX : " + error);
                alert("Une erreur s'est produite lors de la récupération des données de l'organisateur.");
            }
        });
    });
});

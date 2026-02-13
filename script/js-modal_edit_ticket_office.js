$(document).ready(function() {
    const modalSection = $('.content_modal');
    modalSection.hide(); // Cache toutes les sections au chargement

    $(document).on('click', '.content_list_setting_billetterie', function() {
        var ticketId = $(this).closest('tr').find('.hiddenEventId').val();

        if (!ticketId) {
            console.log("ID du ticket non trouvé !");
            return;
        }

        console.log('ID du ticket récupéré : ' + ticketId);

        // Récupération des données de l'événement via AJAX
        $.ajax({
            url: "../../core/handler/billeterie/Get_ticket_office.php",
            type: "POST",
            data: {id: ticketId },
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    // Remplissage du formulaire
                    $('#evenement_id').val(response.data.evenement_id);
                    $('#nom_billetterie').val(response.data.nom_billetterie);
                    $('#description_billetterie').val(response.data.description_billetterie);
                    $('#type_billet').val(response.data.type_billet);
                    $('#prix_billet').val(response.data.prix_billet);
                    $('#nombre_billets_disponibles').val(response.data.nombre_billets_disponibles);
                    $('#date_debut_vente').val(response.data.date_debut_vente);
                    $('#heure_debut_vente').val(response.data.heure_debut_vente);
                    $('#date_fin_vente').val(response.data.date_fin_vente);
                    $('#heure_fin_vente').val(response.data.heure_fin_vente);
                    $('#limite_billets_par_personne').val(response.data.limite_billets_par_personne);
                    $('#conditions_particulieres').val(response.data.conditions_particulieres);
                    $('#statut_billetterie').val(response.data.statut_billetterie);

                    // Affichage du modal
                    $('.modal').fadeIn();
                    modalSection.hide();
                    $('.ticket_office .contain_modal_title h3').html('MODIFIER UNE BILLETTERIE');
                    $('.ticket_office form button').html('Modifier la billetterie');
                    $('.setting').hide();
                    $('.content_modal.ticket_office').slideDown();
                } else {
                    console.log("Erreur : " + response.message);
                    alert("Erreur lors du chargement des données de la billetterie.");
                }
            },
            error: function(xhr, status, error) {
                console.log("Erreur AJAX : " + error);
                alert("Une erreur s'est produite lors de la récupération des données de la billetterie.");
            }
        });
    });
});

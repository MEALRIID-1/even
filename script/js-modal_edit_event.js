$(document).ready(function() {
    const sect = $('.content_modal');
    sect.hide(); // Cache toutes les sections au chargement

    $(document).on('click', '.content_list_setting_event', function() {
        var eventId = $(this).closest('tr').find('.hiddenEventId').val();

        if (!eventId) {
            console.log("ID non trouvé !");
            return;
        }

        console.log('ID de l\'événement récupéré : ' + eventId);

        // Récupération des données de l'événement via AJAX
        $.ajax({
            url: "../../core/handler/evenement/Get_event.php",
            type: "POST",
            data: { id: eventId },
            dataType: "json",
            success: function(response) {
                if (response.success) { 
                    // Remplissage du formulaire
                    $('#nom_evenement').val(response.data.nom_evenement);
                    $('#description_evenement').val(response.data.description_evenement);
                    $('#categorie_evenement').val(response.data.categorie_evenement);
                    $('#date_debut').val(response.data.date_debut);
                    $('#heure_debut').val(response.data.heure_debut);
                    $('#date_fin').val(response.data.date_fin);
                    $('#heure_fin').val(response.data.heure_fin);
                    $('#lieu_evenement').val(response.data.lieu_evenement);
                    $('#adresse_evenement').val(response.data.adresse_evenement);
                    $('#ville_evenement').val(response.data.ville_evenement);
                    $('#nombre_places_max').val(response.data.nombre_places_max);
                    $('#prix_place').val(response.data.prix_place);
                    $('#organisateur_evenement').val(response.data.organisateur_evenement);
                    $('#contact').val(response.data.contact);
                    $('#url_site_web').val(response.data.url_site_web);
                    $('#visibilite').val(response.data.visibilite);
                    $('#statut_evenement').val(response.data.statut_evenement);

                    // Affichage du modal
                    $('.modal').fadeIn();
                    sect.hide();
                    $('.event .contain_modal_title h3').html('MODIFIER UN EVENEMENT');
                    $('.event form button').html('Modifier l\'événement');
                    $('.setting').hide();
                    $('.content_modal.event').slideDown();
                } else {
                    console.log("Erreur : " + response.message);
                    alert("Erreur lors du chargement des données.");
                }
            },
            error: function(xhr, status, error) {
                console.log("Erreur AJAX : " + error);
                alert("Une erreur s'est produite lors de la récupération des données.");
            }
        });
    });

    // Gestion du formulaire (Ajout / Modification)
   
    
});

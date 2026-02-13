$(function() { 
    

// -----------------------------------------------search-------------------------------------------------------
$("#searchForm").on("submit", function (e) {
    e.preventDefault(); // Empêche le rechargement de la page

    let query = $("#searchInput").val().trim();

    if (query.length > 1) {
        $.ajax({
            type: "POST",
            url: "../core/handler/search.php",
            data: { search: query },
            success: function (response) {
                $("#searchResults").html(response).show();
                $("#allEvents").hide();
            }
        });
    } else {
        $("#searchResults").hide();
        $("#allEvents").show();
    }
});
// -----------------------------------------------end search-------------------------------------------------------


     // Gestion du scroll des items
     const $itemList = $('#itemList');
     const $items = $itemList.children();
     let currentIndex = 0;
 
     function scrollItems() {
         currentIndex = (currentIndex + 1) % $items.length;
         const offset = -currentIndex * 70; 
         $itemList.css('transform', `translateX(${offset}vh)`);
     }
     setInterval(scrollItems, 3000);
 
     // Gestion du menu déroulant (kebab menu)
     $(document).on('click', '#kebabMenu', function(event) {
         $('#dropdownContent').fadeToggle();
     });
 
     $(document).on('click', function(event) {
         if (!$(event.target).closest('#dropdownContent').length && !$(event.target).is('#kebabMenu')) {
             $('#dropdownContent').fadeOut();
         }
     });
// ----------------------------------------------------------------------------------------------------------------------------
        //  ouvrir la modal
        $('.setting_account').click(function(event) {
            $('.modal').fadeIn();
        });
        //  fermer la modal
        $(document).on('click', '#btn_cancel', function() {
          $('.modal').fadeOut();
        });
      
  
        $("#photo").change(function() {
            const file = this.files[0];
            if (file) {
              let reader = new FileReader();
              reader.onload = function(event) {
                $("#photoPreview").attr("src", event.target.result);
              }
              reader.readAsDataURL(file);
            }
          });
//   ---------------------------------------------------------------start  display modal-----------------------------------------
        const sections = $('.contain_setting');
        sections.hide(); // Masque toutes les sections
        $('.contain_setting.contact').show(); 
        $('.contact_link').click(function(event) {
            sections.hide(); 
            $('.contain_setting.contact').show(); 
        });

        $('.email_link').click(function(event) {
            sections.hide(); 
            $('.contain_setting.email').show(); 
        });

        $('.pwd_link').click(function(event) {
            sections.hide(); 
            $('.contain_setting.pwd').show(); 
        });

        const section = $('.content_modal');
        section.hide(); // Masque toutes les sections 
        $('.create_event').click(function(event) {
            $('.modal').fadeIn();
            section.hide();
            $('.event .contain_modal_title h3').html('CREER UN EVENEMENT'); 
            $('.event form button').html('Créer l\'événement');
            $('.setting').hide();
            $('.content_modal.event').slideDown(); 
            $('form').reset();
        });
        $('.create_ticket_office').click(function(event) {
            $('.modal').fadeIn();
            section.hide(); 
            $('.ticket_office .contain_modal_title h3').html('CREER UNE BILLETTERIE'); 
            $('.ticket_office form button').html('Créer la billetterie');
            $('.setting').hide();
            $('.content_modal.ticket_office').slideDown();
            $('form').reset(); 
        });
        $('.add_organizer').click(function(event) {
            $('.modal').fadeIn();
            section.hide(); 
            $('.organizer .contain_modal_title h3').html('CREER UN ORGANISATEUR'); 
            $('.organizer form button').html('Modifier l\'organisateur');
            $('.setting').hide();
            $('.content_modal.organizer').slideDown();
            $('form').reset(); 
        });
        // -----------modal setting list--------
        $(".settings").click(function (event) {
            let menu = $(this).siblings(".menu");
            // Ferme tous les autres menus avant d'ouvrir le menu actuel
            $(".menu").not(menu).slideUp();
            // Afficher ou masquer avec effet slide
            if (menu.is(":visible")) {
                menu.slideUp(); // Ferme le menu s'il est déjà ouvert
            } else {
                menu.slideDown(); // Ouvre le menu avec effet
            }
        });
    
        // Ferme le menu si on clique ailleurs
        $(document).click(function (event) {
            if (!$(event.target).closest(".list_setting").length) {
                $(".menu").slideUp(); // Cache tous les menus avec effet
            }
        });
    
    // -----------------------------------------------------------end modal----------------------------------------------
    // --------------------------------------------------------start edit modal-------------------------------------

        $('.content_list_setting_event').on('click', function() {
            var hiddenValue = $(this).closest('tr').find('.hiddenEventId').val();
            $('.modif').val(hiddenValue); // Met à jour la valeur de l'élément avec la classe .modif
            // console.log('ID de modification récupéré : ' + );
        });
        $('.content_list_setting_billetterie').on('click', function() {
            var hiddenValue = $(this).closest('tr').find('.hiddenEventId').val();
            $('.modif').val(hiddenValue); 
        });
        $('.content_list_setting_organizer').on('click', function() {
            var hiddenValue = $(this).closest('tr').find('.hiddenEventId').val();
            $('.modif').val(hiddenValue);
        });

        // Fonction pour charger les données du tableau
        function loadTable() {
            const deletedRows = JSON.parse(localStorage.getItem('deletedRows')) || []; // Ajout de || [] pour éviter une erreur si null
            $("tbody tr").each(function() {
                const rowId = $(this).find('.hiddenEventId').val(); // Récupérer l'ID à partir de la classe hiddenEventId
                if (deletedRows.includes(rowId)) {
                    $(this).remove(); // Supprimer la ligne si elle est marquée comme supprimée
                }
            });
        }
        
        // Charger le tableau au chargement de la page
        loadTable();
        
        $(".delete").click(function() {
            // Sélectionner toutes les cases cochées
            let checkboxes = $("input[type='checkbox']:checked");
            // Vérifier si au moins une case est cochée
            if (checkboxes.length === 0) {
                alert("Veuillez sélectionner au moins une ligne à supprimer.");
                return;
            }
        
            // Tableau pour stocker les IDs des lignes supprimées
            let deletedRows = JSON.parse(localStorage.getItem('deletedRows')) || []; // Ajout de || [] pour éviter une erreur si null
        
            // Supprimer les lignes correspondantes
            checkboxes.each(function() {
                const row = $(this).closest("tr");
                const rowId = row.find('.hiddenEventId').val(); // Récupérer l'ID à partir de la classe hiddenEventId
                deletedRows.push(rowId); // Ajouter l'ID au tableau des lignes supprimées
                row.remove(); // Supprimer la ligne du DOM
            });
        
            // Mettre à jour le stockage local avec les lignes supprimées
            localStorage.setItem('deletedRows', JSON.stringify([...new Set(deletedRows)])); // Éviter les doublons
        });
        
        // Gestionnaire d'événements pour les boutons de suppression
        $(document).on("click", ".delete_in_setting", function() {
            const row = $(this).closest("tr");
            const rowId = row.find('.hiddenEventId').val(); // Récupérer l'ID à partir de la classe hiddenEventId
        
            // Récupérer les lignes supprimées existantes
            let deletedRows = JSON.parse(localStorage.getItem('deletedRows')) || []; // Ajout de || [] pour éviter une erreur si null
            
            // Ajouter l'ID au tableau des lignes supprimées
            deletedRows.push(rowId);
            
            // Supprimer la ligne du DOM
            row.remove();
            
            // Mettre à jour le stockage local avec les lignes supprimées
            localStorage.setItem('deletedRows', JSON.stringify([...new Set(deletedRows)])); // Éviter les doublons
        });
        
    // $('.content_list_setting').click(function() {
    //     var eventId = $(this).data('id');
    //     $('.hiddenEventId').val(eventId);
    //     console.log('ID de l\'événement : ' + eventId);
    // });
    // const sect = $('.content_modal');
    //     sect.hide(); // Masque toutes les sections 
    //     // $('.content_list_setting_event').click(function(event) {
    //     //     $('.modal').fadeIn();
    //     //     sect.hide(); 
    //     //     $('.setting').hide();
    //     //     $('.content_modal.event_edit').slideDown(); 
    //     // });
    //     $('.content_list_setting_ticket_office').click(function(event) {
    //         $('.modal').fadeIn();
    //         sect.hide(); 
    //         $('.setting').hide();
    //         $('.content_modal.ticket_office_edit').slideDown(); 
    //     });
    //     $('.content_list_setting_organizer').click(function(event) {
    //         $('.modal').fadeIn();
    //         sect.hide(); 
    //         $('.setting').hide();
    //         $('.content_modal.organizer_edit').slideDown(); 
    //     });

       
    


    
    // --------------------------------------------------------end edit modal-------------------------------------
            $('.gestion').click(function(event) {
                event.preventDefault();
        
                const dropdownContent = $('#dropdownContentManagement');
        
                if (dropdownContent.css('display') === 'none') {
                    dropdownContent.fadeToggle();
                    dropdownContent.css('height', dropdownContent[0].scrollHeight + 'px');
                } else {
                    dropdownContent.css('height', '0');
                    setTimeout(function() {
                        dropdownContent.css('display', 'none');
                    }, 300);
                }
            });
            $(document).click(function(event) {
                if (!$(event.target).closest('#dropdownContentManagement').length && !$(event.target).is('.gestion')) {
                    $('#dropdownContentManagement').css('height', '0'); 
                    setTimeout(function() {
                        $('#dropdownContentManagement').fadeOut();
                    }, 300);
                    $('#dropdownContentManagement').fadeOut(); 
                }
            });

// =========================================================================================================
$('#participantSelect').change(function() {
    const selectAllOption = $(this).find('option[value="select_all"]');

    if (selectAllOption.is(':selected')) {
        // Si "Tous Sélectionner" est sélectionné, sélectionnez toutes les autres options
        $(this).find('option').not(selectAllOption).prop('selected', true);
        alert('tous selectionner!');
    } else {
        // Si "Tous Sélectionner" n'est pas sélectionné, désélectionnez-le
        selectAllOption.prop('selected', false);
    }
});
$('#emailForm').submit(function() {
    $('#participantSelect option:selected').each(function() {
        $(this).attr('selected', 'selected'); // S'assurer que les options restent marquées
    });
});
// =========================================================================================================
$('.grid-item').click(function() {
    $('#event-title').text($(this).data('nom'));
    $('#event-description').text($(this).data('description'));
    $('#event-category').text($(this).data('categorie'));
    $('#event-date-debut').text($(this).data('date-debut'));
    $('#event-heure-debut').text($(this).data('heure-debut'));
    $('#event-date-fin').text($(this).data('date-fin'));
    $('#event-heure-fin').text($(this).data('heure-fin'));
    $('#event-lieu').text($(this).data('lieu'));
    $('#event-adresse').text($(this).data('adresse'));
    $('#event-ville').text($(this).data('ville'));
    $('#event-places').text($(this).data('places'));
    $('#event-prix').text($(this).data('prix'));
    $('#event-organizer').text($(this).data('organisateur'));
    $('#event-contact').text($(this).data('contact'));
    $('#event-url').attr('href', $(this).data('url')).text($(this).data('url'));
    $('#event-visibilite').text($(this).data('visibilite'));
    $('#event-statut').text($(this).data('statut'));
    $('#event-image').attr('src', $(this).data('image'));
    $('#modal').fadeIn();
});

$('.close').click(function() {
    $('#modal').fadeOut();
});
// ----------------------------------------------------start graphe dashboard--------------------------------
    const ctx = $('#salesChart')[0].getContext('2d');

    // Exemple de données de ventes et de revenus (remplacez par vos données réelles)
    const salesData = {
        labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aout', 'Sept', 'Oct', 'Nov', 'Dec'], // Mois
        datasets: [
            {
                label: 'Ventes de Billets',
                data: [0, 0, 0, 5, 0, 0, 0, 0, 0, 0, 0, 0], // Données de ventes
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            },
            {
                label: 'Revenus',
                data: [0, 0, 0, 3, 0, 1, 0, 0, 0, 0, 0, 0], // Données de revenus
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 2
            }
        ]
    };

    // Configuration du graphique
    const salesChart = new Chart(ctx, {
        type: 'line', // Type de graphique
        data: salesData,
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

// ----------------------------------------------------@end graphe dashboard--------------------------------
// -----------------------------------------------------@start communication-----------------------------  



// -----------------------------------------------------@end communication-----------------------------   

        
    
});

// ------------------------------------------------------------------------------
// const setting = document.getElementById('setting_account');
// const contain_setting = document.getElementById('setting');
// const cancelButton = document.getElementById('btn_cancel');

// setting.addEventListener('click', () => {
//     contain_setting.style.display = 'flex';
// });
// cancelButton.addEventListener('click', () => {
//     contain_setting.style.display = 'none'; 
// });
// -------------------------------------------------------------------------



    
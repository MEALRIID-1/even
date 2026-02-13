/ Logique pour afficher/masquer les champs en fonction du mode de paiement choisi
document.addEventListener("DOMContentLoaded", function () {
    let paymentRadios = document.querySelectorAll('input[name="paymentMethod"]');
    paymentRadios.forEach(radio => {
        radio.addEventListener("change", function () {
            document.querySelectorAll('.payment-fields').forEach(field => {
                field.style.display = "none";
            });
            let selectedPayment = this.value;
            let paymentField = document.getElementById(selectedPayment + "Fields");
            if (paymentField) {
                paymentField.style.display = "block";
            }
        });
    });

    // Mettre à jour le total en fonction du nombre de places
    document.getElementById("nbrePlace").addEventListener("input", function () {
        let nbPlaces = parseInt(this.value) || 0;
        let total = nbPlaces * <?php echo $prix_event; ?> + <?php echo $frais; ?>;
        document.querySelector(".total span").innerText = "XAF" + total.toFixed(2);
    });
});

// Fonction pour ouvrir le modal et charger les informations de l'événement
function openPaymentModal(eventId) {
    const modal = document.getElementById("paymentModal");
    if (!modal) {
        console.error("Modal non trouvé dans le DOM");
        return;
    }

    // Charger les informations de l'événement dans le modal
    fetchEventDetails(eventId, function(eventDetails) {
        // Vérifier l'existence des éléments avant de les modifier
        const eventTitle = document.getElementById("eventTitle");
        const eventDateDisplay = document.getElementById("eventDateDisplay");
        const eventPriceDisplay = document.getElementById("eventPriceDisplay");
        const ticketQuantityDisplay = document.getElementById("ticketQuantityDisplay");
        const eventTotalPriceDisplay = document.getElementById("totalPriceDisplay");

        // Mettre à jour le modal avec les détails de l'événement si les éléments existent
        if (eventTitle && eventDateDisplay && eventPriceDisplay && ticketQuantityDisplay && totalPriceDisplay) {
            eventTitle.innerText = eventDetails.title;
            eventDateDisplay.innerText = eventDetails.date;
            eventPriceDisplay.innerText = "Prix: XAF" + eventDetails.price.toFixed(2);

            // Mettre à jour le résumé de la commande
            ticketQuantityDisplay.innerText = "Nombre de tickets: " + eventDetails.quantity;
            eventTotalPriceDisplay.innerText = "XAF" + eventDetails.totalPrice.toFixed(2);
        } else {
            console.error("Certains éléments nécessaires sont manquants dans le DOM.");
        }

        // Afficher le modal
        modal.style.display = "block";
    });
}

// Fonction pour récupérer les détails de l'événement depuis le serveur (en utilisant PHP pour injecter des données)
function fetchEventDetails(eventId, callback) {
    // Vous devriez remplacer ce code par une requête AJAX pour récupérer les données en temps réel
    const eventDetails = {
        title: "<?php echo $titre_event; ?>",
        date: "<?php echo $date_event; ?>",
        price: <?php echo $prix_event; ?>,
        quantity: 1, // Quantité de tickets (vous pouvez ajuster cette valeur en fonction de l'entrée utilisateur)
        totalPrice: <?php echo $prix_event + $frais; ?>
    };
    
    // Appeler le callback avec les détails de l'événement
    callback(eventDetails);
}


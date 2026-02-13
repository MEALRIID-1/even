$(document).ready(function () {
    // Charger les participants depuis la base de données
    $.ajax({
        url: "../../core/handler/communication/get_participant.php",
        type: "GET",
        success: function (data) {
            let participants = JSON.parse(data);
            let select = $("#participantSelect");
            select.empty();
            participants.forEach(function (participant) {
                select.append(`<option value="${participant.email}">${participant.nom} (${participant.email})</option>`);
            });
        },
        error: function () {
            console.error("Erreur de chargement des participants.");
        }
    });

    // Envoi du formulaire
    $("#emailForm").submit(function (event) {
        event.preventDefault();

        let subject = $("#emailSubject").val().trim();
        let body = $("#emailBody").val().trim();
        let recipients = $("#participantSelect").val();

        if (!subject || !body || recipients.length === 0) {
            alert("Veuillez remplir tous les champs.");
            return;
        }

        $.ajax({
            url: "send_email.php",
            type: "POST",
            data: {
                subject: subject,
                body: body,
                recipients: JSON.stringify(recipients)
            },
            success: function (response) {
                let result = JSON.parse(response);
                $("#emailResult").html(`<p>${result.message}</p>`).css("color", result.success ? "green" : "red");
            },
            error: function () {
                $("#emailResult").html("<p>Erreur de connexion au serveur.</p>").css("color", "red");
            }
        });
    });
});

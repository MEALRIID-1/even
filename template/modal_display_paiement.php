<?php
require __DIR__.'/../core/config.php';
require __DIR__.'/../PHPMailer-master/src/Exception.php';
require __DIR__.'/../PHPMailer-master/src/PHPMailer.php';
require __DIR__.'/../PHPMailer-master/src/SMTP.php';
include_once dirname(__DIR__, 1).'/core/handler/program-event.php';
require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/../TCPDF-main/tcpdf.php';

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use Stripe\Stripe;
// use TCPDF;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

$message = '';

try {
    // Créer la table paiement si elle n'existe pas
    $table_check = $bdd->query("SHOW TABLES LIKE 'paiement'");
    if ($table_check->rowCount() == 0) {
        $bdd->exec('CREATE TABLE paiement (
            id INT AUTO_INCREMENT PRIMARY KEY,
            prenom VARCHAR(50),
            nom VARCHAR(50),
            email VARCHAR(100),
            nombre_places INT,
            mode_paiement VARCHAR(50),
            total DECIMAL(10,2),
            date_paiement TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )');
    }
    $titre_event = 'My event';
    $prix_event = 100;
    $date_debut = '';
    $date_fin = '';
    
    if (isset($_GET['do']) && is_numeric($_GET['do'])) {
        $eventId = (int) $_GET['do'];
    
        // Charger l'événement
        $stmt = $bdd->prepare('SELECT nom_evenement, date_debut, prix_place FROM evenements WHERE id = :event_id');
        $stmt->bindParam(':event_id', $eventId, PDO::PARAM_INT);
        $stmt->execute();
    
        $event = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($event) {
            $titre_event = $event['nom_evenement'] ?? $titre_event;
            $prix_event = $event['prix_place'] ?? $prix_event;
            $date_debut = $event['date_debut'] ?? $date_debut;
            $date_fin = $event['date_fin'] ?? $date_fin;
        } else {
            echo json_encode(["success" => false, "message" => "Aucun événement trouvé pour cet ID."]);
            exit;
        }
    } 
    // Variables pour la réservation
    $total = 0;
    $nbre_place = 0;
    $frais = 100; // Frais fixes

    // Si le formulaire est soumis
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $prenom = $_POST['firstName'];
        $nom = $_POST['lastName'];
        $email = $_POST['email'];
        $nbre_place = intval($_POST['nbrePlace']);
        $mode_paiement = $_POST['paymentMethod'];
        $total = $nbre_place * $prix_event + $frais; // Total avec frais

        if ($email !== $_POST['confirmEmail']) {
            throw new Exception('Les emails ne correspondent pas.');
        }

        // Traitement du paiement en fonction du mode sélectionné
        if ($mode_paiement === 'creditCard') {
            // Traitement Stripe si paiement par carte
            Stripe::setApiKey('sk_live_VOTRE_CLE_SECRETE'); // clé réelle Stripe

            \Stripe\Charge::create([
                'amount' => $total * 100, // en centimes
                'currency' => 'eur',
                'description' => "Paiement pour $titre_event",
                'source' => $_POST['stripeToken'],
                'receipt_email' => $email,
            ]);
        } elseif ($mode_paiement === 'paypal') {
            // Traitement PayPal (simulé ici, vous devez implémenter la logique PayPal)
            // Code de vérification de paiement PayPal ici
        } elseif ($mode_paiement === 'orangeMoney') {
            // Traitement Orange Money
            // Code de vérification de paiement Orange Money ici
        } elseif ($mode_paiement === 'mobileMoney') {
            // Traitement Mobile Money
            // Code de vérification de paiement Mobile Money ici
        }

        // Enregistrer dans la BDD
        $insert = $bdd->prepare('INSERT INTO paiement (prenom, nom, email, nombre_places, mode_paiement, total) 
                                 VALUES (?, ?, ?, ?, ?, ?)');
        $insert->execute([$prenom, $nom, $email, $nbre_place, $mode_paiement, $total]);

        $id_paiement = $bdd->lastInsertId();

        // Générer un ticket PDF avec QR Code
        $qrText = "Reservation ID: $id_paiement\n$prenom $nom\n$email\nPlaces: $nbre_place\nTotal: $total XAF";

        $qrCode = new Builder();
        $result = $qrCode->data($qrText)->size(200)->build();
        $tmpDir = __DIR__ . "/tmp";
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0777, true); // Crée le dossier avec accès complet
        }

        $qrPath = __DIR__."/tmp/qr_$id_paiement.png";
        file_put_contents($qrPath, $result->getString());

        $pdfPath = __DIR__."/tmp/ticket_$id_paiement.pdf";

        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Write(0, 'Ticket de réservation', '', 0, 'L', true, 0, false, false, 0);
        $pdf->Ln(5);
        $pdf->Write(0, $qrText, '', 0, 'L', true, 0, false, false, 0);
        $pdf->Image($qrPath, 15, 60, 50);
        $pdf->Output($pdfPath, 'F');

        // Envoyer email de confirmation
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'hackpseudo84@gmail.com'; 
        $mail->Password = 'ohtvadugokootqzo'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
        $mail->Port = 587;

        $mail->CharSet = 'UTF-8';          // ✅ Encodage UTF-8
        $mail->Encoding = 'base64';
        // Expéditeur
        $mail->setFrom('hackpseudo84@gmail.com', 'My event');
        $mail->addAddress($email, "$prenom $nom");
        $mail->Subject = "Confirmation de réservation pour $titre_event";
        $mail->Body = "Bonjour $prenom,\n\nMerci pour votre réservation de $nbre_place place(s).\nCi-joint votre ticket en PDF.\n\nÀ bientôt !";
        $mail->addAttachment($pdfPath);

        $mail->send();

        $message = 'Réservation réussie ! Un ticket PDF vous a été envoyé.';
    }
} catch (Exception $e) {
    $message = 'Erreur : '.$e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/modal_display_paiement.css?<?= filemtime('../css/modal_display_paiement.css'); ?>">
    <title>Document</title>
</head>
<body>

<!-- HTML du formulaire de paiement -->
<div id="paymentModal" class="paymentModal modal" onclick="openPaymentModal(<?php echo $eventId; ?>)">
    <div class="content">
    <span id="close">&times;</span>
    <form action="" method="POST">
        <div class="modal-content">
            <div class="billing-info">
                <h1>Informations de facturation</h1>
                <div class="form-group">
                    <input type="text" id="firstName" name="firstName" placeholder="Prénom *" required>
                </div>
                <div class="form-group">
                    <input type="text" id="lastName" name="lastName" placeholder="Nom" required>
                </div>
                <div class="form-group">
                    <input type="email" id="email" name="email" placeholder="Adresse email *" required>
                </div>
                <div class="form-group">
                    <input type="email" id="confirmEmail" name="confirmEmail" placeholder="Confirmer l'adresse email *" required>
                </div>
                <div class="form-group">
                    <input type="number" id="nbrePlace" name="nbrePlace" placeholder="Nombre de place" required>
                </div>
            </div>

            <!-- Modes de paiement -->
            <h3>Mode de paiement</h3>
            <div class="payment-options">
                <label>
                    <input type="radio" name="paymentMethod" value="creditCard" id="creditCardRadio"> Carte de crédit ou de débit
                </label>
                <div id="creditCardFields" class="payment-fields" style="display: none;">
                    <div class="form-group">
                        <label for="cardNumber">Numéro de carte *</label>
                        <input type="text" id="cardNumber" name="cardNumber">
                    </div>
                    <div class="form-group">
                        <label for="expirationDate">Date d'expiration * (MM / AA)</label>
                        <input type="text" id="expirationDate" name="expirationDate" placeholder="MM / YY">
                    </div>
                    <div class="form-group">
                        <label for="securityCode">Code de sécurité *</label>
                        <input type="text" id="securityCode" name="securityCode">
                    </div>
                </div>

                <label>
                    <input type="radio" name="paymentMethod" value="paypal"> PayPal
                </label>
                <div id="paypalFields" class="payment-fields" style="display: none;">
                    <div class="form-group">
                        <label for="paypalAccount">Compte PayPal *</label>
                        <input type="text" id="paypalAccount" name="paypalAccount">
                    </div>
                </div>

                <label>
                    <input type="radio" name="paymentMethod" value="orangeMoney"> Orange Money
                </label>
                <div id="orangeMoneyFields" class="payment-fields" style="display: none;">
                    <div class="form-group">
                        <label for="orangeMoneyNumber">Numéro Orange Money *</label>
                        <input type="number" id="orangeMoneyNumber" name="orangeMoneyNumber">
                    </div>
                </div>

                <label>
                    <input type="radio" name="paymentMethod" value="mobileMoney"> Mobile Money
                </label>
                <div id="mobileMoneyFields" class="payment-fields" style="display: none;">
                    <div class="form-group">
                        <label for="mobileMoneyNumber">Numéro Mobile Money *</label>
                        <input type="number" id="mobileMoneyNumber" name="mobileMoneyNumber">
                    </div>
                </div>
            </div>

            <button id="reserveButton">Réserver</button>
        </div>
    </form>

    <!-- Résumé de la commande -->
    <div class="content-info">
        <h2>Résumé de la commande</h2>
        <div class="summary-item">
            <strong>Evenement</strong>
            <span id="eventTitle"><?php echo htmlspecialchars($titre_event); ?></span>
        </div>

        <p id="eventDateDisplay"><?php echo date('F d, Y', strtotime($date_debut)); ?> - <?php echo date('F d, Y', strtotime($date_fin)); ?></p>

        <div class="summary-item">
            <strong>Prix</strong>
            <span id="eventPriceDisplay">XAF <?php echo number_format($prix_event, 2); ?></span>
        </div>

        <div class="summary-item">
            <strong>Total</strong>
            <span id="eventTotalPriceDisplay"></span>
        </div>

        <div class="summary-item">
            <strong>Taxe <span class="fees-info"><i>i</i></span></strong>
            <span>XAF <?php echo number_format($frais, 2); ?></span>
        </div>

        <div class="ticket">
            <span></span>
        </div>

        <p id="ticketQuantityDisplay"></p>

        <div class="total">
            <strong>Total</strong>
            <span id="totalPriceDisplay"></span>
        </div>
    </div>
    </div>
</div>

<script>
// Logique pour afficher/masquer les champs en fonction du mode de paiement choisi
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
        document.querySelector(".ticket span").innerText = nbPlaces + " -xplace";
    });
});


document.addEventListener("DOMContentLoaded", function () {
    const closeButton = document.getElementById("close");

    if (closeButton) {
        closeButton.addEventListener("click", function () {
            window.location.href = "../index.php?p=evenement"; // 🔁 Redirection vers la page souhaitée
        });
    }
});

</script>

<?php if ($message): ?>
    <script>alert("<?php echo addslashes($message); ?>");</script>
<?php endif; ?>
</body>
</html>
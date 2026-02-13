<?php
use PHPMailer\PHPMailer\PHPMailer;

$subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$recipients = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$btn = filter_input(INPUT_POST, 'sendEmail', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

// Correction du chemin vers mail.php
require dirname(__DIR__, 2).'/core/handler/communication/mail.php';

if (isset($btn) && $btn == 'sendEmail') {
    $mail = new PHPMailer(true);
    EnvoieMail($mail, $subject, $message, $recipients);
}
?>

<section class="manage manage_communication">
    <header>
        <h1>GESTION MARKETING & COMMUNICATION</h1>
    </header>
    <div class="container">
        <!-- Outils de Marketing par Email -->
        <div class="card">
            <div class="card-header">Outils de Marketing par Email</div>
            <div class="card-body">
                <form action="" method="POST" id="emailForm">
                    <label for="emailSubject">Objet de l'Email</label>
                    <input type="text" id="emailSubject" name="subject" placeholder="Écrivez votre message" required>
                    
                    <label for="emailBody">Corps de l'Email</label>
                    <textarea id="message" name="message" placeholder="Écrivez votre message" rows="5" required></textarea>
                    
                    <label for="participantSelect">Sélectionner des Participants</label>
                    <select id="participantSelect" name="email" placeholder="Votre e-mail"  multiple required>
                        <option value="select_all">Tous Sélectionner</option>
                        <?= $do::getPaticipantOptions(); ?>
                    </select>
                        
                    <button type="submit" name="sendEmail" value="sendEmail" class="submit-btn">Envoyer Email</button>
                </form>
                <div id="emailResult"></div>
            </div>
        </div>

        <!-- Gestion des Réseaux Sociaux -->
        <div class="card">
            <div class="card-header">Gestion des Réseaux Sociaux</div>
            <div class="card-body">
                <form id="socialMediaForm">
                    <label for="imageUpload">Télécharger une image</label>
                    <input type="file" id="imageUpload" accept="image/*">
                    
                    <label for="socialPost">Message à publier</label>
                    <textarea id="socialPost" rows="5" required></textarea>
                    
                    <label for="platformSelect">Sélectionner les Plateformes</label>
                    <select id="platformSelect" multiple>
                        <option value="eventdriss">EVENTDRISS</option>
                        <option value="google">GOOGLE</option>
                    </select>
                    
                    <button type="submit">Publier</button>
                </form>
                <div id="socialResult"></div>
            </div>
        </div>
    </div>
    </div>
</section>
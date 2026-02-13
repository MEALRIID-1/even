<?php

// Vérifie le bon chemin du dossier PHPMailer
require __DIR__.'/../../../PHPMailer-master/src/Exception.php';
require __DIR__.'/../../../PHPMailer-master/src/PHPMailer.php';
require __DIR__.'/../../../PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

function EnvoieMail($mail, $subject, $content, $recipients)
{
    try {
        // 🔹 Vérifier et convertir en tableau si nécessaire
        if (empty($recipients)) {
            throw new Exception('Aucun destinataire spécifié !');
        }

        if (!is_array($recipients)) {
            $recipients = [$recipients]; // Convertir une seule adresse en tableau
        }

        // Configuration du serveur SMTP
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

        // Expéditeur
        $mail->setFrom('hackpseudo84@gmail.com', 'My event');

        // 🔹 Ajouter les destinataires
        $validRecipients = [];
        foreach ($recipients as $email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) { // Vérifier si l'email est valide
                $mail->addAddress($email);
                $validRecipients[] = $email;
            }
        }

        if (empty($validRecipients)) {
            throw new Exception('Aucune adresse email valide trouvée.');
        }

        // Contenu de l'email
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; background-color: #000; color: #fff; text-align: center; }
                .container { background-color: rgba(0, 0, 0, 0.7); padding: 20px; border-radius: 10px; }
                .validation-code { font-size: 20px; font-weight: bold; color: #00bfff; margin-top: 10px; }
            </style>
        </head>
        <body>
            <div class="container">
                <h2> Bienvenue chez My event!</h2>
                <p>'.htmlspecialchars($content).'</p>
                <div class="validation-code"><a href="https://www.myevent.com/fr/home">www.Myevent.com</a></div>
            </div>
        </body>
        </html>';

        $mail->AltBody = strip_tags($content);

        // Envoyer le mail
        $mail->send();
        echo "<script type='text/javascript'>alert('Emails envoyés avec succès à ".count($validRecipients)." destinataire(s) !');</script>";
    } catch (Exception $e) {
        echo "Erreur lors de l'envoi du mail : ".$e->getMessage();
    }
}

// 🔹 Exemple d'utilisation (Tester avec une seule adresse ou un tableau)
$mail = new PHPMailer(true);
$recipients = ['email1@example.com', 'email2@example.com']; // Tester aussi avec une seule adresse "email@example.com"
EnvoieMail($mail, 'Test', 'Ceci est un test', $recipients);

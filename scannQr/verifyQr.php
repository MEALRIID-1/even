<?php

if (!isset($_POST['qrText'])) {
    echo 'QR invalide';
    exit;
}

$qrText = $_POST['qrText'];

// Extraire l'ID
if (preg_match('/Reservation ID:\s*(\d+)/', $qrText, $matches)) {
    $id = (int) $matches[1];
    $qrPath = __DIR__."/../template/tmp/qr_$id.png";

    if (file_exists($qrPath)) {
        echo "✅ Accès autorisé (QR #$id)";
    } else {
        echo '❌ Accès refusé (QR non reconnu)';
    }
} else {
    echo ' Accès refusé (QR non reconnu)❌';
}

<?php

header('Content-Type: application/json');
include '../../config.php';
// Connexion à la base de données
try {
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Erreur de connexion à la base de données.']);
    exit;
}

// Vérifier que l'ID de l'événement est bien passé
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    echo json_encode(['error' => 'ID d\'événement invalide ou manquant.']);
    exit;
}

$eventId = intval($_POST['id']);

try {
    // Récupération de l'événement depuis la base de données
    $stmt = $bdd->prepare('SELECT nom_evenement, date_debut, prix_place FROM evenements WHERE id = :event_id');
    $stmt->bindParam(':event_id', $eventId, PDO::PARAM_INT);
    $stmt->execute();

    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($event) {
        // Ajouter les frais si besoin
        $frais = 250; // à adapter selon ta logique

        $eventDetails = [
            'title' => $event['nom_evenement'],
            'date' => $event['date_debut'],
            'price' => floatval($event['prix_place']),
            'quantity' => 1, // Valeur par défaut (à modifier si tu veux)
            'totalPrice' => floatval($event['prix_place']) + $frais,
        ];

        echo json_encode($eventDetails);
    } else {
        echo json_encode(['error' => 'Événement non trouvé.']);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => 'Erreur lors de la récupération des données.']);
}

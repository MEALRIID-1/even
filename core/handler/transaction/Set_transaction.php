<?php

header('Content-Type: application/json');
include '../../../core/config.php';

try {
    // Création de la table si elle n'existe pas
    $bdd->exec("CREATE TABLE IF NOT EXISTS transactions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        type ENUM('revenu', 'depense') NOT NULL,
        montant DECIMAL(10,2) NOT NULL,
        mode_paiement VARCHAR(50) NOT NULL,
        date_transaction TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    die(json_encode(['status' => 'error', 'message' => 'Erreur SQL : '.$e->getMessage()]));
}

// Gestion des requêtes AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = isset($_POST['type']) ? trim($_POST['type']) : '';
    $montant = isset($_POST['montant']) ? floatval($_POST['montant']) : 0;
    $mode = isset($_POST['mode_paiement']) ? trim($_POST['mode_paiement']) : '';

    if (!empty($type) && $montant > 0 && !empty($mode)) {
        try {
            $stmt = $bdd->prepare('INSERT INTO transactions (type, montant, mode_paiement) VALUES (?, ?, ?)');
            $stmt->execute([$type, $montant, $mode]);
            echo json_encode(['status' => 'success', 'message' => 'Transaction ajoutée !']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Erreur SQL : '.$e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Données invalides']);
    }
    exit;
}

// Récupération des transactions
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $bdd->query('SELECT * FROM transactions ORDER BY date_transaction DESC');
        $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($transactions);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Erreur SQL : '.$e->getMessage()]);
    }
    exit;
}

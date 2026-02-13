<?php
include('../../config.php');

if (isset($_POST['id'])) {
    $organizerId = intval($_POST['id']);

    // Préparer la requête SQL
    $stmt = $bdd->prepare("SELECT * FROM organisateurs WHERE id = ?");
    $stmt->execute([$organizerId]);
    $organizer = $stmt->fetch(PDO::FETCH_ASSOC);
    // var_dump($event['nom_evenement']);
    if ($organizer) {
        echo json_encode(["success" => true, "data" => $organizer]);
    } else {
        echo json_encode(["success" => false, "message" => "Aucun billet trouvé."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "ID manquant."]);
}
?>

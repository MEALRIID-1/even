<?php
include('../../config.php');

if (isset($_POST['id'])) {
    $eventId = intval($_POST['id']);

    // Préparer la requête SQL
    $stmt = $bdd->prepare("SELECT * FROM evenements WHERE id = ?");
    $stmt->execute([$eventId]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);
    // var_dump($event['nom_evenement']);
    if ($event) {
        echo json_encode(["success" => true, "data" => $event]);
    } else {
        echo json_encode(["success" => false, "message" => "Aucun événement trouvé."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "ID manquant."]);
}
?>

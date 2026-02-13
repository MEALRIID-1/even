<?php
include('../../config.php');

if (isset($_POST['id'])) {
    $ticketId = intval($_POST['id']);

    // Préparer la requête SQL
    $stmt = $bdd->prepare("SELECT * FROM billetterie WHERE id = ?");
    $stmt->execute([$ticketId]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
    // var_dump($event['nom_evenement']);
    if ($ticket) {
        echo json_encode(["success" => true, "data" => $ticket]);
    } else {
        echo json_encode(["success" => false, "message" => "Aucun billet trouvé."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "ID manquant."]);
}
?>

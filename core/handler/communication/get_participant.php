<?php
include '../../../core/config.php';

try {
    $stmt = $bdd->prepare('SELECT nom, email FROM participants');
    $stmt->execute();
    $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($participants);
} catch (Exception $e) {
    echo json_encode([]);
}
?>


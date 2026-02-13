<?php
include('../../../core/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (!isset($bdd)) {
            throw new Exception("Connexion à la base de données non établie.");
        }

        $id = !empty($_POST['modif']) ? intval($_POST['modif']) : null;
        $ticket = null;

        if ($id) {
            // Vérifier si l'événement existe dans la billetterie
            $stmt = $bdd->prepare("SELECT id FROM billetterie WHERE id = ?");
            $stmt->execute([$id]);
            $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // Construire les données pour la requête
        $data = [
            'evenement_id' => intval($_POST['evenement_id']),
            'nom_billetterie' => trim($_POST['nom_billetterie']),
            'description_billetterie' => trim($_POST['description_billetterie']),
            'type_billet' => trim($_POST['type_billet']),
            'prix_billet' => floatval($_POST['prix_billet']),
            'nombre_billets_disponibles' => intval($_POST['nombre_billets_disponibles']),
            'date_debut_vente' => $_POST['date_debut_vente'],
            'heure_debut_vente' => $_POST['heure_debut_vente'],
            'date_fin_vente' => !empty($_POST['date_fin_vente']) ? $_POST['date_fin_vente'] : null,
            'heure_fin_vente' => !empty($_POST['heure_fin_vente']) ? $_POST['heure_fin_vente'] : null,
            'limite_billets_par_personne' => intval($_POST['limite_billets_par_personne']),
            'conditions_particulieres' => trim($_POST['conditions_particulieres']),
            'statut_billetterie' => trim($_POST['statut_billetterie']),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($ticket) {
            // Mise à jour de la billetterie existante (sans `created_at`)
            $sql = "UPDATE billetterie SET
                evenement_id = :evenement_id,
                nom_billetterie = :nom_billetterie,
                description_billetterie = :description_billetterie,
                type_billet = :type_billet,
                prix_billet = :prix_billet,
                nombre_billets_disponibles = :nombre_billets_disponibles,
                date_debut_vente = :date_debut_vente,
                heure_debut_vente = :heure_debut_vente,
                date_fin_vente = :date_fin_vente,
                heure_fin_vente = :heure_fin_vente,
                limite_billets_par_personne = :limite_billets_par_personne,
                conditions_particulieres = :conditions_particulieres,
                statut_billetterie = :statut_billetterie,
                updated_at = :updated_at
                WHERE id = :id";

            $data['id'] = $id; // Ajout de l'ID manquant dans `$data`
        } else {
            // Ajout d'un nouveau ticket
            $sql = "INSERT INTO billetterie (
                evenement_id, nom_billetterie, description_billetterie, type_billet, prix_billet, nombre_billets_disponibles,
                date_debut_vente, heure_debut_vente, date_fin_vente, heure_fin_vente, limite_billets_par_personne,
                conditions_particulieres, statut_billetterie, created_at, updated_at
            ) VALUES (
                :evenement_id, :nom_billetterie, :description_billetterie, :type_billet, :prix_billet, :nombre_billets_disponibles,
                :date_debut_vente, :heure_debut_vente, :date_fin_vente, :heure_fin_vente, :limite_billets_par_personne,
                :conditions_particulieres, :statut_billetterie, NOW(), :updated_at
            )";

            $data['created_at'] = date('Y-m-d H:i:s'); // Ajouter `created_at` pour l'insertion
        }

        $requete = $bdd->prepare($sql);
        if ($requete->execute($data)) {
            echo json_encode(['success' => true, 'message' => 'Billetterie enregistrée avec succès !']);
            header('Location: ../../../pages/admin/management.php?p=billeterie');
            // exit; // Arrêter l'exécution après succès
        } else {
            throw new Exception("Erreur lors de l'enregistrement.");
        }

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
    }
}
?>

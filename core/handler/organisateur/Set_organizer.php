<?php
include('../../../core/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (!isset($bdd)) {
            throw new Exception("Connexion à la base de données non établie.");
        }

        $id = !empty($_POST['modif']) ? intval($_POST['modif']) : null;
        $organizer = null;

        if ($id) {
            // Vérifier si l'organisateur existe
            $stmt = $bdd->prepare("SELECT id FROM organisateurs WHERE id = ?");
            $stmt->execute([$id]);
            $organizer = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // Vérification du mot de passe
        if (!empty($_POST['password']) && $_POST['password'] === $_POST['confirm_password']) {
            $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        } else {
            throw new Exception("Les mots de passe ne correspondent pas.");
        }

        // Construire les données pour la requête
        $data = [
            'nom' => trim($_POST['nom']),
            'prenom' => trim($_POST['prenom']),
            'email' => trim($_POST['email']),
            'telephone' => !empty($_POST['telephone']) ? trim($_POST['telephone']) : null,
            'date_naissance' => !empty($_POST['date_naissance']) ? $_POST['date_naissance'] : null,
            'username' => trim($_POST['username']),
            'statut_organizer' => trim($_POST['statut_organizer']),
            'password' => $hashed_password,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($organizer) {
            // Mise à jour d'un organisateur existant
            $sql = "UPDATE organisateurs SET
                nom = :nom,
                prenom = :prenom,
                email = :email,
                telephone = :telephone,
                date_naissance = :date_naissance,
                username = :username,
                statut_organizer = :statut_organizer,
                password = :password,
                updated_at = :updated_at
                WHERE id = :id";

            $data['id'] = $id; // Ajout de l'ID dans $data
        } else {
            // Ajout d'un nouvel organisateur
            $sql = "INSERT INTO organisateurs (
                nom, prenom, email, telephone, date_naissance, username, statut_organizer, password, created_at, updated_at
            ) VALUES (
                :nom, :prenom, :email, :telephone, :date_naissance, :username, :statut_organizer, :password, NOW(), :updated_at
            )";
        }

        $requete = $bdd->prepare($sql);
        if ($requete->execute($data)) {
            echo json_encode(['success' => true, 'message' => "Organisateur enregistré avec succès !"]);
            header('Location: ../../../pages/admin/management.php?p=organisateur');
            exit;
        } else {
            throw new Exception("Erreur lors de l'enregistrement.");
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => "Erreur serveur : " . $e->getMessage()]);
    }
}
?>

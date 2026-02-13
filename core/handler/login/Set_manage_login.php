<?php

session_start();
include '../../config.php'; // Connexion à la base de données

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $identifier = trim($_POST['nom']); // Peut être email, prénom ou nom
    $password = trim($_POST['password']);

    if (empty($identifier) || empty($password)) {
        $_SESSION['errors'] = ['Veuillez remplir tous les champs.'];
        header('Location: ../../../index.php?p=login');
        exit();
    }

    try {
        // Vérifier dans les PARTICIPANTS (avec email, prénom ou nom)
        $stmt = $bdd->prepare('
            SELECT id, firstname, lastname, email, phone, password 
            FROM login 
            WHERE email = :identifier OR firstname = :identifier OR lastname = :identifier
        ');
        $stmt->execute(['identifier' => $identifier]);
        $participant = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($participant && password_verify($password, $participant['password'])) {
            $_SESSION['user_id'] = $participant['id'];
            $_SESSION['role'] = 'participant';
            $_SESSION['firstname'] = $participant['firstname'];
            $_SESSION['lastname'] = $participant['lastname'];
            $_SESSION['email'] = $participant['email'];
            $_SESSION['phone'] = $participant['phone'];

            header('Location: ../../../index.php?p=evenement');
            exit();
        }

        // Vérifier dans les ORGANISATEURS (avec email ou username)
        $stmt = $bdd->prepare('
            SELECT id, nom, prenom, email, telephone, username, statut_organizer, password 
            FROM organisateurs 
            WHERE email = :identifier OR username = :identifier
        ');
        $stmt->execute(['identifier' => $identifier]);
        $organisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($organisateur && password_verify($password, $organisateur['password'])) {
            $_SESSION['user_id'] = $organisateur['id'];
            $_SESSION['role'] = 'organisateur';
            $_SESSION['nom'] = $organisateur['nom'];
            $_SESSION['prenom'] = $organisateur['prenom'];
            $_SESSION['email'] = $organisateur['email'];
            $_SESSION['telephone'] = $organisateur['telephone'];
            $_SESSION['username'] = $organisateur['username'];
            $_SESSION['statut_organizer'] = $organisateur['statut_organizer'];

            header('Location: ../../../pages/admin/management.php');
            exit();
        }

        // Aucun utilisateur trouvé
        $_SESSION['errors'] = ['Aucun compte trouvé avec cet identifiant.'];
        header('Location: ../../../index.php?p=login');
        exit();
    } catch (PDOException $e) {
        $_SESSION['errors'] = ['Erreur de connexion à la base de données.'];
        header('Location: ../../../index.php?p=login');
        exit();
    }
}

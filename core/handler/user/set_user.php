<?php

include '../../config.php'; // Inclut la connexion à la base de données

session_start(); // Démarrer la session pour récupérer l'utilisateur connecté

try {
    // Vérification de la connexion à la base de données
    if (!isset($bdd) || !$bdd instanceof PDO) {
        throw new Exception("La connexion à la base de données n'est pas correctement établie.");
    }

    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Utilisateur non authentifié.');
    }
    $userId = $_SESSION['user_id']; // Récupération de l'ID de l'utilisateur connecté

    // Vérifier si la table `user` existe
    $tableCheckQuery = "SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'user'";
    $stmt = $bdd->query($tableCheckQuery);
    $tableExists = $stmt->fetchColumn() > 0;

    if (!$tableExists) {
        // Créer la table si elle n'existe pas
        $createTableQuery = '
            CREATE TABLE user (
                id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT UNIQUE NOT NULL,
                photo VARCHAR(255) NULL,
                lastName VARCHAR(100) NULL,
                firstName VARCHAR(100) NULL,
                phone1 VARCHAR(20) NULL,
                phone2 VARCHAR(20) NULL,
                job VARCHAR(100) NULL,
                company VARCHAR(100) NULL,
                webSite VARCHAR(255) NULL,
                adress1 VARCHAR(255) NULL,
                adress2 VARCHAR(255) NULL,
                city VARCHAR(100) NULL,
                country VARCHAR(100) NULL,
                CodePostal VARCHAR(20) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ';
        $bdd->exec($createTableQuery);
    }

    // Vérifier si l'utilisateur a déjà des infos enregistrées
    $query = 'SELECT * FROM user WHERE user_id = ?';
    $stmt = $bdd->prepare($query);
    $stmt->execute([$userId]);
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);

    // Récupération et validation des entrées POST
    $fields = ['lastName', 'firstName', 'phone1', 'phone2', 'job', 'company', 'webSite', 'adress1', 'adress2', 'city', 'country', 'CodePostal'];
    $userDataPost = [];
    foreach ($fields as $field) {
        $userDataPost[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : null;
    }

    // Gestion du fichier photo
    $photoPath = $userData['photo'] ?? null;
    if (!empty($_FILES['photo']['name'])) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        $fileExtension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

        if (!in_array($fileExtension, $allowedExtensions)) {
            throw new Exception('Format de fichier non autorisé.');
        }
        if ($_FILES['photo']['size'] > 2 * 1024 * 1024) { // 2 Mo max
            throw new Exception('Le fichier est trop volumineux (max 2 Mo).');
        }

        // Création du dossier d'upload si inexistant
        $uploadDir = '../../../images/uploads/user/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Générer un nom unique pour la photo
        $photoPath = $uploadDir."user_{$userId}_".time().'.'.$fileExtension;
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath)) {
            throw new Exception('Erreur lors de l\'upload du fichier.');
        }
    }

    // Mise à jour ou insertion des données utilisateur
    if ($userData) {
        // Mise à jour des informations existantes
        $updateQuery = 'UPDATE user SET photo=?, lastName=?, firstName=?, phone1=?, phone2=?, job=?, company=?, webSite=?, adress1=?, adress2=?, city=?, country=?, CodePostal=? WHERE user_id=?';
        $stmt = $bdd->prepare($updateQuery);
        $stmt->execute(array_merge([$photoPath], array_values($userDataPost), [$userId]));
    } else {
        // Insertion d'un nouvel utilisateur
        $insertQuery = 'INSERT INTO user (user_id, photo, lastName, firstName, phone1, phone2, job, company, webSite, adress1, adress2, city, country, CodePostal) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = $bdd->prepare($insertQuery);
        $stmt->execute(array_merge([$userId, $photoPath], array_values($userDataPost)));
    }

    // Redirection après succès
    header('Location: ../../../index.php?p=evenement');
    exit();
} catch (Exception $e) {
    // Affichage des erreurs proprement
    die('Erreur: '.$e->getMessage());
}

<?php

session_start();
include '../../config.php';

$_SESSION['errors'] = [];
$_SESSION['success'] = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = htmlspecialchars(trim($_POST['firstname'] ?? ''));
    $lastname = htmlspecialchars(trim($_POST['lastname'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $gender = htmlspecialchars($_POST['gender'] ?? '');

    $_SESSION['firstname'] = $firstname;
    $_SESSION['lastname'] = $lastname;
    $_SESSION['phone'] = $phone;
    $_SESSION['email'] = $email;
    $_SESSION['gender'] = $gender;

    if (empty($firstname) || empty($lastname) || empty($phone) || empty($email) || empty($password) || empty($gender)) {
        $_SESSION['errors'][] = 'Tous les champs sont obligatoires.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['errors'][] = 'Adresse email invalide.';
    }

    if (!preg_match('/^\+?[0-9\s\-\(\)]{7,20}$/', $phone)) {
        $_SESSION['errors'][] = 'Numéro de téléphone invalide.';
    }

    if (strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[\W]/', $password)) {
        $_SESSION['errors'][] = 'Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.';
    }

    $stmt = $bdd->prepare('SELECT id FROM login WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $_SESSION['errors'][] = 'Cet email est déjà utilisé.';
    }

    if (empty($_SESSION['errors'])) {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $insertSQL = 'INSERT INTO login (firstname, lastname, phone, email, password, gender) VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $bdd->prepare($insertSQL);
        if ($stmt->execute([$firstname, $lastname, $phone, $email, $passwordHash, $gender])) {
            $_SESSION['success'] = 'Inscription réussie !';
        } else {
            $_SESSION['errors'][] = "Erreur lors de l'inscription.";
        }
    }
}
// Après avoir défini $_SESSION['errors'] ou $_SESSION['success']
header('Location: ../../../index.php?p=connexion');
exit();

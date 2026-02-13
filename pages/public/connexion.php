<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - My event</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/connexion.css">
</head>
<body>
    <div class="container">
        <form action="core/handler/login/Set_log.php" method="POST" class="login-form">
            <h2>Inscription à My event</h2>
            <div class="form-group">
                <label>Prénom :</label>
                <input type="text" name="firstname" value="<?php echo htmlspecialchars($_SESSION['firstname'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Nom :</label>
                <input type="text" name="lastname" value="<?php echo htmlspecialchars($_SESSION['lastname'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Téléphone :</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($_SESSION['phone'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Email :</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Mot de passe :</label>
                <input type="password" name="password">
            </div>

            <div class="form-group">
                <label>Genre :</label>
                <select name="gender">
                    <option value="">Sélectionner</option>
                    <option value="male" <?php echo (($_SESSION['gender'] ?? '') == 'male') ? 'selected' : ''; ?>>Homme</option>
                    <option value="female" <?php echo (($_SESSION['gender'] ?? '') == 'female') ? 'selected' : ''; ?>>Femme</option>
                </select>
            </div>

            <button type="submit">S'inscrire</button>

            <?php if (!empty($_SESSION['errors'])): ?>
                <p class="error"><?php echo implode('<br>', $_SESSION['errors']); ?></p>
            <?php endif; ?>

            <?php if (!empty($_SESSION['success'])): ?>
                <p class="success"><?php echo $_SESSION['success']; ?></p>
            <?php endif; ?>
            <p class="message">Déja inscrit ? <a href="index.php?p=login">Se connecter</a></p>
        </form>
            <div class="design_1"></div>
            <div class="design_2"></div>

<?php
// Effacer les messages après affichage
unset($_SESSION['errors']);
unset($_SESSION['success']);
unset($_SESSION['firstname'], $_SESSION['lastname'], $_SESSION['phone'], $_SESSION['email'], $_SESSION['gender']);
?>


    <script src="script.js"></script>
</body>
</html>

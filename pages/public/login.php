<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - My event</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="container">
        <form action="core/handler/login/Set_manage_login.php" method="POST" class="login-form">
            <h2>Connexion à My event</h2>
            <div class="form-group">
                <label for="nom">Nom/Email</label>
                <input type="text" id="nom" name="nom" required placeholder="Entrez votre nom ou votre email">
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required placeholder="Entrez votre mot de passe">
            </div>
            <button type="submit">Se connecter</button>
            <p class="message">Pas encore inscrit ? <a href="index.php?p=connexion">Créer un compte</a></p>
        </form>
        <div class="design_1"></div>
        <div class="design_2"></div>
    </div>

    <!-- <script src="script.js"></script> -->
</body>
</html>

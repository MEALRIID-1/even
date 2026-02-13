<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos - Gestion Événementielle</title>
    <link rel="stylesheet" href="css/propos.css?<?= filemtime('css/propos.css'); ?>">
    <link rel="stylesheet" href="css/style.css?<?= filemtime('css/style.css'); ?>">
    <link rel="stylesheet" href="css/style-evenement.css?<?= filemtime('css/style-evenement.css'); ?>">
    <link rel="stylesheet" href="css/modal.css?<?= filemtime('css/modal.css'); ?>">
    <script src="script/jquery-min.js"></script>
    <script src="script/script.js?<?= filemtime('script/script.js'); ?>"></script>
    <link rel="icon" href="logo/MEALRIID .png" type="image/png">
</head>
<body>
<?php include 'template/header.php'; ?>
    <header class="title_propos">
        <h1>À propos de nous</h1>
    </header>

    <main class="content_propos">
        <div class="section">
            <h2>Notre Histoire</h2>
            <p class="about-history">
                Depuis notre création , nous avons organisé des centaines d'événements inoubliables. Nous croyons que chaque événement a une histoire unique à raconter, et nous nous efforçons de rendre chaque moment spécial pour nos clients. 
                <br>Notre équipe passionnée est dédiée à créer des expériences exceptionnelles.
            </p>
        </div>

        <div class="section">
            <h2>Nos Valeurs</h2>
            <div class="values">
                <div class="value-item">
                    <h3>Créativité</h3>
                    <p>Nous croyons que l'innovation et la créativité sont les clés pour créer des événements mémorables.</p>
                </div>
                <div class="value-item">
                    <h3>Professionnalisme</h3>
                    <p>Nous mettons un point d'honneur à respecter les délais et les attentes de nos clients avec un service irréprochable.</p>
                </div>
                <div class="value-item">
                    <h3>Engagement</h3>
                    <p>Chaque événement est pour nous une occasion de dépasser les attentes et de faire vivre une expérience unique.</p>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>Notre Équipe</h2>
            <div class="team-container">
                <div class="team-member">
                    <img src="images/team1.jpg" alt="Membre 1">
                    <h3>ZENGUE Steve</h3>
                    <p>Directeur des opérations</p>
                </div>
                <div class="team-member">
                    <img src="images/team2.jpg" alt="Membre 2">
                    <h3>MESS Idriss</h3>
                    <p>Responsable marketing/organisateur</p>
                </div>
                
            </div>
        </div>
        
    </main>

    <main>
        <?php include 'template/footer.php'; ?>
    </main>

</body>
</html>

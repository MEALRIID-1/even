<?php
include_once dirname(__DIR__, 2).'/core/config.php'; // Inclure le fichier de configuration avec la connexion à la base de données
include_once dirname(__DIR__, 2).'/core/handler/program-event.php';
Evenement::setDatabase($bdd);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?<?= filemtime('css/style.css'); ?>">
    <link rel="stylesheet" href="css/style-evenement.css?<?= filemtime('css/style-evenement.css'); ?>">
    <link rel="stylesheet" href="css/modal.css?<?= filemtime('css/modal.css'); ?>">
    <link rel="stylesheet" href="css/modal_display_event.css?<?= filemtime('css/modal_display_event.css'); ?>">
    <link rel="stylesheet" href="css/modal_display_paiement.css?<?= filemtime('css/modal_display_paiement.css'); ?>">
    <script src="script/jquery-min.js"></script>
    <script src="script/script.js?<?= filemtime('script/script.js'); ?>"></script>
    <title>Evènements - EVENTDRISS</title>
</head>
<body>
    <?php include 'template/header.php'; ?>
    <main>
        <section class="baniere">
            <div class="text_baniere">
                <h1>Evènements</h1> <br>
                <p>Retrouvez ici tous les événements organisés par EVENTDRISS et nos partenaires. Consultez le calendrier et réservez votre place dès aujourd'hui</p>
                <input type="button" value="Créer un évènement" class="btn_event">
            </div>
            <div class="img_baniere">
                <ul id="itemList">
                    <li><img src="images/marketing-evenementiel.webp" alt=""></li>
                    <li><img src="images/dancing-at-a-funfair.webp" alt=""></li>
                    <li><img src="images/silhouettes-concert-crowd-event.webp" alt=""></li>
                    <li><img src="images/évent-de-bicheno-tasmanie.webp" alt=""></li>
                    <li><img src="images/business-people-communicating-at-convention-center.webp" alt=""></li>                    
                </ul>
            </div>
        </section>

        <section class="nav">
            <form action="core/handler/search.php" method="POST">
                <input type="submit" value="Rechercher" class="btn_search" name="valider"/>
                <input type="search" class="search" name="search" id="searchInput" placeholder="Rechercher un événement...">
            </form>

            <ul class="nav-links">
                <li><a href="?p=evenement&categorie=Tous">Tous</a></li>
                <li><a href="?p=evenement&categorie=En ligne">En ligne</a></li>
                <li><a href="?p=evenement&categorie=Aujourd'hui">Aujourd'hui</a></li>
                <li><a href="?p=evenement&categorie=Célébration">Célébration</a></li>
                <li><a href="?p=evenement&categorie=Concert">Concert</a></li>
                <li><a href="?p=evenement&categorie=Séminaire">Séminaire</a></li>
                <li><a href="?p=evenement&categorie=Compétition">Compétition</a></li>
                <li><a href="?p=evenement&categorie=Gratuite">Gratuite</a></li>
            </ul>
            <hr>
        </section>

        <?php
        // Vérifier si des résultats sont passés via l'URL
        if (isset($_GET['results']) && isset($_GET['search_query'])) {
            // Décoder les résultats de recherche
            $search_query = $_GET['search_query'];
            $evenements = json_decode($_GET['results'], true);

            echo "<section class='containt_event' id='searchResults'>";
            echo "<h3>Résultats de recherche pour '".htmlspecialchars($search_query)."'</h3>";
            echo "<section class='event'>";
            echo "<div class='grid-container'>";

            foreach ($evenements as $event) {
                echo '<div class="grid-item item" data-modal-id="modal-'.htmlspecialchars($event['id']).'">';
                echo "<div class='img_grid'>";
                echo "<img src='../../event/images/uploads/event/".htmlspecialchars($event['image_evenement'])."' alt='Image de l\'événement'>";
                echo "<div class='item_share_like'>";
                echo '<a href=""><img src="logo/like_2.png" name="like" alt="like"></a>';
                echo '<a href=""><img src="logo/share.png" name="share" alt="share"></a>';
                echo '</div>';
                echo '</div>';
                echo '<div class="overlay">';
                echo '<h2>'.htmlspecialchars($event['nom_evenement']).'</h2>';
                echo '<p>'.htmlspecialchars($event['description_evenement']).'</p>';
                echo '<p><strong>Date début:</strong> '.htmlspecialchars($event['date_debut']).'</p>';
                echo '<p><strong>Date fin:</strong> '.htmlspecialchars($event['date_fin']).'</p>';
                echo '</div>';
                echo '</div>';
            }

            echo '</div>'; // grid-container
            echo '</section>';
            echo '</section>';
        } else {
            // Si aucun paramètre de recherche, afficher tous les événements par défaut
            echo "<section class='containt_event' id='allEvents'>";
            Evenement::afficherEvenements();
            echo '</section>';
        }
        ?>
        <?php include 'template/footer.php'; ?>
    </main>
  


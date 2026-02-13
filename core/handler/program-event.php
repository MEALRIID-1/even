<?php

class Evenement
{
    private static $bdd;

    public static function setDatabase($bdd)
    {
        self::$bdd = $bdd;
    }

    public static function getEvenements($categorie = null, $isFree = false)
    {
        if (!self::$bdd) {
            throw new Exception('Erreur: Connexion à la base de données non définie.');
        }

        $query = 'SELECT * FROM evenements';
        $params = [];
        $conditions = [];

        if ($isFree) {
            $conditions[] = 'id IN (SELECT evenement_id FROM billetterie WHERE prix = 0)';
        }

        if ($categorie) {
            switch ($categorie) {
                case 'En ligne':
                    $conditions[] = "categorie_evenement IN ('conference', 'reunion','competition')";
                    break;
                case 'Aujourd\'hui':
                    $conditions[] = 'DATE(date_debut) = CURDATE()';
                    break;
                case 'Célébration':
                    $conditions[] = "categorie_evenement IN ('bapteme', 'anniversaire', 'festival')";
                    break;
                case 'Séminaire':
                    $conditions[] = "categorie_evenement IN ('conference', 'reunion')";
                    break;
                case 'Compétition':
                    $conditions[] = "categorie_evenement = 'competition'";
                    break;
                case 'Populaires':
                    $conditions[] = "categorie_evenement IN ('festival', 'competition')";
                    break;
                case 'Tous':
                    break;
                default:
                    $conditions[] = 'categorie_evenement = :categorie_evenement';
                    $params[':categorie_evenement'] = $categorie;
                    break;
            }
        }

        if ($conditions) {
            $query .= ' WHERE '.implode(' AND ', $conditions);
        }

        $stmt = self::$bdd->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function afficherEvenements()
    {
        // Définition des catégories à afficher
        $categories = [
            'En ligne' => 'En ligne',
            'Aujourd\'hui' => 'Aujourd\'hui',
            'Célébration' => 'Célébration',
            'Séminaire' => 'Séminaire',
            'Compétition' => 'Compétition',
            'Gratuite' => 'Gratuite',
        ];

        // Récupérer la catégorie sélectionnée dans l'URL
        $categorie = isset($_GET['categorie']) ? $_GET['categorie'] : 'Tous';
        // Gestion du cas "Tous" → Affichage des événements populaires + autres catégories
        if ($categorie === 'Tous') {
            // Afficher les événements populaires (festival + compétition)
            self::afficherCategorie('Populaires', self::getEvenements('Populaires'));

            // Ensuite, afficher les autres catégories
            foreach ($categories as $cat => $label) {
                self::afficherCategorie($cat, self::getEvenements($cat));
            }
        } else {
            // Affichage d'une seule catégorie
            $isFree = ($categorie === 'Gratuite');
            self::afficherCategorie($categorie, self::getEvenements($categorie, $isFree));
        }
    }

    private static function afficherCategorie($cat, $evenements)
    {
        if (!empty($evenements)) {
            echo "<section class='event event_".htmlspecialchars($cat)."'>";
            echo '<h3>Événements '.htmlspecialchars($cat).'</h3>';
            echo "<div class='grid-container'>";

            foreach ($evenements as $event) {
                echo '<div class="grid-item item"  onclick="openModal(\'modal-'.htmlspecialchars($event['id']).'\')">';
                echo "<div class='img_grid'>";

                if (!empty($event['image_evenement'])) {
                    echo "<img src='../../event/images/uploads/event/".htmlspecialchars($event['image_evenement'])."' alt='Image de l'événement'>";
                } else {
                    echo "<img src='../../event/images/default.png' alt='Image par défaut'>";
                }

                echo "<div class='item_share_like'>";
                echo '<a href="#"><img src="logo/like_2.png" name="like" alt="like"></a>';
                echo '<a href="#"><img src="logo/share.png" name="share" alt="share"></a>';
                echo '</div>';
                echo '</div>';

                echo '<div class="overlay">';
                echo '<h2>'.htmlspecialchars($event['nom_evenement']).'</h2>';
                echo '<p>'.htmlspecialchars($event['description_evenement']).'</p>';
                echo '<p><strong>Date début:</strong> '.htmlspecialchars($event['date_debut']).'</p>';
                echo '<p><strong>Date fin:</strong> '.htmlspecialchars($event['date_fin']).'</p>';
                echo '</div>';
                echo '</div>';
                echo '<div class="modal_display_event">';
                echo '<div id="modal-'.htmlspecialchars($event['id']).'" class="modal" style="display:none;">';
                echo '<div class="modal-content">';
                echo '<span class="close" onclick="closeModal(\'modal-'.htmlspecialchars($event['id']).'\')">&times;</span>';
                echo '<div class="content_display">';
                echo '<div class="content_display_img">';
                echo '<img src="../../event/images/uploads/event/'.htmlspecialchars($event['image_evenement']).'" alt="Image événement" />';
                echo '</div>';
                echo '<div class="content_display_txt">';
                echo '<h2>'.htmlspecialchars($event['nom_evenement']).'</h2>';
                echo '<hr>';
                echo '<p><strong>Description :</strong> '.htmlspecialchars($event['description_evenement']).'</p>';
                echo '<p><strong>Catégorie :</strong> '.htmlspecialchars($event['categorie_evenement']).'</p>';
                echo '<p><strong>Date de début :</strong> '.htmlspecialchars($event['date_debut']).' à '.htmlspecialchars($event['heure_debut']).'</p>';
                echo '<p><strong>Date de fin :</strong> '.htmlspecialchars($event['date_fin']).' à '.htmlspecialchars($event['heure_fin']).'</p>';
                echo '<p><strong>Lieu :</strong> '.htmlspecialchars($event['lieu_evenement']).'</p>';
                echo '<p><strong>Adresse :</strong> '.htmlspecialchars($event['adresse_evenement']).'</p>';
                echo '<p><strong>Ville :</strong> '.htmlspecialchars($event['ville_evenement']).'</p>';
                echo '<p><strong>Nombre de places :</strong> '.htmlspecialchars($event['nombre_places_max']).'</p>';
                echo '<p><strong>Prix :</strong> '.htmlspecialchars($event['prix_place']).' XAF</p>';
                echo '<p><strong>Organisateur :</strong> '.htmlspecialchars($event['organisateur_evenement']).'</p>';
                echo '<p><strong>Contact :</strong> '.htmlspecialchars($event['contact']).'</p>';
                echo '<p><strong>Site Web :</strong> <a href="'.htmlspecialchars($event['url_site_web']).'" target="_blank">'.htmlspecialchars($event['url_site_web']).'</a></p>';
                echo '</div>';
                echo '</div>';
                
                
                $id = (int) $event['id'];
                $nom = htmlspecialchars($event['nom_evenement'], ENT_QUOTES);
                echo '<div><button class="participate" onclick="window.location.href=\'../../../event/template/modal_display_paiement.php?do=' . $id . '\'">Participer à ' . $nom . '</button></div>';

                echo '</div>';
                echo '</div>';
                echo '</div>';
            }

            echo '</div>';
            echo '</section>';

            // Ajout du JavaScript directement
            echo "<script>
                function openModal(modalId) {
                    console.log('Ouverture du modal:', modalId);
                    let modal = document.getElementById(modalId);
                    if (modal) {
                        modal.style.display = 'flex';
                    } else {
                        console.error('Modal non trouvé:', modalId);
                    }
                }

                function closeModal(modalId) {
                    console.log('Fermeture du modal:', modalId);
                    let modal = document.getElementById(modalId);
                    if (modal) {
                        modal.style.display = 'none';
                    } else {
                        console.error('Modal non trouvé:', modalId);
                    }
                }

                // function participate(eventId) {
                //     alert('Vous avez choisi de participer à l\'événement ID : ' + eventId);
                //      openPaymentModal(eventId);
                    
                    
                // }
                 
                // Fermer le modal en cliquant en dehors
                window.onclick = function(event) {
                    let modals = document.querySelectorAll('.modal');
                    modals.forEach(modal => {
                        if (event.target === modal) {
                            modal.style.display = 'none';
                        }
                    });
                }
            </script>";
        }
    }

    public static function searchEvenements($search)
    {
        if (!self::$bdd) {
            throw new Exception('Erreur: Connexion à la base de données non définie.');
        }

        $query = 'SELECT * FROM evenements 
                WHERE nom_evenement LIKE :search 
                OR description_evenement LIKE :search
                OR categorie_evenement LIKE :search
                ORDER BY date_debut DESC';

        $stmt = self::$bdd->prepare($query);
        $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

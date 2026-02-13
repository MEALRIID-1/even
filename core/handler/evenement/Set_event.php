<?php

include '../../../core/config.php';
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (isset($_POST['modif'])) {
            $eventId = intval($_POST['modif']);

            // Préparer la requête SQL
            $stmt = $bdd->prepare('SELECT * FROM evenements WHERE id = ?');
            $stmt->execute([$eventId]);
            $event = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($event) {
                echo json_encode(['success' => true, 'message' => 'id trouvé.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Aucun événement trouvé.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'ID manquant.']);
        }
        $id = !empty($_POST['modif']) ? $_POST['modif'] : null;

        // Stocker les valeurs du formulaire dans un tableau sécurisé
        $data = [
            'nom_evenement' => $_POST['nom_evenement'],
            'description_evenement' => $_POST['description_evenement'],
            'categorie_evenement' => $_POST['categorie_evenement'],
            'date_debut' => !empty($_POST['date_debut']) ? $_POST['date_debut'] : null,
            'heure_debut' => $_POST['heure_debut'],
            'date_fin' => !empty($_POST['date_fin']) ? $_POST['date_fin'] : null,
            'heure_fin' => !empty($_POST['heure_fin']) ? $_POST['heure_fin'] : null,
            'lieu_evenement' => $_POST['lieu_evenement'],
            'adresse_evenement' => $_POST['adresse_evenement'],
            'ville_evenement' => $_POST['ville_evenement'],
            'nombre_places_max' => $_POST['nombre_places_max'],
            'prix_place' => $_POST['prix_place'],
            'organisateur_evenement' => $_POST['organisateur_evenement'],
            'contact' => $_POST['contact'],
            'url_site_web' => !empty($_POST['url_site_web']) ? $_POST['url_site_web'] : null,
            'visibilite' => $_POST['visibilite'],
            'statut_evenement' => $_POST['statut_evenement'],
            'date_creation' => date('Y-m-d H:i:s'),
            'image_evenement' => $event ? $event['image_evenement'] : '',
        ];

        // GESTION DE L'IMAGE
        $filex = '';
        if (!empty($_FILES['image_evenement']['name'])) {
            $file = $_FILES['image_evenement'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 1024 * 1024; // 1MB

            if ($file['size'] > $max_size) {
                echo json_encode(['success' => false, 'message' => 'Le fichier est trop volumineux.']);
                exit();
            } elseif (!in_array($file['type'], $allowed_types)) {
                echo json_encode(['success' => false, 'message' => 'Type de fichier non autorisé.']);
                exit();
            } else {
                $upload_dir = '../../../images/uploads/event/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $file_name = date('YmdHis').'.'.pathinfo($file['name'], PATHINFO_EXTENSION);
                $file_path = $upload_dir.$file_name;

                if (move_uploaded_file($file['tmp_name'], $file_path)) {
                    // Supprimer l'ancienne image si elle existe et qu'on la remplace
                    if ($event && !empty($event['image_evenement'])) {
                        $old_image = $upload_dir.$event['image_evenement'];
                        if (file_exists($old_image)) {
                            unlink($old_image);
                        }
                    }
                    $data['image_evenement'] = $file_name;
                    $filex = $file_name;
                } else {
                    echo json_encode(['success' => false, 'message' => 'Échec du téléchargement de l\'image.']);
                    exit();
                }
            }
        }
        $data['image_evenement'] = $filex;

        if ($event) {
            // Mise à jour de l'événement existant
            $sql = 'UPDATE evenements SET 
                nom_evenement = :nom_evenement,
                description_evenement = :description_evenement, 
                categorie_evenement = :categorie_evenement, 
                date_debut = :date_debut, 
                heure_debut = :heure_debut, 
                date_fin = :date_fin, 
                heure_fin = :heure_fin, 
                lieu_evenement = :lieu_evenement, 
                adresse_evenement = :adresse_evenement, 
                ville_evenement = :ville_evenement, 
                image_evenement = :image_evenement, 
                nombre_places_max = :nombre_places_max, 
                prix_place = :prix_place, 
                organisateur_evenement = :organisateur_evenement, 
                contact = :contact, 
                url_site_web = :url_site_web, 
                visibilite = :visibilite, 
                statut_evenement = :statut_evenement, 
                date_creation = :date_creation
                WHERE id = :id';

            $data['id'] = $id;
        } else {
            // Insertion d'un nouvel événement
            $sql = 'INSERT INTO evenements (
                nom_evenement, description_evenement, categorie_evenement, date_debut, heure_debut, date_fin, heure_fin, 
                lieu_evenement, adresse_evenement, ville_evenement, image_evenement, nombre_places_max, prix_place, 
                organisateur_evenement, contact, url_site_web, visibilite, statut_evenement, date_creation
            ) VALUES (
                :nom_evenement, :description_evenement, :categorie_evenement, :date_debut, :heure_debut, :date_fin, :heure_fin,
                :lieu_evenement, :adresse_evenement, :ville_evenement, :image_evenement, :nombre_places_max, :prix_place,
                :organisateur_evenement, :contact, :url_site_web, :visibilite, :statut_evenement, :date_creation
            )';
        }

        // Exécution de la requête
        $requete = $bdd->prepare($sql);
        if ($requete->execute($data)) {
            echo json_encode(['success' => true, 'message' => 'Événement enregistré avec succès !']);
            header('Location: ../../../pages/admin/management.php?p=event');
            $message = 'Événement enregistré avec succès !';
            echo "<script type='text/javascript'>alert('$message');</script>";
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement.']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur serveur : '.$e->getMessage()]);
    }
}

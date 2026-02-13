<?php

include_once '../config.php'; // Inclure le fichier de configuration avec la connexion à la base de données

if (isset($_POST['search']) && !empty($_POST['search'])) {
    $search = $_POST['search'];

    // Préparer la requête pour récupérer les événements correspondant à la recherche
    $stmt = $bdd->prepare('SELECT * FROM evenements 
                           WHERE nom_evenement LIKE :search 
                           OR description_evenement LIKE :search
                           OR categorie_evenement LIKE :search
                           ORDER BY date_debut DESC');
    $stmt->bindValue(':search', '%'.$search.'%', PDO::PARAM_STR);
    $stmt->execute();
    $evenements = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Rediriger vers evenement.php avec la recherche et les résultats
    header('Location: ../../index.php?p=evenement&search_query='.urlencode($search).'&results='.urlencode(json_encode($evenements)));
    exit();
} else {
    // Si aucun terme de recherche, rediriger vers evenement.php sans recherche
    header('Location: ../../index.php?p=evenement&categorie=Tous');
    exit();
}

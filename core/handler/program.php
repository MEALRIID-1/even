<?php

class program
{
    public static function tHead($colonnes = [])
    {
        $out = '';
        if (!empty($colonnes)) {
            foreach ($colonnes as $colonne) {
                $out .= "<th class='' title=''style='background:linear-gradient(3deg, rgb(9, 2, 150) 0%, rgb(29, 3, 161) 0%, rgb(68, 137, 177) 100%); border-left:1px solid #AFF;color: white;'>".$colonne.'</th>';
            }
        }

        return $out;
    }

    public function getEvent()
    {
        global $bdd;
        $requete = $bdd->query('SELECT * FROM evenements ');

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTicketOffice()
    {
        global $bdd;
        $requete = $bdd->query('SELECT * FROM billetterie ');

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrganizer()
    {
        global $bdd;
        $requete = $bdd->query('SELECT * FROM organisateurs ');

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getParticipant()
    {
        global $bdd;
        $requete = $bdd->query('SELECT * FROM login ');

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function tBody($donnees, $colonnes = [])
    {
        $out = '';
        global $bdd;
        if (!empty($donnees)) {
            foreach ($donnees as $ligne) {
                if (!empty($colonnes)) {
                    foreach ($colonnes as $colonne) {
                        $out .= '<td>';

                        // Gestion des affichages spéciaux
                        if ($colonne == 'image_evenement') {
                            $allowed_pages = ['event', 'billeterie', 'organisateur', 'participant', 'finance', 'complement', 'communication', 'dashboard'];
                            if (isset($_GET['p']) && in_array($_GET['p'], $allowed_pages)) {
                                $page = $_GET['p'];

                                $out .= "<img src='../../images/uploads/$page/".htmlspecialchars($ligne[$colonne])."' alt='Image' style='height:35px; width:35px;'>";
                            }
                        } elseif ($colonne == 'contact' or $colonne == 'telephone' or $colonne == 'phone') {
                            $out .= "<a href='tel:".htmlspecialchars($ligne[$colonne])."' style='text-decoration:none;'>".htmlspecialchars($ligne[$colonne]).'</a>';
                        } elseif ($colonne == 'url_site_web' or $colonne == 'email') {
                            $out .= "<a href='".htmlspecialchars($ligne[$colonne])."' target='_blank' style='text-decoration:none;'>".htmlspecialchars($ligne[$colonne]).'</a>';
                        } else {
                            $out .= isset($ligne[$colonne]) ? htmlspecialchars($ligne[$colonne]) : 'N/A';
                        }

                        $out .= '</td>';
                    }
                }
            }
        } else {
            $out .= 'Aucune donnée trouvée.';
        }

        return $out;
    }

    public static function getEvenementsOptions()
    {
        global $bdd;

        try {
            // Exécuter la requête avec tri par ordre alphabétique
            $stmt = $bdd->query('SELECT id, nom_evenement FROM evenements ORDER BY nom_evenement ASC');

            // Vérifier si la requête a réussi
            if (!$stmt) {
                throw new Exception('Erreur lors de la récupération des événements : '.implode(' ', $bdd->errorInfo()));
            }

            // Récupérer les résultats
            $evenements = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Construire les options HTML
            $options = '';
            if (!empty($evenements)) {
                foreach ($evenements as $evenement) {
                    $options .= '<option value="'.htmlspecialchars($evenement['id']).'">'.htmlspecialchars($evenement['nom_evenement']).'</option>';
                }
            } else {
                $options = '<option value="">Aucun événement disponible</option>';
            }

            return $options;
        } catch (Exception $e) {
            return '<option value="">Erreur de chargement : '.htmlspecialchars($e->getMessage()).'</option>';
        }
    }

    public static function getPaticipantOptions()
    {
        global $bdd;

        try {
            $stmt = $bdd->query('SELECT id, lastname, email FROM login');
            $options = '';

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $options .= "<option value='".htmlspecialchars($row['email'])."'>".htmlspecialchars($row['lastname']).' ('.htmlspecialchars($row['email']).')</option>';
            }

            return $options;
        } catch (PDOException $e) {
            return "<option value=''>Erreur de connexion à la base de données</option>";
        }
    }
}

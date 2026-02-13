<?php
// Déterminer dynamiquement le bon fichier config.php
    if (file_exists(dirname(__DIR__, 1).'/core/config.php')) {
        include_once dirname(__DIR__, 1).'/core/config.php';
    } elseif (file_exists('core/config.php')) {
        include_once 'core/config.php';
    } else {
        die('Erreur : Impossible de trouver le fichier de configuration.');
    }
   include_once dirname(__DIR__, 1).'/core/handler/program.php';

   $do = new program();

    try {
        // Vérifier si la connexion à la base de données existe
        if (!isset($bdd)) {
            throw new Exception('Erreur de connexion: variable $bdd non définie.');
        }

        $userId = 1; // ID utilisateur par défaut, à adapter si nécessaire

        // Préparer la requête pour récupérer l'utilisateur
        $query = 'SELECT * FROM user WHERE id = :id';
        $stmt = $bdd->prepare($query);

        if ($stmt) {
            $stmt->execute([':id' => $userId]);
            $userData = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            throw new Exception('Erreur de préparation de la requête: '.$bdd->errorInfo()[2]);
        }
    } catch (Exception $e) {
        die($e->getMessage());
    }

?>


<div class="modal">
      <!-- -------------------------------------------------------------------start modal account setting-------------------------------------------------------- -->
    <section class="setting" id="setting">
        <div class="aside_setting">
            <aside>
                <ul class="aside_setting">
                    <li class="contact_link">Contact info</li>
                    <li class="email_link">Changer l'email</li>
                    <li class="pwd_link">Mot de passe</li>
                </ul>

            </aside>
        </div>
        <!-- -------------------------------------------- --//-- contact ------------------------------- -->
        <div class="contain_setting contact">
            <div class="contain_setting_title">
                <h3>Info du compte</h3>
                <img src="logo/cancel.png" alt="cancel" id="btn_cancel" style="width:5%; height:auto;">
            </div>
            <hr>
            <div class="contain_form">
                    <form action="core/handler/user/Set_user.php" method="POST" enctype="multipart/form-data">
                        <div class="profil_form">
                            <h3>Profile</h3>
                            <div class="form-group"> 
                                <label for="photo">Profile</label>   
                                <div class="photo-frame">  
                                    <label for="photo">
                                        <img id="photoPreview" name="photoPreview" src="images/uploads/user/<?= $userData['photo'] ?? 'default.png'; ?>" alt="photo 4x4">
                                    </label>
                                    <input type="file" id="photo" name="photo" style="display: none;" accept="image/*">
                                </div> 
                            </div> 
                        </div>

                        <div class="contact_form">
                            <h3>Contact</h3>
                            <div class="contain_name contain">
                                <div class="form-group"> 
                                    <label for="lastName">Nom</label> 
                                    <input type="text" id="lastName" name="lastName" value="<?= $userData['lastName'] ?? ''; ?>" required>
                                </div>
                                <div class="form-group"> 
                                    <label for="firstName">Prénom</label> 
                                    <input type="text" id="firstName" name="firstName" value="<?= $userData['firstName'] ?? ''; ?>" required>
                                </div>  
                            </div>
                            <div class="contain_tel contain">
                                <div class="form-group"> 
                                    <label for="phone1">Tel 1</label> 
                                    <input type="tel" id="phone1" name="phone1" value="<?= $userData['phone1'] ?? ''; ?>" required>
                                </div> 
                                <div class="form-group"> 
                                    <label for="phone2">Tel 2</label> 
                                    <input type="tel" id="phone2" name="phone2" value="<?= $userData['phone2'] ?? ''; ?>">
                                </div> 
                            </div>
                            <div class="contain_work contain">
                                <div class="form-group"> 
                                    <label for="job">Emploi</label> 
                                    <input type="text" id="job" name="job" value="<?= $userData['job'] ?? ''; ?>" required>
                                </div> 
                                <div class="form-group"> 
                                    <label for="company">Compagnie</label> 
                                    <input type="text" id="company" name="company" value="<?= $userData['company'] ?? ''; ?>" required>
                                </div> 
                            </div>
                            <div class="contain_web contain">
                                <div class="form-group"> 
                                    <label for="web">Site web</label> 
                                    <input type="text" id="web" name="webSite" value="<?= $userData['webSite'] ?? ''; ?>">
                                </div> 
                            </div>
                        </div>

                        <div class="adresse_form">
                            <h3>Adresse</h3>
                            <div class="contain_adress contain">
                                <div class="form-group"> 
                                    <label for="adress1">Adresse 1</label> 
                                    <input type="text" id="adress1" name="adress1" value="<?= $userData['adress1'] ?? ''; ?>" required>
                                </div> 
                                <div class="form-group"> 
                                    <label for="adress2">Adresse 2</label> 
                                    <input type="text" id="adress2" name="adress2" value="<?= $userData['adress2'] ?? ''; ?>">
                                </div> 
                            </div>
                            <div class="contain_place contain">
                                <div class="form-group"> 
                                    <label for="city">Ville</label> 
                                    <input type="text" id="city" name="city" value="<?= $userData['city'] ?? ''; ?>" required>
                                </div> 
                                <div class="form-group"> 
                                    <label for="country">Pays</label> 
                                    <input type="text" id="country" name="country" value="<?= $userData['country'] ?? ''; ?>" required>
                                </div> 
                            </div>
                            <div class="contain_postal contain">
                                <div class="form-group"> 
                                    <label for="postal_code">Code postal</label> 
                                    <input type="text" id="postal_code" name="CodePostal" value="<?= $userData['CodePostal'] ?? ''; ?>" required>
                                </div> 
                            </div>
                        </div>

                        <input type="submit" value="Enregistrer" class="btn_save">
                    </form>

                </div>    
            </div>
            <!-- -------------------------------------------- --//-- email ------------------------------- -->
            <div class="contain_setting email">
                <div class="contain_setting_title">
                    <h3>Changer l'email</h3>
                    <img src="logo/cancel.png" alt="cancel" id="btn_cancel" style="width:5%; height:auto;">
                </div>
                <hr>
                <section>
                    <h2>Change Email</h2>
                    <p class="sub-title">Account Email Address</p>
                    <p>hackpseudo84@gmail.com</p>
                    <button>Change</button>
                </section>
            </div>
            <!-- -------------------------------------------- --//-- password ------------------------------- -->
            <div class="contain_setting pwd">
                <div class="contain_setting_title">
                    <h3>Mot de passe</h3>
                    <img src="logo/cancel.png" alt="cancel" id="btn_cancel" style="width:5%; height:auto;">
                </div>
                <hr>
                <div class="container">
                    <h1>Votre mot de passe</h1>
                    <p>Définissez un nouveau mot de passe.</p>
                    <label for="currentPassword">Mot de passe actuel<span class="asterisk">*</span></label>
                    <input type="password" id="currentPassword" name="currentPassword" required>

                    <label for="newPassword">Nouveau mot de passe<span class="asterisk">*</span></label>
                    <input type="password" id="newPassword" name="newPassword" required>

                    <label for="repeatPassword">Confirmer le mot de passe<span class="asterisk">*</span></label>
                    <input type="password" id="repeatPassword" name="repeatPassword" required>

                    <p>Votre mot de passe doit comporter au moins 8 caractères</p>

                    <button>Save</button>
                </div>
            </div>
    
        </section>
        <!-- -------------------------------------------------------------------end modal account setting-------------------------------------------------------- -->
        <!-- -------------------------------------------------------------------start modal management-------------------------------------------------------- -->
        <section class="modal_manage">
                                            <!-- ---------------------------------create event---------------------------------- -->
            <div class="content_modal event">
                <div class="contain_modal_title">
                    <h3></h3>
                    <img src="../../logo/cancel.png" alt="cancel" id="btn_cancel" style="width:2%; height:auto;">
                </div>

                <form action="../../core/handler/evenement/Set_event.php" method="post" enctype="multipart/form-data" class="form_event">

                    <div>
                        <label for="nom_evenement">1. Nom de l'événement :</label>
                        <input type="text" id="nom_evenement" name="nom_evenement" required>
                        <input type="hidden" name="page" value="<?= $_GET['p']; ?>">
                    </div>

                    <div>
                        <label for="description_evenement">2. Description de l'événement :</label>
                        <textarea id="description_evenement" name="description_evenement" rows="4" required></textarea>
                    </div>

                    <div>
                        <label for="categorie_evenement">3. Catégorie de l'événement :</label>
                        <select id="categorie_evenement" name="categorie_evenement" required>
                            <option value="">Sélectionner une catégorie</option>
                            <option value="mariage">mariage</option>
                            <option value="bapteme">Bapteme</option>
                            <option value="anniversaire">Anniverssaire</option>
                            <option value="festival">Festival</option>
                            <option value="conference">Conférence</option>
                            <option value="concert">Concert</option>
                            <option value="reunion">Reunion</option>
                            <option value="competition">Compétition</option>
                        </select>
                    </div>

                    <div>
                        <label for="date_debut">4. Date de début :</label>
                        <input type="date" id="date_debut" name="date_debut" required>
                    </div>

                    <div>
                    <label for="heure_debut">5. Heure de début :</label>
                    <input type="time" id="heure_debut" name="heure_debut" required>
                    </div>

                    <div>
                        <label for="date_fin">6. Date de fin (si différent) :</label>
                        <input type="date" id="date_fin" name="date_fin">
                    </div>

                    <div>
                        <label for="heure_fin">7. Heure de fin :</label>
                        <input type="time" id="heure_fin" name="heure_fin">
                    </div>

                    <div>
                        <label for="lieu_evenement">8. Lieu de l'événement :</label>
                        <input type="text" id="lieu_evenement" name="lieu_evenement" required>
                    </div>

                    <div>
                        <label for="adresse_evenement">9. Adresse (précise) :</label>
                        <input type="text" id="adresse_evenement" name="adresse_evenement" required>
                    </div>

                    <div>
                        <label for="ville_evenement">10. Ville :</label>
                        <input type="text" id="ville_evenement" name="ville_evenement" required>
                    </div>

                    <div>
                        <label for="image_evenement">11. Image de l'événement (affiche) :</label>
                        <input type="file" id="image_evenement" name="image_evenement" accept="image/*">
                        <small>Formats acceptés : JPG, PNG, GIF.</small>
                    </div>

                    <div>
                        <label for="nombre_places_max">12. Nombre de places maximum :</label>
                        <input type="number" id="nombre_places_max" name="nombre_places_max" min="0">
                    </div>

                    <div>
                        <label for="prix_place">13. Prix par place :</label>
                        <input type="number" id="prix_place" name="prix_place" step="0.01" min="0">
                    </div>

                    <div>
                        <label for="organisateur_evenement">14. Nom de l'organisateur :</label>
                        <input type="text" id="organisateur_evenement" name="organisateur_evenement" required>
                    </div>

                    <div>
                        <label for="contact_organisateur">15. Contact de l'organisateur (email ou téléphone) :</label>
                        <input type="text" id="contact_organisateur" name="contact" required>
                    </div>

                    <div>
                        <label for="url_site_web">16. URL du site web (si applicable) :</label>
                        <input type="text" id="url_site_web" name="url_site_web">
                    </div>

                    <div>
                        <label for="visibilite">17. Visibilité de l'événement :</label>
                        <select id="visibilite" name="visibilite" required>
                            <option value="public">Public (visible par tous)</option>
                            <option value="prive">Privé (uniquement sur invitation)</option>
                        </select>
                    </div>

                    <div>
                        <label for="statut_evenement">18. Statut de l'événement :</label>
                        <select id="statut_evenement" name="statut_evenement" required>
                            <option value="planifie">Planifié</option>
                            <option value="confirme">Confirmé</option>
                            <option value="annule">Annulé</option>
                            <option value="termine">Terminé</option>
                        </select>
                    </div>

                    <div>
                        <input type="hidden" name="modif" class="modif" value="">
                    </div>

                    <div>
                        <button type="submit"  class="btn_add_edit_event"></button>
                    </div>

            </form>
        </div>
                                                <!-- ---------------------------------create ticket office---------------------------------- -->
        <div class="content_modal ticket_office">
            <div class="contain_modal_title">
                <h3></h3>
                <img src="../../logo/cancel.png" alt="cancel" id="btn_cancel" style="width:2%; height:auto;">
            </div>
            <form action="../../core/handler/billeterie/Set_ticket_office.php" method="post">

                <div>
                    <label for="evenement_id">1. Événement concerné :</label>
                    <select id="evenement_id" name="evenement_id" required>
                        <option value="">Sélectionner un événement</option>
                        <?= $do::getEvenementsOptions(); ?>
                    </select>
                    <small>Sélectionnez l'événement pour lequel vous créez cette billetterie.</small>
                </div>


                <div>
                    <label for="nom_billetterie">2. Nom de la billetterie :</label>
                    <input type="text" id="nom_billetterie" name="nom_billetterie" required>
                    <small>Exemple: "Billets Standard", "Pass VIP", "Early Bird"</small>
                </div>

                <div>
                    <label for="description_billetterie">3. Description de la billetterie :</label>
                    <textarea id="description_billetterie" name="description_billetterie" rows="3"></textarea>
                        <small>Décrivez les avantages de ce type de billet.</small>
                </div>

                <div>
                    <label for="type_billet">4. Type de billet :</label>
                    <select id="type_billet" name="type_billet" required>
                        <option value="">Sélectionner un type</option>
                        <option value="standard">Standard</option>
                        <option value="vip">VIP</option>
                        <option value="premium">Premium</option>
                        <option value="gratuit">Gratuit</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>

                <div>
                    <label for="prix_billet">5. Prix par billet :</label>
                    <input type="number" id="prix_billet" name="prix_billet" step="0.01" min="0" required>
                </div>

                <div>
                    <label for="nombre_billets_disponibles">6. Nombre de billets disponibles :</label>
                    <input type="number" id="nombre_billets_disponibles" name="nombre_billets_disponibles" min="0" required>
                    <small>Nombre total de billets de ce type mis en vente.</small>
                </div>

                <div>
                    <label for="date_debut_vente">7. Date de début de la vente :</label>
                    <input type="date" id="date_debut_vente" name="date_debut_vente" required>
                </div>

                <div>
                    <label for="heure_debut_vente">8. Heure de début de la vente :</label>
                    <input type="time" id="heure_debut_vente" name="heure_debut_vente" required>
                </div>

                <div>
                    <label for="date_fin_vente">9. Date de fin de la vente :</label>
                    <input type="date" id="date_fin_vente" name="date_fin_vente">
                    <small>Laissez vide si la vente se termine lorsque tous les billets sont vendus.</small>
                </div>

                <div>
                    <label for="heure_fin_vente">10. Heure de fin de la vente :</label>
                    <input type="time" id="heure_fin_vente" name="heure_fin_vente">
                </div>

                <div>
                    <label for="limite_billets_par_personne">11. Limite de billets par personne :</label>
                    <input type="number" id="limite_billets_par_personne" name="limite_billets_par_personne" min="0" value="0">
                    <small>0 = pas de limite.</small>
                </div>

                <div>
                    <label for="conditions_particulieres">12. Conditions particulières :</label>
                    <textarea id="conditions_particulieres" name="conditions_particulieres" rows="3"></textarea>
                    <small>Ex: accès prioritaire, code vestimentaire, etc.</small>
                </div>

                <div>
                    <label for="statut_billetterie">13. Statut de la billetterie :</label>
                    <select id="statut_billetterie" name="statut_billetterie" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="terminee">Terminée</option>
                    </select>
                </div>

                <div>
                    <input type="hidden" name="modif" class="modif" value="">
                </div>

                <div>
                    <button type="submit"></button>
                </div>

            </form>
        </div>
                                            <!-- ---------------------------------create organizer---------------------------------- -->
        <div class="content_modal organizer">
            <div class="contain_modal_title">
                <h3></h3>
                <img src="../../logo/cancel.png" alt="cancel" id="btn_cancel" style="width:2%; height:auto;">
            </div>
            <form action="../../core/handler/organisateur/Set_organizer.php" method="POST">
                <!-- Informations Personnelles -->
                <fieldset>
                    <legend>Informations Personnelles</legend>
                    <div>
                        <label for="nom">Nom :</label>
                        <input type="text" id="nom" name="nom" required><br>
                    </div>
                    <div>
                        <label for="prenom">Prénom :</label>
                        <input type="text" id="prenom" name="prenom" required><br>
                    </div>
                    <div>
                        <label for="email">Adresse e-mail :</label>
                        <input type="email" id="email" name="email" required><br>
                    </div>
                    <div>
                        <label for="telephone">Numéro de téléphone :</label>
                        <input type="tel" id="telephone" name="telephone"><br>
                    </div>
                    <div>
                        <label for="date_naissance">Date de naissance :</label>
                        <input type="date" id="date_naissance" name="date_naissance"><br>
                    </div>
                </fieldset>
                <!-- Détails d'Accès -->
                <fieldset>
                    <legend>Détails de l'Accès à la Plateforme</legend>
                    <div>
                        <label for="username">Nom d'utilisateur :</label>
                        <input type="text" id="username" name="username" required><br>
                    </div>
                    <div>
                        <label for="statut_billetterie">Statut :</label>
                        <select id="statut_organizer" name="statut_organizer" required>
                            <option value="">Selectionner votre statut </option>
                            <option value="admin">Admin</option>
                            <option value="create event">création d'évènement</option>
                            <option value="manage event">gestion d'évènement</option>
                        </select>
                    </div>
                    <div>
                        <label for="password">Mot de passe :</label>
                        <input type="password" id="password" name="password" required><br>
                    </div>
                    <div>
                        <label for="confirm_password">Confirmation du mot de passe :</label>
                        <input type="password" id="confirm_password" name="confirm_password" required><br>
                    </div>
                </fieldset>

                <div>
                    <input type="hidden" name="modif" class="modif" value="">
                </div>

                <button type="submit"></button>
            </form>
        </div>
                                                <!-- ---------------------------------create participant---------------------------------- -->
        <div class="content_modal participant">
            <div class="contain_modal_title">
                <h3>AJOUTER UN PARTICIPANT</h3>
                <img src="../../logo/cancel.png" alt="cancel" id="btn_cancel" style="width:2%; height:auto;">
            </div>
        </div>
    </section>
</div>

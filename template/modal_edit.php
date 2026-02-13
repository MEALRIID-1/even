 <!-- -------------------------------------------------------------------start modal management-------------------------------------------------------- -->
 <div class="modal">
    <section class="modal_manage">
                                        <!-- ---------------------------------create event---------------------------------- -->
        <div class="content_modal event_edit">
            <div class="contain_modal_title">
                <h3>MODIFIER UN EVENEMENT</h3>
                <img src="../../logo/cancel.png" alt="cancel" id="btn_cancel" style="width:2%; height:auto;">
            </div>

            <form action="../../core/handler/evenement/Set_event.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_evenement" value="">

                <div>
                    <label for="nom_evenement">1. Nom de l'événement :</label>
                    <input type="text" id="nom_evenement" name="nom_evenement" value="" required>
                </div>

                <div>
                    <label for="description_evenement">2. Description de l'événement :</label>
                    <textarea id="description_evenement" name="description_evenement" rows="4" required></textarea>
                </div>

                <div>
                    <label for="categorie_evenement">3. Catégorie de l'événement :</label>
                    <select id="categorie_evenement" name="categorie_evenement" required>
                        <option value="">Sélectionner une catégorie</option>
                        <option value="concert" >Concert</option>
                        <option value="conference" >Conférence</option>
                        <option value="sport" <?= $event['categorie_evenement'] == 'sport' ? 'selected' : '' ?>>Événement Sportif</option>
                        <option value="festival" <?= $event['categorie_evenement'] == 'festival' ? 'selected' : '' ?>>Festival</option>
                        <option value="autre" <?= $event['categorie_evenement'] == 'autre' ? 'selected' : '' ?>>Autre</option>
                    </select>
                </div>

                <div>
                    <label for="date_debut">4. Date de début :</label>
                    <input type="date" id="date_debut" name="date_debut" value="<?= $event['date_debut'] ?>" required>
                </div>

                <div>
                    <label for="heure_debut">5. Heure de début :</label>
                    <input type="time" id="heure_debut" name="heure_debut" value="<?= $event['heure_debut'] ?>" required>
                </div>

                <div>
                    <label for="date_fin">6. Date de fin :</label>
                    <input type="date" id="date_fin" name="date_fin" value="<?= $event['date_fin'] ?>">
                </div>

                <div>
                    <label for="heure_fin">7. Heure de fin :</label>
                    <input type="time" id="heure_fin" name="heure_fin" value="<?= $event['heure_fin'] ?>">
                </div>

                <div>
                    <label for="lieu_evenement">8. Lieu de l'événement :</label>
                    <input type="text" id="lieu_evenement" name="lieu_evenement" value="<?= htmlspecialchars($event['lieu_evenement']) ?>" required>
                </div>

                <div>
                    <label for="image_evenement">11. Image de l'événement :</label>
                    <input type="file" id="image_evenement" name="image_evenement" accept="image/*">
                    <?php if ($event['image_evenement']): ?>
                        <p>Image actuelle : <img src="<?= htmlspecialchars($event['image_evenement']) ?>" width="100"></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="nombre_places_max">12. Nombre de places maximum :</label>
                    <input type="number" id="nombre_places_max" name="nombre_places_max" min="0" value="<?= $event['nombre_places_max'] ?>">
                </div>

                <div>
                    <label for="prix_place">13. Prix par place :</label>
                    <input type="number" id="prix_place" name="prix_place" step="0.01" min="0" value="<?= $event['prix_place'] ?>">
                </div>

                <div>
                    <label for="visibilite">17. Visibilité de l'événement :</label>
                    <select id="visibilite" name="visibilite" required>
                        <option value="public" <?= $event['visibilite'] == 'public' ? 'selected' : '' ?>>Public</option>
                        <option value="prive" <?= $event['visibilite'] == 'prive' ? 'selected' : '' ?>>Privé</option>
                    </select>
                </div>

                <div>
                    <label for="statut_evenement">18. Statut de l'événement :</label>
                    <select id="statut_evenement" name="statut_evenement" required>
                        <option value="planifie" <?= $event['statut_evenement'] == 'planifie' ? 'selected' : '' ?>>Planifié</option>
                        <option value="confirme" <?= $event['statut_evenement'] == 'confirme' ? 'selected' : '' ?>>Confirmé</option>
                        <option value="annule" <?= $event['statut_evenement'] == 'annule' ? 'selected' : '' ?>>Annulé</option>
                        <option value="termine" <?= $event['statut_evenement'] == 'termine' ? 'selected' : '' ?>>Terminé</option>
                    </select>
                </div>

                <div>
                    <button type="submit">Modifier l'événement</button>
                </div>
            </form>
        </div>

                                                <!-- ---------------------------------create ticket office---------------------------------- -->
        <div class="content_modal ticket_office_edit">
            <div class="contain_modal_title">
                <h3>CREER UNE BILLETERIE</h3>
                <img src="../../logo/cancel.png" alt="cancel" id="btn_cancel" style="width:2%; height:auto;">
            </div>
            <form action="traitement_creation_billetterie.php" method="post">

                <div>
                    <label for="evenement_id">1. Événement concerné :</label>
                    <select id="evenement_id" name="evenement_id" required>
                        <option value="">Sélectionner un événement</option>
                        <?php
                            // (Exemple : requête pour récupérer les événements depuis la base de données)
                            // $evenements = $conn->query("SELECT id, nom FROM evenements")->fetchAll(PDO::FETCH_ASSOC);
                            // foreach ($evenements as $evenement) {
                            //     echo '<option value="' . $evenement['id'] . '">' . htmlspecialchars($evenement['nom']) . '</option>';
                            // }
                        ?>
                        <!-- Les options seront générées dynamiquement depuis la base de données -->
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
                    <button type="submit">Créer la billetterie</button>
                </div>

            </form>
        </div>
                                            <!-- ---------------------------------create organizer---------------------------------- -->
        <div class="content_modal organizer_edit">
            <div class="contain_modal_title">
                <h3>AJOUTER UN ORGANISATEUR</h3>
                <img src="../../logo/cancel.png" alt="cancel" id="btn_cancel" style="width:2%; height:auto;">
            </div>
            <form action="/ajouter-organisateur" method="POST">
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
                            <option value="création d'évènement">création d'évènement</option>
                            <option value="gestion d'évènement">gestion d'évènement</option>
                            <option value="...">...</option>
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
                <button type="submit">Ajouter l'organisateur</button>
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

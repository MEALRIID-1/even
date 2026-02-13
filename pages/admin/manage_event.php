<section class="manage manage_event">
    <hr>
    <div class="content_1">
        <a href=""><img src="../../logo/istockphoto-1253222983-170x170.jpg" alt="event" style="width:11vh; height:auto;"></a>
    </div>
    <hr>
    <div class="nav">
        <form action="" method="POST" class="form_search">
            <input type="search" mane="search" class="search_event" placeholder="Rechercher">
        </form>
        <div class="add">
            <img src="../../logo/add.png" alt="add_event" style="width:4vh; height:auto;">
            <span class="create_event">Créer un évènement</span>
        </div>
        <div class="btn_list">
            <p>Liste des évènements</p>
        </div>
    </div>
    <div class="title_list">
        <p>LISTE DES EVENEMENTS</p>
    </div>
    <div class="table_event">
        <form action="" method="post">
            <table>
                <?php 
                if(!empty($donnees)){
                ?>
                    <thead>
                        <tr >
                            <?= $do::tHead(['Option','Image','Evènement','Description','Categorie','D. debut','H. debut','Date fin','Heure fin','Lieu','Adresse','Ville','Nbr Place','Prix','Organisateur','Contact','Site','Visibilité','Statut','D. création']);  ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $color = true;
                            foreach ($donnees as $ligne){ 
                        ?>
                                <tr data-id="<?= $ligne['id']; ?>">
                                    <input type="hidden" name="hiddenTr" class="hiddenTr">
                                    <td>
                                    <div class="list_setting">
                                        <img src="../../logo/setting.ico" alt="setting" class="settings" style="height: 18px; width: 18px;">
                                        <dl class="menu">
                                            <div class="content_list_setting ">
                                                <input type="hidden" name="edit" id="edit" class="hiddenEventId" value="<?= $ligne['id']; ?>">
                                                <img src="../../logo/edit.png" alt="edit" class="edit" style="height: 18px; width: 18px;">
                                                <dt class="content_list_setting_event">Modifier</dt>
                                            </div>
                                            <div class="content_list_setting">
                                                <img src="../../logo/del.ico" alt="delete" class="delete" style="height: 18px; width: 18px;">
                                                <dt class="delete_in_setting" name="delete_in_setteing">Supprimer</dt>
                                            </div>
                                        </dl>
                                    </div>
                                        <input type="checkbox" name="checkbox[]" value="<?php echo $ligne['id']; ?>" >
                                    </td>
                                    <?= $do::tBody([$ligne],['image_evenement','nom_evenement','description_evenement', 'categorie_evenement','date_debut','heure_debut','date_fin','heure_fin','lieu_evenement','adresse_evenement','ville_evenement','nombre_places_max','prix_place','organisateur_evenement','contact','url_site_web','visibilite','statut_evenement','date_creation']); ?>
                                </tr>
                        <?php }  ?>
                    </tbody>
                
                    <?php }else{ ?>
                <p style='text-align:center; font-size:40px ; color: red';>Aucune donneés entré</p>
                <?php } ?>
            </table>
            <input type="submit" name="delete" class="delete" value="Suprimer" >
        </form>
    </div>
</section>
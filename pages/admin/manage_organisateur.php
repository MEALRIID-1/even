<section class="manage manage_organisateur">
    <hr>
    <div class="content_1">
        <a href=""><img src="../../logo/organisateur.png" alt="event" style="width:11vh; height:auto;"></a>
    </div>
    <hr>
    <div class="nav">
        <form action="" method="POST" class="form_search">
            <input type="search" mane="search" class="search_event" placeholder="Rechercher">
        </form>
        <div class="add">
            <img src="../../logo/add.png" alt="add_event" style="width:4vh; height:auto;">
            <span class="add_organizer">Ajouter un organisateur</span>
        </div>
        <div class="btn_list">
            <p>Liste des organisateurs</p>
        </div>
    </div>
    <div class="title_list">
        <p>LISTE DES ORGANISATEURS</p>
    </div>
    <div class="table_event">
        <form action="" method="post">
            <table class="table_organizer">
                <?php 
                if(!empty($donnees)){
                ?>
                    <thead>
                        <tr>
                            <?= $do::tHead(['Option','Nom','Prénom','Email','Téléphone','Date Naissance','Pseudo','Statut']);  ?>
                        </tr>
                    </thead>
                
                    <tbody class="tbodyOrganizer">
                        <?php
                            $color = true;
                            foreach ($donnees as $ligne){ 
                        ?>
                                <tr data-id="<?= $ligne['id']; ?>">
                                    <input type="hidden" name="hiddenTr" class="hiddenTr">
                                    <td >
                                    <div class="list_setting">
                                        <img src="../../logo/setting.ico" alt="setting" class="settings" style="height: 18px; width: 18px;">
                                        <dl class="menu">
                                            <div class="content_list_setting ">
                                                <input type="hidden" name="edit" id="edit" class="hiddenEventId" value="<?= $ligne['id']; ?>">
                                                <img src="../../logo/edit.png" alt="edit" class="edit" style="height: 18px; width: 18px;">
                                                <dt class="content_list_setting_organizer">Modifier</dt>
                                            </div>
                                            <div class="content_list_setting">
                                                <img src="../../logo/del.ico" alt="delete" class="delete" style="height: 18px; width: 18px;">
                                                <dt class="delete_in_setting" name="delete_in_setteing">Supprimer</dt>
                                            </div>
                                        </dl>
                                    </div>
                                        <input type="checkbox" name="checkbox[]" value="<?php echo $ligne['id']; ?>" >
                                    </td>
                                    <?= $do::tBody([$ligne],['nom','prenom','email', 'telephone','date_naissance','username','statut_organizer']); ?>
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
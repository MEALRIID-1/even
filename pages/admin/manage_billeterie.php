<section class="manage manage_billeterie">
    <hr>
    <div class="content_1">
        <a href=""><img src="../../logo/cheque_pay_mode.ico" alt="event" style="width:11vh; height:auto;"></a>
    </div>
    <hr>
    <div class="nav">
        <form action="" method="POST" class="form_search">
            <input type="search" mane="search" class="search_event" placeholder="Rechercher">
        </form>
        <div class="add">
            <img src="../../logo/add.png" alt="add_event" style="width:4vh; height:auto;">
            <span class="create_ticket_office">Créer un Billeterie</span>
        </div>
        <div class="btn_list">
            <p>Liste des billeteries</p>
        </div>
    </div>
    <div class="title_list">
        <p>LISTE DES BILLETERIES</p>
    </div>
    <div class="table_event">
        <form action="" method="post">
            <table class="table_ticket_office">
                <?php 
                if(!empty($donnees)){
                ?>
                    <thead>
                        <tr >
                            <?= $do::tHead(['Option','Nom. B','Description','Type Billet','Prix Billet','Nbre Billet Dispo','Date debut .V','Heure Debut .V','Date fin .V','Heure fin .V','Limite billet','Condition','Statut billet']);  ?>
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
                                                <dt class="content_list_setting_billetterie">Modifier</dt>
                                            </div>
                                            <div class="content_list_setting">
                                                <img src="../../logo/del.ico" alt="delete" class="delete" style="height: 18px; width: 18px;">
                                                <dt class="delete_in_setting" name="delete_in_setteing">Supprimer</dt>
                                            </div>
                                        </dl>
                                    </div>
                                        <input type="checkbox" name="checkbox[]" value="<?php echo $ligne['id']; ?>" >
                                    </td>
                                    <?= $do::tBody([$ligne],['nom_billetterie','description_billetterie','type_billet', 'prix_billet','nombre_billets_disponibles','date_debut_vente','heure_debut_vente','date_fin_vente','heure_fin_vente','limite_billets_par_personne','conditions_particulieres	','statut_billetterie']); ?>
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
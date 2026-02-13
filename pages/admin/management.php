<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/management.css?<?= filemtime('../../css/management.css'); ?>">
    <link rel="stylesheet" href="../../css/manage_event.css?<?= filemtime('../../css/manage_event.css'); ?>">
    <link rel="stylesheet" href="../../css/manage_complement.css?<?= filemtime('../../css/manage_complement.css'); ?>">
    <link rel="stylesheet" href="../../css/manage_finance.css?<?= filemtime('../../css/manage_finance.css'); ?>">
    <link rel="stylesheet" href="../../css/manage_communication.css?<?= filemtime('../../css/manage_communication.css'); ?>">
    <link rel="stylesheet" href="../../css/manage_dashboard.css?<?= filemtime('../../css/manage_dashboard.css'); ?>">
    <link rel="stylesheet" href="../../css/modal.css?<?= filemtime('../../css/modal.css'); ?>">
    <link rel="stylesheet" href="../../css/modal_display_paiement.css?<?= filemtime('../../css/modal_display_paiement.css'); ?>">
    <script src="../../script/jquery-min.js"></script>
    <script src="../../script/chart.js"></script>
    <script src="../../script/xlsx-min.js"></script>
    <script src="../../script/js-modal_edit_event.js?<?= filemtime('../../script/js-modal_edit_event.js'); ?>"></script>
    <script src="../../script/js-modal_edit_ticket_office.js?<?= filemtime('../../script/js-modal_edit_ticket_office.js'); ?>"></script>
    <script src="../../script/js-modal_edit_organizer.js?<?= filemtime('../../script/js-modal_edit_organizer.js'); ?>"></script>
    <script src="../../script/script.js?<?= filemtime('../../script/script.js'); ?>"></script>
    
    
    <title>Management</title>
</head>
<body>
<?php include '../../template/modal.php'; ?>
    <?php
        // include '../../core/config.php';
        // include '../../core/handler/program.php';
        // $do = new program();
        if ($_GET['p'] == '') {
        } elseif ($_GET['p'] == 'event') {
            $donnees = $do->getEvent();
        } elseif ($_GET['p'] == 'billeterie') {
            $donnees = $do->getTicketOffice();
        } elseif ($_GET['p'] == 'organisateur') {
            $donnees = $do->getOrganizer();
        } elseif ($_GET['p'] == 'participant') {
            $donnees = $do->getParticipant();
        }

    ?>
     
    <header>
        <div class="header">
            <nav class="navbar">
                <ul class="nav-links">
                    <div class="content_management">
                        <div class="management">
                            <li><a href="#" class="gestion">Gestion</a></li>
                        </div>
                        <div class="dropdown_content_management" id="dropdownContentManagement">
                            <a href="?p=event" class="">Evenements</a>
                            <a href="?p=billeterie" class="">Billeterie</a>
                            <a href="?p=organisateur">Organisateurs</a>
                        </div>
                    </div>
                    <li><a href="?p=participant">Participants</a></li>
                    <li><a href="?p=finance">Finance</a></li>
                    <li><a href="?p=complement">Compléments</a></li>
                    <li><a href="?p=communication">Communication</a></li>
                    <li><a href="?p=dashboard">Tableau de bord</a></li>
                 
                </ul>
                <div class="info_user">
                    <p class="user"><?= $_SESSION['username']; ?></p>
                    <button onclick="window.location.href='../../core/handler/logout.php'" class="logout">Déconnexion</button>
                </div>
            </nav>
        </div>
    </header>
    <section class="content_section_manage">
        <?php
           // Sécurité : liste des pages autorisées
           $allowed_pages = ['event', 'billeterie', 'organisateur', 'participant', 'finance', 'complement', 'communication', 'dashboard'];

           if (isset($_GET['p']) && in_array($_GET['p'], $allowed_pages)) {
               $page = $_GET['p'];
               include '../../pages/admin/manage_'.$page.'.php';
           } else {
               include '../../pages/admin/manage_dashboard.php';
           }
        ?>
    </section>
    <!-- Passer les données à JavaScript via un objet JSON -->
<script type="text/javascript">
    var eventData = <?php echo json_encode($eventData); ?>;
</script>
<input type="text" value="<?=$ID; ?>">
</body>
</html>
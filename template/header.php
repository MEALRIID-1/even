<?php include 'modal.php'; ?>
<header>
    <nav class="navbar">
        <div class="logo">
            <a href="index.php"><p class="logo-title">My <span>event</span></p></a> 
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Accueil</a></li>
            <li><a href="index.php?p=evenement">Evènement</a></li>
            <li><a href="index.php?p=propos">À Propos</a></li>
            <li><a href="index.php?p=contact">Contact</a></li>
        </ul>
        <div class="conaint_kebab">
            <div class="kebab-menu" id="kebabMenu">
                &#x022EE;
            </div>
            <div class="dropdown-content" id="dropdownContent">
                <a href="index.php?p=login" id="openModal">Gérer un évènement</a>
                <a href="#" class="setting_account">Paramètre du compte</a>
                <a href="index.php">Déconnexion</a>
            </div>
        </div>
    </nav>
</header>


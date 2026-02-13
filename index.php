<?php
    // include('handler/bdd.php');
    if (isset($_GET['p'])) {
        include 'pages/public/'.$_GET['p'].'.php';
    } else {
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?<?= filemtime('css/style.css'); ?>">
    <link rel="stylesheet" href=" css/modal.css?<?= filemtime('css/modal.css'); ?>">
    <script src="script/jquery-min.js"></script>
    <script src="script/script.js?<?= filemtime('script/script.js'); ?>"></script>
    <title>Document</title>
</head>
<body>
    <?php include 'template/header.php'; ?>
    <main>
        <section class="baniere">
            <div class="text_baniere">
                <h1>Gestion et inscriptions aux évènements en présentiel, virtuels et hybrides</h1> <br>
                <p>Optimisez votre temps, minimisez les tâches manuelles et augmentez le nombre de participants grâce à la solution d'inscription en ligne EVENTDRISS.</p>
                <input type="button" value="Créer un évènement" class="btn_event">
            </div>
            <div class="img_baniere">
                <ul id="itemList">
                    <li><img src="images/1f1459e5903e9ad7eea813cf32abf87b.webp" alt=""></li>
                    <li><img src="images/360_F_979636458_6qj87KKHkA2fHZuIOFDZsCZr39P7xGkw.webp" alt=""></li>
                    <li><img src="images/silhouettes-concert-crowd-event-with-lot-people-big-club-night-party_367038-111.webp" alt=""></li>
                    <li><img src="images/dancing-at-a-funfair.webp" alt=""></li>
                    <li><img src="images/business-people-communicating-at-convention-center.webp" alt=""></li>                    
                </ul>
            </div>
                <!-- <img src="images/1f1459e5903e9ad7eea813cf32abf87b.webp" alt=""> -->
        </section>
        <section class="fonctionnality">
            <h2>Fonctionnalités</h2>
            
            <div class="section_contain_1">
                <h3>Planning & marketing évènementiel</h3>
                <div class="contain">
                    <div class="desciption_content_left">
                        <h4>Inscription en ligne</h4>
                        <p>Simplifiez le processus d'inscription avec notre interface conviviale. Les participants peuvent s'inscrire en quelques clics, recevoir une confirmation instantanée et gérer leur inscription à tout moment. Notre système d'inscription en ligne est sécurisé et accessible, garantissant une expérience fluide et sans tracas, permettant aux utilisateurs de se concentrer sur ce qui compte vraiment : l'événement lui-même.</p>
                    </div>
                    <div class="img_contain_right">
                       <img src="images/inscription1.webp" alt="inscription" style="width:35vh; height:auto;" >
                    </div>
                </div>
                <div class="contain">
                    <div class="img_contain_left">
                       <img src="images/solution-evenementielle-globale.webp" alt="inscription" style="width:65vh; height:auto;" >
                    </div>
                    <div class="desciption_content_right">
                        <h4>Gestion d'évènement</h4>
                        <p> Prenez le contrôle total de votre événement grâce à notre outil de gestion complet. Planifiez chaque aspect, de la logistique à la programmation, en passant par la gestion des intervenants. Notre plateforme vous permet de suivre l'avancement de votre événement en temps réel, d'ajuster les détails selon les besoins et de garantir que tout se déroule comme prévu, pour une expérience mémorable pour tous les participants. </p>
                    </div>
                </div>
                <div class="contain">
                    <div class="desciption_content_left">
                        <h4>Billeterie & paiements en ligne</h4>
                        <p>Offrez à vos participants une expérience d'achat simple et sécurisée avec notre système de billetterie en ligne. Proposez différents types de billets, des options de paiement flexibles et des confirmations instantanées. Grâce à notre interface intuitive, les utilisateurs peuvent facilement sélectionner leurs billets, effectuer leur paiement et recevoir leurs e-billets par email, tout en ayant l'assurance que leurs informations sont protégées.</p>
                    </div>
                    <div class="img_contain_right">
                       <img src="images/weezticket-configurer-billetterie-2.webp" alt="inscription" style="width:65vh; height:60vh;" >
                    </div>
                </div>
                <div class="contain">
                    <div class="img_contain_left">
                       <img src="images/marketing-evenementiel.webp" alt="inscription" style="width:65vh; height:60vh;" >
                    </div>
                    <div class="desciption_content_right">
                        <h4>Marketing évènementiel</h4>
                        <p> Maximisez la visibilité de votre événement avec nos outils de marketing intégrés. Créez des campagnes ciblées par email, partagez sur les réseaux sociaux et utilisez des analyses approfondies pour toucher votre public idéal. Notre plateforme vous aide à concevoir des stratégies marketing efficaces qui augmentent l'engagement et attirent plus de participants, tout en assurant un retour sur investissement optimal.</p>
                    </div>
                </div>
                <h3>Expérience des participants</h3>
                <div class="contain">
                    <div class="desciption_content_left">
                        <h4>Check-in des participants</h4>
                        <p>Facilitez l'accueil de vos participants grâce à notre système de check-in rapide et efficace. Que ce soit par code QR ou par liste d'invités, notre solution permet un enregistrement fluide à l'entrée de l'événement, réduisant les files d'attente et améliorant l'expérience globale. Suivez les statistiques de participation en temps réel pour une gestion optimale le jour J.</p>
                    </div>
                    <div class="img_contain_right">
                       <img src="images/people-registering-for-the-conference-event.webp" alt="inscription" style="width:65vh; height:60vh;" >
                    </div>
                </div>
                <div class="contain">
                    <div class="img_contain_left">
                       <img src="images/lexperience-production-virtuelle-1024x683.jpg" alt="inscription" style="width:65vh; height:60vh;" >
                    </div>
                    <div class="desciption_content_right">
                        <h4>Scène virtuelle et studio de diffusion</h4>
                        <p> Transformez votre événement en une expérience immersive grâce à notre scène virtuelle et studio de diffusion. Offrez des présentations en direct, des webinaires interactifs et des sessions de questions-réponses avec des intervenants du monde entier. Notre technologie permet une diffusion en haute qualité, engageant ainsi vos participants comme jamais auparavant, qu'ils soient présents physiquement ou virtuellement.</p>
                    </div>
                </div>
                <h3>Données et rapports</h3>
                <div class="contain">
                    <div class="desciption_content_left">
                        <h4>Données évènementielles et analytiques</h4>
                        <p>Prenez des décisions éclairées grâce à notre tableau de bord analytique complet. Accédez à des données précises sur l'engagement des participants, les ventes de billets et les retours d'expérience. Analysez ces informations pour optimiser vos événements futurs, comprendre les préférences de votre public et ajuster vos stratégies marketing afin d'assurer un succès continu.</p>
                    </div>
                    <div class="img_contain_right">
                       <img src="images/rapport.webp" alt="inscription" style="width:65vh; height:60vh;" >
                    </div>
                </div>
            </div>
        </section>
        <section class="qlte">
            <h3>Pourquoi choisir EVENTDRISS</h3>
            <div class="contain_qlte">
                <div class="contain_1 contain">
                    <img src="images/solution-evenementielle-globale.webp" alt="" style="width:30vh; height:auto" >
                    <h4>Gestion Simplifiée des Événements</h4><br>
                    <p>Evendriss propose une interface conviviale qui simplifie la planification et la gestion d'événements. Avec des outils intégrés pour la création d'événements, la gestion des inscriptions, et le suivi des participants, les utilisateurs peuvent organiser des événements de manière efficace sans avoir à jongler avec plusieurs logiciels ou outils.</p>
                </div>
                <div class="contain_2 contain">
                    <img src="images/flexibilite.jpg" alt="" style="width:40vh; height:auto"><br>
                    <h4>Personnalisation et Flexibilité</h4> <br>
                    <p>  Le logiciel permet une grande personnalisation des événements, que ce soit pour les pages d'inscription, les communications par e-mail ou les options de billetterie. Cette flexibilité aide les organisateurs à créer des expériences uniques qui correspondent à leur marque et aux besoins spécifiques de leur public cible.</p>
                </div>
                <div class="contain_3 contain">
                    <img src="images/analyse.webp" alt="" style="width:45vh; height:auto"><br>
                    <h4>Analyse et Reporting Avancés</h4><br>
                    <p>Evendriss offre des fonctionnalités d'analyse et de reporting qui permettent aux organisateurs de suivre les performances de leurs événements en temps réel. Grâce à des tableaux de bord intuitifs et des rapports détaillés, les utilisateurs peuvent évaluer le succès de leurs événements, comprendre le comportement des participants et ajuster leurs stratégies pour les futurs événements</p>
                </div>
            </div>
        </section>
        <?php include 'template/footer.php'; ?>
    </main>
    
</body>
</html>
<?php
    }
?>
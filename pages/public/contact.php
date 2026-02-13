<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/contact.css?<?= filemtime('css/contact.css'); ?>">
    <link rel="stylesheet" href="css/style.css?<?= filemtime('css/style.css'); ?>">
    <link rel="stylesheet" href="css/style-evenement.css?<?= filemtime('css/style-evenement.css'); ?>">
    <link rel="stylesheet" href="css/modal.css?<?= filemtime('css/modal.css'); ?>">
    <script src="script/jquery-min.js"></script>
    <script src="script/script.js?<?= filemtime('script/script.js'); ?>"></script>
    <link rel="icon" href="logo/MEALRIID .png" type="image/png">
    <title>My event | Contact</title> 
</head>
<body> 

    <header>
        <div class="header-1">
        <?php include 'template/header.php'; ?>
            <div class="map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.7607768016355!2d9.709375474471512!3d4.069099446810175!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x10611391f05f69bb%3A0x7eafb631bc4a1015!2sSEGELI!5e0!3m2!1sfr!2scm!4v1743214345871!5m2!1sfr!2scm" class="content-map" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div> 
        </div> 

            <p class="title">Contact</p>
            <div class="content-header-2">
                <div class="contact-1">
                    <p><img src="logo/home.ico" alt="" style=" width:40px; height:auto ;" class="img-contact" ><span class="title-contact adresse">ADRESSE</span></p> <br>
                    <p class="sub-title-adresse">LA DIRECTION GENERALE</p>
                    <p class="content-sub-title-adresse">carrefour deido plage – en face éneo deido  <br> Douala / Cameroun <br> BP 13048</p> <br> 
                    <hr>
                    <p><img src="logo/phone.ico" alt="" style=" width:40px; height:auto ;" class="img-contact" ><span class="title-contact telephone">PHONE</span></p> <br>
                    <ul class="content-phone">
                        <li><a href="">+237 6 96 69 97 20 <img src="logo/whatsapp.ico" alt="" style=" width:23px; height:auto ;" class="contact-phone-ico" ></a></li>
                        <li><a href="">+237 6 57 09 10 22 <img src="logo/whatsapp.ico" alt="" style=" width:23px; height:auto ;" class="contact-phone-ico" ></a></li>
                    </ul> <br>
                    <hr>
                    <p><img src="logo/share.ico" alt="" style=" width:40px; height:auto ;" class="img-contact" ><span class="title-contact suivre">SUIVEZ-NOUS</span></p> <br>
                    <p class="logo-suivre">
                        <a href=""><img src="logo/facebook.ico" alt="logo facebook" style=" width:35px; height:auto ;" class="lien-contact-ico lien-1"></a>
                        <a href=""><img src="logo/twitter.ico" alt="logo twitter"  style=" width:35px; height:auto ;" class="lien-contact-ico lien-2"></a>
                        <a href=""><img src="logo/instagram.ico" alt="logo instagram" style=" width:35px; height:auto ;"  class="lien-contact-ico lien-3"></a>
                        <a href=""><img src="logo/youtube.ico" alt="logo youtube" style=" width:35px; height:auto ;"  class="lien-contact-ico lien-4"></a>
                        <a href=""><img src="logo/linkedin.ico" alt="logo linkedin"  style=" width:37px; height:auto ;" class="lien-contact-ico lien-5"></a>
                    </p>
                </div>
                <div class="contact-2">
                    <form action="" class="form">
                        <p><img src="logo/write.ico" alt="" style=" width:40px; height:auto ;" class="img-contact" ><span class="title-contact write">NOUS ECRIRE</span></p> <br>
                        <p><input type="text" class="champ-input nom" name='nom' value='' placeholder='Nom'></p>
                        <p><input type='text' name="mail" class='champ-input mail' value='' placeholder='E-mail'></p>
                        <p><input type='text' name="sujet" class='champ-input sujet' value='' placeholder='Sujet'></p>
                        <p><textarea name='message' class="msg" placeholder='Message' rows="5"></textarea></p>
                        <p><input type='button' name="submit" value='Envoyer' class="btn-submit"></p>
                        <p class="error"></p>
                    </form>
                    <hr>
                    <p><img src="logo/email.ico" alt="" style=" width:40px; height:auto ;" class="img-contact" ><span class="title-contact text-mail">E-mail</span></p> <br>
                    <ul class="content-phone">
                        <li><a href="">www.segeli.com</a></li>
                    </ul>
                </div>
            </div>
        </div>  
        <div class="header-3"></div>
        <main>
            <?php include 'template/footer.php'; ?>
        </main>
        
    
    </header>

    
</body>
</html>
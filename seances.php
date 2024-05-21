<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Séances</title>
    <script src="scriptseances.js"></script>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="seance_fond">
    <!-- Un élément de navigation qui contient les liens vers différentes sections du site -->
    <div class="navbar">
        <!-- Le contenu de l'en-tête, qui contient le logo et le menu de navigation -->
        <a href="./index.php" class="logo-link">
        <img src="./images/Logo_sans_fond.png" alt="Logo du site" class="logo">
        </a>
                  <ul class="nav-list">
                        <li><a href="./index.php">Accueil</a></li>
                        <li><a href="../jeux.php">Jeux</a></li>
                        <li><a href="../seances.php">Séances</a></li>
                        <li><a href="./A_propos.php">Qui sommes nous ?</a></li>
                        <li><a href="./Pages/Inscription.php">Inscription</a></li>
                        <?php if (isset($_SESSION['inscription_success'])) // on vérifie si al vairiable est définie càd l utilisateur connecté ==> on affiche le bouton déconnexion
                            {  ?>
                        <li><a href="./Pages/Deconnexion.php">Déconnexion</a></li>
                            <?php }else {  ?>
                        <li><a href="./Pages/connexion.php">Connexion</a></li>
                            <?php } ?>
                        <li><a href="./contact.php">Contacts</a></li>
                    </ul>
                        </div>
      
    <section class="bodysection" id="accueil">
        <a class="scroll-down" href="#footer">Scroll <i class="fa-solid fa-arrow-down"></i></a>
        <div class="seances" id="seances">
            <h1 class="seance_titre">Nos Séances</h1>
            <div class="seance_texte from-left">
                <p>L’âme d’un aventurier s'est emparée de vous ? Vous
                souhaitez dès maintenant partir dans des contrées
                lointaines, affronter monts et merveilles de toutes
                époques, tout univers ?
                Alors la Guilde des Rôlistes se fera un plaisir de vous
                accueillir où que vous alliez, que ce soit un monde
                fantastique, une planète futuriste ou une
                apocalypse zombie, vous pourrez compter sur nous pour
                vous épauler, vous guider, et vous narrer vos aventures !
                La Guilde des Rôlistes ? La guilde universelle.</p>
            </div>

            <div class="horaires">
                <h1 class="horaire_titre">Horaires</h1>
                <div class="horaire_texte from-right">
                <p>Nous sommes à votre disposition les week-ends et jours fériés aux horaires suivants :</p>
                <ul>
                    <li>Le matin : de 9h-13h</li>
                    <li>L’après-midi : 14h30-18h30</li>
                </ul>
                <p>Tarifs par personne :</p>
                <ul>
                    <li>Séance de 2 heures : 18 €</li>
                    <li>Séance de 4 heures : 30 €</li>
                </ul>
                </div>
            </div>
        </div>
    </section>
    
    <footer>
        <div class="footer" id="footer">
            <div class="about_us">
                <h2>À propos</h2>
                <p>Retrouvez nous sur nos plateformes :</p>
                <ul class="contact">
                    <li><a href="https://www.instagram.com/Guilde.Des.Rolistes"><i class="fa-brands fa-instagram"></i> Instagram : @Guilde.Des.Rolistes - Suivez-nous pour des mises à jour régulières.</a></li>
                    <li><a href="https://www.twitch.tv/Guilde_Des_Rolistes"><i class="fa-brands fa-twitch"></i> Twitch : Guilde_Des_Rolistes - Rejoignez nos diffusions en direct pour du contenu exclusif.</a></li>
                    <li><a href="https://www.patreon.com/GuildeDesRolistes"><i class="fa-brands fa-patreon"></i> Patreon : GuildeDesRolistes - Soutenez-nous pour un accès privilégié et des avantages exclusifs.</a></li>
                </ul>
            </div>
        </div>
    </footer>

</body>
</html>

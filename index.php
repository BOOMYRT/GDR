<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>Guilde Des Rôlistes</title>
</head>

<?php
session_start(); // Démarre une session

// Vérifie si l'utilisateur est connecté
if (isset($_SESSION['connected']) && $_SESSION['connected'] === true) {
    $estConnecte = true;
} else {
    $estConnecte = false;
}
?>

<body>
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
      
<div class="page_accueil">
    <div class="page_accueil_content">
        <h1>Bienvenue à la Guilde</h1>
        <p>Explorez le monde du jeu de rôle avec nous.</p>
            <div class="les_boutons">
                <button type="button" id="voir-plus">Voir plus</button>
                <button type="button" id="se-connecter">Se connecter</button>
            </div>
    </div>
</div>

<section class="deuxieme_fond">
    <div class="deuxieme_fond_content" id="contenu-detaille">
        <h1>La Guilde des Rôlistes</h1>
        <p>Vous avez peut-être déjà entendu parler du jeu de rôle, cette pratique étrange réalisée par des monsieurs barbus dans une cave autour d'une table. Peut-être pratiquez-vous le jeu de rôle, ou encore peut-être êtes-vous vous-même un monsieur barbu qui consulte ce site depuis une cave. Enfin peu importe. Guilde des Rôlistes est une entreprise qui a pour but de donner une plus grande visibilité à la pratique du jeu de rôle, et pour cela nous allons commencer par répondre à une question : Le jeu de rôle, c'est quoi ? Le jeu de rôle, c'est simplement un jeu dans lequel vous allez incarner un personnage. Vous allez incarner ce qu'il pense, ce qu'il sait faire, et vous mettre à sa place. Un maître de jeu est là pour conter une histoire dans laquelle vous allez intervenir, vous et vos alliés (ou rivaux), par l'intermédiaire de vos personnages. La Guilde des Rôlistes est là pour vous accompagner dans votre découverte de ce milieu, et si vous en êtes déjà familier, nous nous ferons un plaisir de vous proposer des concepts de jeux ou des séances de jeu de rôle.</p>
    </div>
</section>
    

<div id="next-section"></div>

<script src="scriptindex.js"></script>
<div class="spacer"></div>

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
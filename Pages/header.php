<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Démarre une session si aucune n'est déjà active
}
// Vérifier si l'utilisateur est connecté
$estConnecte = isset($_SESSION['email']); // Assurez-vous que l'email est stocké dans la session lors de la connexion réussie

?>


<header class="header">

    <!-- Un élément de navigation qui contient les liens vers différentes sections du site -->
    <div class="navbar">
    <!-- Le contenu de l'en-tête, qui contient le logo et le menu de navigation -->
    <a href="./../index.php" class="logo-link">
    <img src="./../images/Logo_sans_fond.png" alt="Logo du site" class="logo">
    </a>
              <ul class="nav-list">
                    <li><a href="./../index.php">Accueil</a></li>
                    <li><a href="./../jeux.php">Jeux</a></li>
                    <li><a href="./../seances.php">Séances</a></li>
                    <li><a href="./../A_propos.php">Qui sommes nous ?</a></li>
                    <li><a href="./Inscription.php">Inscription</a></li>
                    <?php if (isset($_SESSION['inscription_success'])) // on vérifie si al vairiable est définie càd l utilisateur connecté ==> on affiche le bouton déconnexion
                        {  ?>
                    <li><a href="./Deconnexion.php">Déconnexion</a></li>
                        <?php }else { ?>
                    <li><a href="./connexion.php">Connexion</a></li>
                        <?php } ?>
                    <li><a href="./../contact.php">Contacts</a></li>
            </ul>
    </div>
</header>

<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Démarre une session si aucune n'est déjà active
}
// Vérifier si l'utilisateur est connecté
$estConnecte = isset($_SESSION['email']); // Assurez-vous que l'email est stocké dans la session lors de la connexion réussie

?>


<header class="header">
    <!-- Le contenu de l'en-tête, qui contient le logo et le menu de navigation -->
    <a href="./../index.html" class="logo-link">
        <img src="./../images/Logo_sans_fond.png" alt="Logo du site" class="logo">
    </a>
    <!-- Un élément de navigation qui contient les liens vers différentes sections du site -->
    <div class="navbar">
        <img src="images/Logo_sans_fond.png" alt="logo" class="logo">
            <ul class="nav-list">
                    <li><a href="./../index.html">Accueil</a></li>
                    <li><a href="./../jeux.html">Jeux</a></li>
                    <li><a href="./../seances.html">Séances</a></li>
                    <li><a href="./../A_propos.html">Qui sommes nous ?</a></li>
                    <li><a href="./Pages/Inscription.php">Inscription</a></li>
                <?php if ($_SESSION['inscription_success']): ?>
                    <li><a href="./Pages/deconnexion.php">Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="./Pages/connexion.php">Connexion</a></li>
                <?php endif; ?>
                    <li><a href="./../contact.html">Contacts</a></li>
            </ul>
    </div>
</header>

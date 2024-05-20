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
    <nav class="nav">
        <!-- Liens vers la page de garde -->
        <a href="./../index.html">Accueil</a>
        <a href="./../index.html/#jeux">Jeux</a> <!-- Lien vers la section "Jeux" de la page -->
        <a href="./../index.html/#seances">Séances</a> <!-- Lien vers la section "Séances" de la page -->
        <a href="./../index.html/#aproposdenous">Qui sommes nous ?</a> <!-- Lien vers la section "Qui sommes nous ?" de la page -->
        <a href="inscription.html">Inscription</a> <!-- Lien vers la page d'inscription -->
        <?php if ($estConnecte): ?>
            <a href="deconnexion.php">Déconnexion</a> <!-- Lien qui mène vers la déconnexion -->
        <?php else: ?>
            <a href="connexion.php">Connexion</a> <!-- Lien vers la page de connexion -->
        <?php endif; ?>
    </nav>
</header>

<?php
session_start(); // Démarre une session

// Vérifie si la session d'inscription réussie est définie et a une valeur true
if (isset($_SESSION['inscription_success']) && $_SESSION['inscription_success'] === true) {
    // Supprime la session d'inscription_success après l'avoir utilisée
    unset($_SESSION['inscription_success']);
    $inscription_reussie = true; // Variable pour indiquer que l'inscription est réussie
} else {
    $inscription_reussie = false; // Variable pour indiquer que l'inscription n'est pas réussie
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Réussie</title>
    <link rel="stylesheet" href="./../css/style.css">
    <style>
        /* Style pour masquer le message de succès par défaut */
        .success-message {
            display: none;
        }
    </style>
</head>
<body>

<section class="top-page">
    <!-- Cette section représente la partie supérieure de la page -->
        <header class="header">
        <!-- Le contenu de l'en-tête, qui contient le logo et le menu de navigation -->
            <a href="./../index.php" class="logo-link">
            <img src="./../images/Logo_sans_fond.png" alt="Logo du site" class="logo">
            </a>
            <!-- Un élément de navigation qui contient les liens vers différentes sections du site -->
            <nav class="nav">
                <!-- Liens vers la page de garde -->
                <a href="./../index.php">Accueil</a>
                <a href=./../index.php/#jeux>Jeux</a> <!-- Lien vers la section "Jeux" de la page -->
                <a href=./../index.php/#seances>Séances</a> <!-- Lien vers la section "Séances" de la page -->
                <a href=./../index.php/#aproposdenous>Qui sommes nous ?</a> <!-- Lien vers la section "Qui sommes nous ?" de la page -->
                <a href="inscription.php">Inscription</a> <!-- Lien vers la page d'inscription -->
                <a href="connexion.php">Connexion</a> <!-- Lien vers la page de connexion -->
            </nav>
        </header>
    </section>
    
    <section class="Inscription_Reussie">
        <!-- Message de confirmation -->
        <?php if ($inscription_reussie): ?>
            <h2>Inscription Réussie</h2>
        <?php endif; ?>
        <!-- Affichage du message de succès -->
        <div class="success-message">
            Votre inscription a été réussie !
        </div>
        <!-- Formulaire de redirection vers la page d'accueil -->
        <form action="./../index.php" method="GET">
            <input type="submit" value="Redirection vers la page d'accueil">
        </form>
    </section>
</body>
</html>

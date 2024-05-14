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

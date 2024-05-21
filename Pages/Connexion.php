<?php
session_start(); // Démarre une session si ce n'est pas déjà fait

// Déclaration et initialisation de la variable $error_msg
$error_msg = "";
$success_msg = "";

// Vérifie si un message d'erreur est présent dans la session
if (isset($_SESSION['error_message'])) {
    $error_msg = $_SESSION['error_message'];
    unset($_SESSION['error_message']); // Supprime le message d'erreur de la session
}

// Vérifie si un message de succès est présent dans la session
if (isset($_SESSION['success_message'])) {
    $success_msg = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // Supprime le message de succès de la session
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="./../css/style.css">
    <style>
        .error-message {
            color: red;
            margin-top: 10px;
        }
        .success-message {
            color: green;
            margin-top: 10px;
        }
    </style>
</head>
<body class="Connexion_fond">

    <section class="top-page">
        <!-- Inclusion du fichier header.php -->
        <?php include 'header.php'; ?>
    </section>

        <section class="connexion">
        <!-- Formulaire de connexion -->
        <h2>Connexion</h2>
        <form action="process_connexion.php" method="POST">
            <label for="email">Email:</label><br>
            <input type="email" placeholder="Entrez votre e-mail :" id="email" name="email" required><br>
            <label for="password">Mot de passe:</label><br>
            <input type="password" placeholder="Entrez mot de passe :"id="password" name="password" required><br>
            <input type="submit" value="Se connecter" name="ok">
            <?php if (!empty($error_msg)) : ?>
                <div class="error-message"><?php echo $error_msg; ?></div>
            <?php endif; ?>
            <?php if (!empty($success_msg)) : ?>
                <div class="success-message"><?php echo $success_msg; ?></div>
            <?php endif; ?>
        </form>
        </section>
</body>
</html>




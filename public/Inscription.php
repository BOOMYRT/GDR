<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Démarre une session si aucune n'est déjà active
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="inscription_fond">

    <?php include __DIR__ . '/../include/header.php'; ?>

    <section class="inscription">
        <!-- Formulaire d'inscription -->
        <h2>Inscription</h2>
        
        <!-- Affichage du message d'erreur s'il existe -->
        <?php
        
        // Vérifie si un message d'erreur est présent dans la session
        if(isset($_SESSION['error_message'])) {
            echo "<p>" . htmlspecialchars($_SESSION['error_message'], ENT_QUOTES, 'UTF-8') . "</p>";
            // Supprime le message d'erreur de la session pour qu'il ne s'affiche qu'une fois
            unset($_SESSION['error_message']);
        }
        ?>

        <form action="/process_inscription.php" method="POST">
            <label for="Nom_complet">Nom Complet :</label><br>
            <input type="text" id="Nom_complet" name="Nom_complet" placeholder="Entrez votre nom complet" required><br>
            <label for="username">Nom d'utilisateur :</label><br>
            <input type="text" id="username" name="username" placeholder="Entrez votre Pseudo" required><br>
            <label for="email">Email :</label><br>
            <input type="email" id="email" name="email" placeholder="Entrez votre E-mail" required><br>
            <label for="password">Mot de passe :</label><br>
            <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required><br>
            <input type="submit" value="M'inscrire" name="ok">
        </form>
    </section>
</body>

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
</html>

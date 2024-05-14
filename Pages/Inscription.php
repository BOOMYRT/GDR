<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="./../css/style.css">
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
                        <!-- Liens vers différentes sections du site -->
                        <a href=./../index.php/#accueil>Accueil</a> <!-- Lien vers la section "Accueil" de la page -->
                        <a href=./../index.php/#jeux>Jeux</a> <!-- Lien vers la section "Jeux" de la page -->
                        <a href=./../index.php/#seances>Séances</a> <!-- Lien vers la section "Séances" de la page -->
                        <a href=./../index.php/#aproposdenous>Qui sommes nous ?</a> <!-- Lien vers la section "Qui sommes nous ?" de la page -->
                        <a href="inscription.php">Inscription</a> <!-- Lien vers la page d'inscription -->
                        <a href="connexion.php">Connexion</a> <!-- Lien vers la page de connexion -->
                    </nav>
                </header>
            </section>

         <section class="inscription">
            <!-- Formulaire d'inscription -->
            <h2>Inscription</h2>
            
            <!-- Affichage du message d'erreur s'il existe -->
            <?php
            session_start(); // Démarre une session

            // Vérifie si un message d'erreur est présent dans la session
            if(isset($_SESSION['error_message'])) {
                echo "<p>{$_SESSION['error_message']}</p>";
                // Supprime le message d'erreur de la session pour qu'il ne s'affiche qu'une fois
                unset($_SESSION['error_message']);
            }
            ?>

            <form action="process_inscription.php" method="POST">
                <label for="Nom_Complet">Nom Complet :</label><br>
                <input type="text" id="Nom_complet" name="Nom_complet" placeholder="Entrez votre nom complet" required><br>
                <label for="username">Nom d'utilisateur :</label><br>
                <input type="text" id="username" name="username" placeholder="Entrez votre Pseudo" required><br>
                <label for="email">Email :</label><br>
                <input type="email" id="email" name="email" placeholder="Entrez votre E-mail" required><br>
                <label for="password">Mot de passe :</label><br>
                <input type="password" id="password" name="password" placeholder="Entrez votre mot de passse" required><br>
                <input type="submit" value="M'inscrire" name="ok">
            </form>
        </section>
</body>
</html>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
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


    <section class="connexion">
    <!-- Formulaire de connexion -->
    <h2>Connexion</h2>
    <form action="process_connexion.php" method="POST">
        <label for="email">Email:</label><br>
         <input type="email" placeholder="Entrez votre e-mail :" id="email" name="email" required><br>
        <label for="password">Mot de passe:</label><br>
        <input type="password" id="password" name="password" required><br>
        <input type="submit" value="Se connecter" name="ok">
    </form>
    </section>

     <!-- Message de succès -->
     <div class="success-message">
        Connexion réussie !
    </div>

</body>
</html>


<script>
    // JavaScript pour masquer le message de succès après quelques secondes
    setTimeout(function() {
        document.querySelector('.success-message').style.display = 'none';
    }, 500); // Masquer après 0,5 secondes (500 millisecondes)
</script>


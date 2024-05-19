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

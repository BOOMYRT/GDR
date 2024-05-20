<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Réussie</title>
    <link rel="stylesheet" href="./../css/style.css">
    <style>
        /* Style pour masquer le message de succès par défaut */
        .success-message {
            display: none;
        }
    </style>
</head>
<section class="Connexion_Reussie">
        <!-- Message de confirmation -->
        <h2>Connexion Réussie</h2>
        <!-- Affichage du message de succès -->
        <div class="success-message">
            Votre Connexion a été réussie !
        </div>
    </section>
</html>

<!-- Script JavaScript pour afficher le message de succès pendant quelques secondes et rediriger -->
<script>
        // Afficher le message de succès
        document.querySelector('.success-message').style.display = 'block';
        // Rediriger après 2 secondes
        setTimeout(function() {
            window.location.href = "./../index.html";
        }, 2000);
</script>
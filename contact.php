<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contactez-Nous</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="contact_fond">
    <!-- Un élément de navigation qui contient les liens vers différentes sections du site -->
    <div class="navbar">
        <!-- Le contenu de l'en-tête, qui contient le logo et le menu de navigation -->
        <a href="./index.php" class="logo-link">
        <img src="./images/Logo_sans_fond.png" alt="Logo du site" class="logo">
        </a>
                  <ul class="nav-list">
                        <li><a href="./index.php">Accueil</a></li>
                        <li><a href="../jeux.php">Jeux</a></li>
                        <li><a href="../seances.php">Séances</a></li>
                        <li><a href="./A_propos.php">Qui sommes nous ?</a></li>
                        <li><a href="./Pages/Inscription.php">Inscription</a></li>
                        <?php if (isset($_SESSION['inscription_success'])) // on vérifie si la vairiable est définie càd l utilisateur connecté ==> on affiche le bouton déconnexion
                            {  ?>
                        <li><a href="./Pages/Deconnexion.php">Déconnexion</a></li>
                            <?php }else {  ?>
                        <li><a href="./Pages/connexion.php">Connexion</a></li>
                            <?php } ?>
                        <li><a href="./contact.php">Contacts</a></li>
                    </ul>
                        </div>

    <div class="container">
        <form action="https://api.web3forms.com/submit" method="POST" class="contact-left">
            <div class="contact-left-title">
            <h2>Laissez-nous votre avis</h2>
            <hr>
            </div>
            <input type="hidden" name="access_key" value="02ca6ff4-0616-4ba4-a515-edd0a8b9e869">

            <input type="text" name=""name placeholder="Nom" class="contact-inputs" required>
            <input type="email" name=""name placeholder="Mail" class="contact-inputs" required>
            <textarea name="message" placeholder="Message" class="contact-inputs" required></textarea>
            <button type="submit">Soumettre</button>
            
        </form>
    </div>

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

</body>
</html>

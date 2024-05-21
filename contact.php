<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contactez-Nous</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="contact_fond">
        <section class="navbar">
            <!-- Inclusion du fichier Navbar.php -->
            <?php include 'navbar.php'; ?>
        </section>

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
            <script src="https://web3forms.com/client/script.js" async defer></script>
            <div class="h-captcha" data-captcha="true"></div>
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

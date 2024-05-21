<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start(); // Démarre une session si aucune n'est déjà active
    }
    // Vérifier si l'utilisateur est connecté
    $estConnecte = isset($_SESSION['email']); // Assurez-vous que l'email est stocké dans la session lors de la connexion réussie


    if (isset($_SESSION['inscription_success'])){
        ?>
            <header class="header">
                <!-- Un élément de navigation qui contient les liens vers différentes sections du site -->
                <div class="navbar">
                <!-- Le contenu de l'en-tête, qui contient le logo et le menu de navigation -->
                <a href="./../index.php" class="logo-link">
                <img src="./../images/Logo_sans_fond.png" alt="Logo du site" class="logo">
                </a>
                        <ul class="nav-list">
                                <li><a href="./../index.php">Accueil</a></li> <!-- Lien redirection vers l'accueil -->
                                <li><a href="./../jeux.php">Jeux</a></li> <!-- Lien redirection vers la page jeux -->
                                <li><a href="./../seances.php">Séances</a></li>  <!-- Lien redirection vers la page séances -->
                                <li><a href="./../A_propos.php">Qui sommes nous ?</a></li> <!-- Lien redirection vers la page Qui sommes nous -->
                                <?php if (isset($_SESSION['inscription_success'])) // on vérifie si la vairiable est définie, càd si l'utilisateur est connecté
                                    {  ?>
                                <li><a href="./Deconnexion.php">Déconnexion</a></li> <!-- Lien redirection vers la déconnexion donc l'accueil -->
                                <li><a href="./reservations.php">Réservations</a></li> <!-- Lien redirection vers la page de reservation -->  
                                    <?php }else {  ?>
                                <li><a href="./connexion.php">Connexion</a></li> <!-- Lien redirection vers la page de connexion -->
                                    <?php } ?>
                                <li><a href="./../contact.php">Contacts</a></li> <!-- Lien redirection vers la page de contact -->
                        </ul>
                </div>
            </header>
    <?php }else{ ?>
                    <header class="header">

                        <!-- Un élément de navigation qui contient les liens vers différentes sections du site -->
                        <div class="navbar">
                        <!-- Le contenu de l'en-tête, qui contient le logo et le menu de navigation -->
                        <a href="./../index.php" class="logo-link">
                        <img src="./../images/Logo_sans_fond.png" alt="Logo du site" class="logo">
                        </a>
                                <ul class="nav-list">
                                        <li><a href="./../index.php">Accueil</a></li> <!-- Lien redirection vers l'accueil -->
                                        <li><a href="./../jeux.php">Jeux</a></li> <!-- Lien redirection vers la page jeux -->
                                        <li><a href="./../seances.php">Séances</a></li>  <!-- Lien redirection vers la page séances -->
                                        <li><a href="./../A_propos.php">Qui sommes nous ?</a></li> <!-- Lien redirection vers la page Qui sommes nous -->
                                        <li><a href="./Inscription.php">Inscription</a></li> <!-- Lien redirection vers la page d'inscription -->
                                        <?php if (isset($_SESSION['inscription_success'])) // on vérifie si la vairiable est définie, càd si l'utilisateur est connecté
                                            {  ?>
                                        <li><a href="./Deconnexion.php">Déconnexion</a></li> <!-- Lien redirection vers la déconnexion donc l'accueil -->
                                            <?php }else {  ?>
                                        <li><a href="./connexion.php">Connexion</a></li> <!-- Lien redirection vers la page de connexion -->
                                            <?php } ?>
                                        <li><a href="./../contact.php">Contacts</a></li> <!-- Lien redirection vers la page de contact -->
                                </ul>
                        </div>
                    </header>
    <?php } 
?>


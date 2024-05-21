<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Qui sommes nous ?</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="quisommesnous_fond">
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
                        <?php if (isset($_SESSION['inscription_success'])) // on vérifie si al vairiable est définie càd l utilisateur connecté ==> on affiche le bouton déconnexion
                            {  ?>
                        <li><a href="./Pages/Deconnexion.php">Déconnexion</a></li>
                            <?php }else {  ?>
                        <li><a href="./Pages/connexion.php">Connexion</a></li>
                            <?php } ?>
                        <li><a href="./contact.php">Contacts</a></li>
                    </ul>
                        </div>

    <section class="Accueil bodysection" id="accueil">
        <a class="scroll-down" href="#footer">Scroll <i class="fa-solid fa-arrow-down"></i></a>
        <div class="Aproposdenous" id="aproposdenous">
            <h1 class="aproposdenous_titre">Qui sommes-nous ?</h1>
            <div class="Loukas">
                <h1>Thibaud</h1>
                <p>Nous, on s’appelle Thibaud et Louka. On fait du jeu de rôle depuis maintenant 3 ans. On a commencé en 1ère, au lycée, pour faire passer le temps et avoir des rendez-vous quotidiens, puisque à l’époque, la pandémie était encore répandue dans notre pays. 
                    C’est Louka qui nous a introduits à ce milieu, avec des copains. Lui l’a découvert (explique Louka, moi je sais plus, ma mémoire me fait défaut. Tu continueras cette partie hein.)
                    On a commencé avec un jeu de rôle basé sur une apocalypse Zombie. C’était mal organisé, on était en petits groupes de 3, et on faisait ça sur discord, pour ceux qui connaissent. On attendait 1 heures avant que ce soit notre tour. Moi (Thibaud), je dois bien avouer que j’aimais pas trop. Alors je rejoignais d’autres aventures proposées par le MJ, mais peu m’ont convaincues. Louka s’est grandement amélioré, fort de toutes ces expériences. Puis un jour il m’appelle, et me dit : « Eh Thibaud, je fais un JDR  dans du médiéval fantaisie, ça t’intéresse ? ». Bon bah allez pourquoi pas, c’est peut-être cool. Et puis j’ai accroché au fur et à mesure de notre aventure. C’est sur ses bases là qu’on a débuté l’aventure Chroniques Oubliées Fantaisies, peut-être que certains connaissent parmi vous. C’est une manière assez simple de se préparer à l’aventure Donjons et Dragons. On a ensuite enchaînés sur ce jeu de rôle là (après 2 ans et demi d’aventure quand même!). Et aujourd’hui, c’est à vous que nous voulons transmettre notre passion. On sait que le Jeu de Rôle, c’est un sujet un peu niche, mais qui parle étonnamment à beaucoup de gens. On se dit qu’une entreprise sur le jeu de rôle, ça peut nous permettre de vivre aussi de ce que l’on aime, tout en vous faisant découvrir cet univers. 
                    Merci de nous avoir lus ! Nous espérons que vous passerez d’agréables moments à la Guilde des Rôlistes. </p>
            </div>

            <div class="Thomas">
                <h1>Louka</h1>
                <p>J’ai découvert le jeu de rôle lors d’un stage de 3e. C’était en 2019, et je regardais pas mal de vidéos de Joueur du Grenier sur Youtube, ce qui fait que je suis naturellement tombé sur les vidéos de jeu de rôle. Tout de suite ça m’a attiré, je savais que ce serait ma passion. Donc j’ai commencé à développer des jeux de rôles de mon côté.
                    Tout d’abord je me suis inspiré des let’s play de JDG. J’ai notamment développé un jeu de rôle de survie zombie… sauf que y’avait pas que des zombies. Et comme les joueurs jouaient en groupes séparés, ils jouaient relativement peu alors que je faisais des pieds et des mains pour aller toujours plus vite, ce qui était inutile bien sûr.
                    Ensuite, j’ai découvert Chroniques oubliées Fantasy. ENFIN un vrai jeu de rôle, développé par des gens dont c’était le métier. J’ai commencé à apprendre les règles et après un bon nombre de séances j’ai commencé à me rendre compte que le système de jeu atteignait ses limites de gérabilité à haut niveau : les scores d’attaque des joueurs augmentent très vite, et rapidement ça devenait impossible de rendre un combat crédible sans que ça dure des plombes parce que les ennemis sont trop forts.
                    C’est pourquoi j’ai décidé de me tourner vers Donjons et Dragons pour mes aventures suivantes. J’ai continué d’assimiler les systèmes de jeu et j’ai continué d’en créer (plus que je n’ai de joueurs à vrai dire). Hélas, rapidement, un problème s’est posé : j’avais des jeux mais pas assez de joueurs pour les faire essayer. De plus, mes études ont commencé à me prendre du temps et j’ai été vite dépassé. Puis Thibaud est venu me voir et m’a dit « Eh, mec, et si on faisait une entreprise qui tourne autour du jeu de rôle ? ».
                    J’ai eu un peu de mal à croire à cette possibilité, mais finalement, aujourd’hui je vois le projet se concrétiser, et cela me fait plaisir de savoir que je vais enfin pouvoir partager mes créations. C’est donc avec enthousiasme que je vous souhaite un bon passage à la guilde ! </p>
                </p>
            </div>
        </div>
    </section>
    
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
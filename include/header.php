<?php
// ---------------------------------------------------------------
// En-tête + barre de navigation (include/header.php)
// Utilisation dans une page de public/ :
//   include __DIR__ . '/../include/header.php';
// Tous les liens sont absolus depuis la racine web (public/).
// ---------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Page en cours, ex. « /jeux.php » (la racine « / » correspond à /index.php)
$navPage     = $_SERVER['SCRIPT_NAME'] === '/' ? '/index.php' : $_SERVER['SCRIPT_NAME'];
$navConnecte     = !empty($_SESSION['user_id']);

// Libellé => fichier(s) de la page (le 1er est la cible du lien,
// les suivants rendent aussi le lien « actif »)
$navLiens = [
    'Accueil'     => ['/index.php'],
    'Parties'     => ['/seances.php', '/creer_partie.php', '/reservations.php'],
    'Le Cellier'  => ['/jeux.php', '/deposer_homebrew.php'],
    'Entreprises' => ['/entreprises.php'],
    'Contact'     => ['/contact.php'],
];
$navPagesCompte = ['/Connexion.php', '/Inscription.php', '/Inscription_reussie.php'];
?>
<header class="header">
<nav class="navbar nav-principale" aria-label="Navigation principale">
    <a href="/index.php" class="logo-link">
        <img src="/images/gdr_logo.jpg" alt="Logo de la Guilde des Rôlistes" class="logo">
    </a>

    <button class="nav-burger" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="nav-menu">
        <i class="fa-solid fa-bars"></i>
    </button>

    <div class="nav-menu" id="nav-menu">
        <ul class="nav-list">
            <?php foreach ($navLiens as $navLibelle => $navCibles): ?>
                <li>
                    <a href="<?= $navCibles[0] ?>" class="<?= in_array($navPage, $navCibles, true) ? 'active' : '' ?>">
                        <?= htmlspecialchars($navLibelle, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="nav-compte">
            <?php if ($navConnecte): ?>
                <button type="button" class="nav-compte-btn <?= in_array($navPage, $navPagesCompte, true) ? 'active' : '' ?>"
                        aria-haspopup="true" aria-expanded="false" title="Mon compte">
                    <img src="/images/compte.jpg" alt="Mon compte">
                    <span class="nav-compte-nom"><?= htmlspecialchars($_SESSION['username'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                </button>
                <ul class="nav-compte-menu">
                    <li><a href="/jeux.php?auteur=moi"><i class="fa-solid fa-scroll"></i> Mes créations</a></li>
                    <li><a href="/seances.php?mes=1#parties"><i class="fa-solid fa-dice-d20"></i> Mes parties</a></li>
                    <li><a href="/Deconnexion.php"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a></li>
                </ul>
            <?php else: ?>
                <a href="/Connexion.php" class="nav-compte-btn <?= in_array($navPage, $navPagesCompte, true) ? 'active' : '' ?>" title="Connexion / Inscription">
                    <img src="/images/compte.jpg" alt="Connexion">
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>
</header>

<script>
    (function () {
        var burger = document.querySelector('.nav-burger');
        var menu   = document.getElementById('nav-menu');
        burger.addEventListener('click', function () {
            var ouvert = menu.classList.toggle('ouvert');
            burger.setAttribute('aria-expanded', ouvert);
        });

        var compteBtn  = document.querySelector('button.nav-compte-btn');
        var compteMenu = document.querySelector('.nav-compte-menu');
        if (compteBtn) {
            compteBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                var ouvert = compteMenu.classList.toggle('ouvert');
                compteBtn.setAttribute('aria-expanded', ouvert);
            });
            document.addEventListener('click', function () {
                compteMenu.classList.remove('ouvert');
                compteBtn.setAttribute('aria-expanded', 'false');
            });
        }
    })();
</script>

<?php
// ---------------------------------------------------------------
// Le Cellier : vitrine des créations homebrew de la communauté
// Suppose un fichier db.php qui fournit un objet PDO dans $pdo
// (voir homebrews.sql pour la table)
// ---------------------------------------------------------------
require_once 'db.php';

$types = [
    'univers' => ['label' => 'Univers',             'icon' => 'fa-earth-europe'],
    'regles'  => ['label' => 'Règles alternatives', 'icon' => 'fa-scroll'],
    'systeme' => ['label' => 'Système complet',     'icon' => 'fa-dice-d20'],
];

// Filtres (GET)
$type   = isset($_GET['type'], $types[$_GET['type']]) ? $_GET['type'] : '';
$jeu    = trim($_GET['jeu'] ?? '');
$q      = trim($_GET['q'] ?? '');
$tri    = ($_GET['tri'] ?? '') === 'populaires' ? 'populaires' : 'recents';
$page   = max(1, (int)($_GET['page'] ?? 1));
$parPage = 12;

$where  = ["h.statut = 'publie'"];
$params = [];
if ($type !== '') { $where[] = 'h.type = :type';           $params[':type'] = $type; }
if ($jeu  !== '') { $where[] = 'h.jeu_base = :jeu';        $params[':jeu']  = $jeu; }
if ($q    !== '') { $where[] = '(h.titre LIKE :q OR h.resume LIKE :q)'; $params[':q'] = "%$q%"; }
$whereSql = 'WHERE ' . implode(' AND ', $where);
$orderSql = $tri === 'populaires' ? 'h.likes DESC, h.created_at DESC' : 'h.created_at DESC';

// Total pour la pagination
$stmt = $pdo->prepare("SELECT COUNT(*) FROM homebrews h $whereSql");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$nbPages = max(1, (int)ceil($total / $parPage));
$offset = ($page - 1) * $parPage;

// Créations
$stmt = $pdo->prepare("
    SELECT h.id, h.titre, h.type, h.jeu_base, h.resume, h.image, h.likes, h.created_at,
           u.pseudo AS auteur
    FROM homebrews h
    JOIN utilisateurs u ON u.id = h.auteur_id
    $whereSql
    ORDER BY $orderSql
    LIMIT $parPage OFFSET $offset
");
$stmt->execute($params);
$creations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Liste des jeux de base pour le filtre
$jeuxBase = $pdo->query("
    SELECT DISTINCT jeu_base FROM homebrews
    WHERE statut = 'publie' AND jeu_base IS NOT NULL AND jeu_base <> ''
    ORDER BY jeu_base
")->fetchAll(PDO::FETCH_COLUMN);

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function lienFiltre(array $changes) {
    $p = array_merge($_GET, $changes);
    $p = array_filter($p, fn($v) => $v !== '' && $v !== null);
    return '?' . http_build_query($p);
}

// Fiche détaillée : jeux.php?id=X
$detail = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("
        SELECT h.*, u.pseudo AS auteur
        FROM homebrews h
        JOIN utilisateurs u ON u.id = h.auteur_id
        WHERE h.id = :id AND h.statut = 'publie'
    ");
    $stmt->execute([':id' => (int)$_GET['id']]);
    $detail = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    if (!$detail) { http_response_code(404); }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $detail ? e($detail['titre']) . ' – Le Cellier' : 'Le Cellier – Créations de la communauté' ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="jeux_fond">

    <section class="navbar">
        <?php include 'navbar.php'; ?>
    </section>

<?php if (isset($_GET['id'])): ?>

    <section class="bodysection">
        <a class="cellier-retour" href="jeux.php"><i class="fa-solid fa-arrow-left"></i> Retour au Cellier</a>
        <?php if (!$detail): ?>
            <div class="cellier-vide">
                <i class="fa-solid fa-ghost"></i>
                <p>Cette création n'existe pas ou n'a pas encore été publiée.</p>
            </div>
        <?php else: $t = $types[$detail['type']] ?? $types['univers']; ?>
            <article class="cellier-fiche">
                <?php if ($detail['image']): ?>
                    <div class="cellier-fiche-image" style="background-image:url('<?= e($detail['image']) ?>')"></div>
                <?php endif; ?>
                <div class="cellier-fiche-contenu">
                    <span class="cellier-badge badge-<?= e($detail['type']) ?>">
                        <i class="fa-solid <?= $t['icon'] ?>"></i> <?= e($t['label']) ?>
                    </span>
                    <h1><?= e($detail['titre']) ?></h1>
                    <div class="cellier-meta">
                        <span><i class="fa-solid fa-user-pen"></i> <?= e($detail['auteur']) ?></span>
                        <?php if ($detail['jeu_base']): ?><span><i class="fa-solid fa-book"></i> Pour <?= e($detail['jeu_base']) ?></span><?php endif; ?>
                        <span><i class="fa-solid fa-calendar"></i> <?= e(date('d/m/Y', strtotime($detail['created_at']))) ?></span>
                        <span><i class="fa-solid fa-heart"></i> <?= (int)$detail['likes'] ?></span>
                    </div>
                    <p class="cellier-fiche-resume"><?= nl2br(e($detail['resume'])) ?></p>
                    <?php if (!empty($detail['contenu'])): ?>
                        <div class="cellier-fiche-texte"><?= nl2br(e($detail['contenu'])) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($detail['fichier'])): ?>
                        <a class="cellier-btn" href="<?= e($detail['fichier']) ?>" download><i class="fa-solid fa-download"></i> Télécharger</a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endif; ?>
    </section>

<?php else: ?>

    <section class="bodysection">
        <a class="scroll-down" href="#creations">Scroll <i class="fa-solid fa-arrow-down"></i></a>
        <h1 class="big-title">Le Cellier</h1>
        <div class="jeux_premiere_page">
            <p>Halte là, voyageur ! Bienvenue au Cellier, l'endroit où la Guilde range ses trésors les plus précieux : les créations de ses membres.
            Ici, pas de livres achetés en boutique. Tout ce que vous trouverez sur ces étagères a été forgé par des rôlistes comme vous : des <strong>univers</strong> entiers à explorer, des <strong>règles alternatives</strong> pour pimenter vos jeux favoris, et même des <strong>systèmes complets</strong> nés dans l'arrière-boutique d'une taverne.
            Fouillez les étagères, empruntez ce qui vous plaît pour votre prochaine table… et si vous avez vous-même un grimoire qui prend la poussière, venez donc le déposer ici !</p>
            <a class="cellier-btn" href="deposer_homebrew.php"><i class="fa-solid fa-feather-pointed"></i> Déposer ma création</a>
        </div>
    </section>

    <section class="bodysection" id="creations">
        <h1 class="jeu_titre">Les étagères du Cellier</h1>

        <!-- Filtres -->
        <form class="cellier-filtres" method="get" action="#creations">
            <div class="cellier-types">
                <a href="<?= e(lienFiltre(['type' => '', 'page' => ''])) ?>#creations"
                   class="<?= $type === '' ? 'actif' : '' ?>">Tout</a>
                <?php foreach ($types as $cle => $t): ?>
                    <a href="<?= e(lienFiltre(['type' => $cle, 'page' => ''])) ?>#creations"
                       class="<?= $type === $cle ? 'actif' : '' ?>">
                        <i class="fa-solid <?= $t['icon'] ?>"></i> <?= e($t['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="cellier-recherche">
                <?php if ($type !== ''): ?><input type="hidden" name="type" value="<?= e($type) ?>"><?php endif; ?>
                <input type="search" name="q" placeholder="Rechercher une création…" value="<?= e($q) ?>">
                <select name="jeu">
                    <option value="">Tous les jeux</option>
                    <?php foreach ($jeuxBase as $j): ?>
                        <option value="<?= e($j) ?>" <?= $jeu === $j ? 'selected' : '' ?>><?= e($j) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="tri">
                    <option value="recents" <?= $tri === 'recents' ? 'selected' : '' ?>>Plus récents</option>
                    <option value="populaires" <?= $tri === 'populaires' ? 'selected' : '' ?>>Plus appréciés</option>
                </select>
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>

        <!-- Grille -->
        <?php if (empty($creations)): ?>
            <div class="cellier-vide">
                <i class="fa-solid fa-box-open"></i>
                <p>Les étagères sont vides par ici… Soyez le premier à y déposer une création !</p>
                <a class="cellier-btn" href="deposer_homebrew.php">Déposer ma création</a>
            </div>
        <?php else: ?>
            <p class="cellier-compte"><?= $total ?> création<?= $total > 1 ? 's' : '' ?> trouvée<?= $total > 1 ? 's' : '' ?></p>
            <div class="cellier-grille">
                <?php foreach ($creations as $c): $t = $types[$c['type']] ?? $types['univers']; ?>
                    <a class="cellier-carte" href="?id=<?= (int)$c['id'] ?>">
                        <div class="cellier-image" style="background-image:url('<?= e($c['image'] ?: 'images/homebrew_defaut.png') ?>')">
                            <span class="cellier-badge badge-<?= e($c['type']) ?>">
                                <i class="fa-solid <?= $t['icon'] ?>"></i> <?= e($t['label']) ?>
                            </span>
                        </div>
                        <div class="cellier-contenu">
                            <h2><?= e($c['titre']) ?></h2>
                            <?php if ($c['jeu_base']): ?>
                                <span class="cellier-jeu">Pour <?= e($c['jeu_base']) ?></span>
                            <?php endif; ?>
                            <p><?= e(mb_strimwidth($c['resume'], 0, 180, '…')) ?></p>
                            <div class="cellier-meta">
                                <span><i class="fa-solid fa-user-pen"></i> <?= e($c['auteur']) ?></span>
                                <span><i class="fa-solid fa-heart"></i> <?= (int)$c['likes'] ?></span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if ($nbPages > 1): ?>
                <nav class="cellier-pagination">
                    <?php for ($i = 1; $i <= $nbPages; $i++): ?>
                        <a href="<?= e(lienFiltre(['page' => $i])) ?>#creations" class="<?= $i === $page ? 'actif' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </section>

<?php endif; ?>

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

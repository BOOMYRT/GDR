<?php
// ---------------------------------------------------------------
// Parties : liste des parties proposées par les MJ, fiche
// détaillée (seances.php?id=X) et inscription des joueurs
// ---------------------------------------------------------------
require_once __DIR__ . '/../dev/db.php'; // ouvre aussi la session

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$formats = ['presentiel' => ['label' => 'Présentiel', 'icon' => 'fa-dungeon'],
            'en_ligne'   => ['label' => 'En ligne',   'icon' => 'fa-headset']];
$moisCourts = ['', 'janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
$niveaux = ['debutant' => 'Débutants bienvenus', 'tous' => 'Tous niveaux', 'confirme' => 'Joueurs confirmés'];

$compteId   = compteConnecte();
$maintenant = date('Y-m-d H:i:s');
$message    = '';
$erreur     = '';

// ---------- Actions (inscription, désinscription, annulation) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $partieId = (int)($_POST['partie_id'] ?? 0);
    $action   = $_POST['action'] ?? '';

    if (!$compteId) {
        header('Location: /Connexion.php');
        exit;
    }
    if (!hash_equals(jetonCsrf(), $_POST['csrf'] ?? '')) {
        $erreur = 'Session expirée, merci de réessayer.';
    } else {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT * FROM parties WHERE id = ?');
        $stmt->execute([$partieId]);
        $p = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM parties_inscriptions WHERE partie_id = ?');
        $stmt->execute([$partieId]);
        $nbInscrits = (int)$stmt->fetchColumn();

        $stmt = $pdo->prepare('SELECT 1 FROM parties_inscriptions WHERE partie_id = ? AND compte_id = ?');
        $stmt->execute([$partieId, $compteId]);
        $estInscrit = (bool)$stmt->fetchColumn();

        if (!$p) {
            $erreur = 'Cette partie n\'existe pas.';
        } elseif ($action === 'inscrire') {
            if ($p['statut'] !== 'ouverte')            { $erreur = 'Cette partie a été annulée.'; }
            elseif ($p['debut'] <= $maintenant)        { $erreur = 'Cette partie a déjà commencé.'; }
            elseif ((int)$p['mj_id'] === $compteId)    { $erreur = 'Vous êtes le MJ de cette partie.'; }
            elseif ($estInscrit)                       { $erreur = 'Vous êtes déjà inscrit.'; }
            elseif ($nbInscrits >= (int)$p['places'])  { $erreur = 'Il n\'y a plus de place.'; }
            else {
                // Monétisation (plus tard) : 'en_attente' tant que le paiement n'est pas fait
                $pdo->prepare('INSERT INTO parties_inscriptions (partie_id, compte_id, paiement) VALUES (?, ?, ?)')
                    ->execute([$partieId, $compteId, 'non_requis']);
                $message = 'Vous êtes inscrit ! Rendez-vous ' . dateLisible($p['debut']) . '.';
            }
        } elseif ($action === 'desinscrire') {
            if (!$estInscrit)                          { $erreur = 'Vous n\'êtes pas inscrit à cette partie.'; }
            elseif ($p['debut'] <= $maintenant)        { $erreur = 'La partie a déjà commencé.'; }
            else {
                $pdo->prepare('DELETE FROM parties_inscriptions WHERE partie_id = ? AND compte_id = ?')
                    ->execute([$partieId, $compteId]);
                $message = 'Votre inscription a été annulée.';
            }
        } elseif ($action === 'annuler') {
            if ((int)$p['mj_id'] !== $compteId)        { $erreur = 'Seul le MJ peut annuler sa partie.'; }
            elseif ($p['debut'] <= $maintenant)        { $erreur = 'La partie a déjà commencé.'; }
            else {
                $pdo->prepare("UPDATE parties SET statut = 'annulee' WHERE id = ?")->execute([$partieId]);
                $message = 'La partie a été annulée. Les joueurs inscrits la verront comme annulée.';
            }
        }
        $pdo->commit();
    }
}

// ---------- Fiche détaillée : seances.php?id=X ----------
$detail = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.username AS mj, h.titre AS homebrew_titre,
               (SELECT COUNT(*) FROM parties_inscriptions i WHERE i.partie_id = p.id) AS inscrits
        FROM parties p
        JOIN comptes c ON c.id = p.mj_id
        LEFT JOIN homebrews h ON h.id = p.homebrew_id AND h.statut = 'publie'
        WHERE p.id = ?
    ");
    $stmt->execute([(int)$_GET['id']]);
    $detail = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

    if ($detail) {
        $stmt = $pdo->prepare('SELECT c.id, c.username FROM parties_inscriptions i JOIN comptes c ON c.id = i.compte_id
                               WHERE i.partie_id = ? ORDER BY i.created_at');
        $stmt->execute([$detail['id']]);
        $joueurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $joueursIds = array_map('intval', array_column($joueurs, 'id'));
    } else {
        http_response_code(404);
    }
}

// ---------- Liste ----------
$format = isset($_GET['format'], $formats[$_GET['format']]) ? $_GET['format'] : '';
$niveau = isset($_GET['niveau'], $niveaux[$_GET['niveau']]) ? $_GET['niveau'] : '';
$q      = trim($_GET['q'] ?? '');
$mes    = isset($_GET['mes']) && $compteId;

$where  = [];
$params = [];
if ($mes) {
    // Mes parties : celles où je suis MJ ou inscrit, passées comprises
    $where[] = '(p.mj_id = :moi OR EXISTS (SELECT 1 FROM parties_inscriptions i WHERE i.partie_id = p.id AND i.compte_id = :moi))';
    $params[':moi'] = $compteId;
    $ordre = 'p.debut DESC';
} else {
    $where[] = "p.statut = 'ouverte'";
    $where[] = 'p.debut > :maintenant';
    $params[':maintenant'] = $maintenant;
    $ordre = 'p.debut ASC';
}
if ($format !== '') { $where[] = 'p.format = :format'; $params[':format'] = $format; }
if ($niveau !== '') { $where[] = 'p.niveau = :niveau'; $params[':niveau'] = $niveau; }
if ($q !== '')      { $where[] = '(p.titre LIKE :q OR p.jeu LIKE :q OR p.description LIKE :q)'; $params[':q'] = "%$q%"; }

$stmt = $pdo->prepare("
    SELECT p.*, c.username AS mj,
           (SELECT COUNT(*) FROM parties_inscriptions i WHERE i.partie_id = p.id) AS inscrits
    FROM parties p
    JOIN comptes c ON c.id = p.mj_id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY $ordre
");
$stmt->execute($params);
$parties = $stmt->fetchAll(PDO::FETCH_ASSOC);

function lienFiltre(array $changes) {
    $p = array_filter(array_merge($_GET, $changes), fn($v) => $v !== '' && $v !== null);
    unset($p['id']);
    return '?' . http_build_query($p);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $detail ? e($detail['titre']) . ' – Parties' : 'Parties – Guilde des Rôlistes' ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="seance_fond">

    <?php include __DIR__ . '/../include/header.php'; ?>

<?php if (isset($_GET['id'])): ?>

    <section class="bodysection">
        <a class="cellier-retour" href="/seances.php"><i class="fa-solid fa-arrow-left"></i> Toutes les parties</a>

        <?php if ($message): ?><p class="cellier-ok"><?= e($message) ?></p><?php endif; ?>
        <?php if ($erreur): ?><ul class="cellier-erreurs"><li><?= e($erreur) ?></li></ul><?php endif; ?>

        <?php if (!$detail): ?>
            <div class="cellier-vide">
                <i class="fa-solid fa-ghost"></i>
                <p>Cette partie n'existe pas.</p>
            </div>
        <?php else:
            $placesRestantes = max(0, (int)$detail['places'] - (int)$detail['inscrits']);
            $passee   = $detail['debut'] <= $maintenant;
            $annulee  = $detail['statut'] === 'annulee';
            $estMj    = $compteId && $compteId === (int)$detail['mj_id'];
            $inscrit  = $compteId && in_array($compteId, $joueursIds, true);
        ?>
            <article class="cellier-fiche">
                <div class="cellier-fiche-contenu">
                    <div class="cellier-badges">
                        <span class="cellier-badge badge-format"><i class="fa-solid <?= $formats[$detail['format']]['icon'] ?>"></i> <?= e($formats[$detail['format']]['label']) ?></span>
                        <span class="cellier-badge badge-niveau"><?= e($niveaux[$detail['niveau']]) ?></span>
                        <?php if ($annulee): ?><span class="cellier-badge badge-annulee">Annulée</span><?php endif; ?>
                        <?php if ($passee && !$annulee): ?><span class="cellier-badge badge-passee">Terminée</span><?php endif; ?>
                    </div>
                    <h1><?= e($detail['titre']) ?></h1>

                    <ul class="partie-infos">
                        <li><i class="fa-solid fa-calendar-days"></i> <?= e(ucfirst(dateLisible($detail['debut']))) ?></li>
                        <li><i class="fa-solid fa-hourglass-half"></i> <?= e(dureeLisible((int)$detail['duree_min'])) ?></li>
                        <li><i class="fa-solid fa-dice-d20"></i> <?= e($detail['jeu']) ?>
                            <?php if ($detail['homebrew_titre']): ?>
                                · univers <a href="/jeux.php?id=<?= (int)$detail['homebrew_id'] ?>"><?= e($detail['homebrew_titre']) ?></a>
                            <?php endif; ?>
                        </li>
                        <li><i class="fa-solid fa-location-dot"></i>
                            <?php if ($inscrit || $estMj || $detail['format'] === 'presentiel'): ?>
                                <?= e($detail['lieu'] ?: 'Lieu communiqué par le MJ') ?>
                            <?php else: ?>
                                Lien communiqué aux inscrits
                            <?php endif; ?>
                        </li>
                        <li><i class="fa-solid fa-hat-wizard"></i> MJ : <?= e($detail['mj']) ?></li>
                        <li><i class="fa-solid fa-coins"></i> <?= e(prixLisible((int)$detail['prix_cents'])) ?> <?= $detail['prix_cents'] > 0 ? 'par joueur' : '' ?></li>
                    </ul>

                    <p class="cellier-fiche-resume"><?= nl2br(e($detail['description'])) ?></p>

                    <div class="partie-places">
                        <div class="partie-places-barre"><span style="width: <?= round(100 * (int)$detail['inscrits'] / max(1, (int)$detail['places'])) ?>%"></span></div>
                        <p><?= (int)$detail['inscrits'] ?> / <?= (int)$detail['places'] ?> joueurs
                           <?= !$annulee && !$passee ? ($placesRestantes ? "· $placesRestantes place" . ($placesRestantes > 1 ? 's' : '') . ' restante' . ($placesRestantes > 1 ? 's' : '') : '· complet') : '' ?></p>
                        <?php if ($joueurs): ?>
                            <p class="partie-joueurs"><i class="fa-solid fa-users"></i> <?= e(implode(', ', array_column($joueurs, 'username'))) ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if (!$annulee && !$passee): ?>
                        <form method="post" class="partie-action">
                            <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
                            <input type="hidden" name="partie_id" value="<?= (int)$detail['id'] ?>">
                            <?php if (!$compteId): ?>
                                <a class="cellier-btn" href="/Connexion.php">Se connecter pour s'inscrire</a>
                            <?php elseif ($estMj): ?>
                                <button type="submit" name="action" value="annuler"
                                        onclick="return confirm('Annuler cette partie pour tous les joueurs ?');">
                                    <i class="fa-solid fa-ban"></i> Annuler ma partie
                                </button>
                            <?php elseif ($inscrit): ?>
                                <button type="submit" name="action" value="desinscrire">
                                    <i class="fa-solid fa-user-minus"></i> Me désinscrire
                                </button>
                            <?php elseif ($placesRestantes > 0): ?>
                                <button type="submit" name="action" value="inscrire" class="partie-inscrire">
                                    <i class="fa-solid fa-user-plus"></i> M'inscrire
                                </button>
                            <?php else: ?>
                                <p>Cette partie est complète.</p>
                            <?php endif; ?>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endif; ?>
    </section>

<?php else: ?>

    <section class="bodysection">
        <a class="scroll-down" href="#parties">Scroll <i class="fa-solid fa-arrow-down"></i></a>
        <div class="seances">
            <h1 class="seance_titre">Les Parties</h1>
            <div class="jeux_premiere_page">
                <p>L'âme d'un aventurier s'est emparée de vous ? Les Maîtres du Jeu de la Guilde vous ouvrent leurs tables : contrées fantastiques, planètes futuristes ou apocalypse zombie, en présentiel ou en ligne.
                Choisissez votre aventure, réservez votre place, et laissez-vous narrer vos exploits. Vous préférez être de l'autre côté de l'écran ? Proposez votre propre partie !</p>
                <a class="cellier-btn" href="/creer_partie.php"><i class="fa-solid fa-hat-wizard"></i> Proposer une partie</a>
            </div>
        </div>
    </section>

    <section class="bodysection" id="parties">
        <h1 class="jeu_titre"><?= $mes ? 'Mes parties' : 'Prochaines parties' ?></h1>

        <form class="cellier-filtres" method="get" action="#parties">
            <div class="cellier-types">
                <a href="<?= e(lienFiltre(['format' => ''])) ?>#parties" class="<?= $format === '' ? 'actif' : '' ?>">Toutes</a>
                <?php foreach ($formats as $cle => $f): ?>
                    <a href="<?= e(lienFiltre(['format' => $cle])) ?>#parties" class="<?= $format === $cle ? 'actif' : '' ?>">
                        <i class="fa-solid <?= $f['icon'] ?>"></i> <?= e($f['label']) ?>
                    </a>
                <?php endforeach; ?>
                <?php if ($compteId): ?>
                    <a href="<?= e(lienFiltre(['mes' => $mes ? '' : '1'])) ?>#parties" class="<?= $mes ? 'actif' : '' ?>">
                        <i class="fa-solid fa-user"></i> Mes parties
                    </a>
                <?php endif; ?>
            </div>
            <div class="cellier-recherche">
                <?php if ($format !== ''): ?><input type="hidden" name="format" value="<?= e($format) ?>"><?php endif; ?>
                <?php if ($mes): ?><input type="hidden" name="mes" value="1"><?php endif; ?>
                <input type="search" name="q" placeholder="Rechercher un jeu, un titre…" value="<?= e($q) ?>">
                <select name="niveau">
                    <option value="">Tous les niveaux</option>
                    <?php foreach ($niveaux as $cle => $label): ?>
                        <option value="<?= $cle ?>" <?= $niveau === $cle ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>

        <?php if (!$parties): ?>
            <div class="cellier-vide">
                <i class="fa-solid fa-dice"></i>
                <p><?= $mes ? 'Vous n\'avez encore aucune partie.' : 'Aucune partie prévue pour le moment… Et si vous en proposiez une ?' ?></p>
                <a class="cellier-btn" href="/creer_partie.php">Proposer une partie</a>
            </div>
        <?php else: ?>
            <div class="parties-liste">
                <?php foreach ($parties as $p):
                    $t = strtotime($p['debut']);
                    $restantes = max(0, (int)$p['places'] - (int)$p['inscrits']);
                ?>
                    <a class="partie-carte <?= $p['statut'] === 'annulee' || $p['debut'] <= $maintenant ? 'terminee' : '' ?>" href="?id=<?= (int)$p['id'] ?>">
                        <div class="partie-date">
                            <span class="partie-jour"><?= date('d', $t) ?></span>
                            <span class="partie-mois"><?= $moisCourts[(int)date('n', $t)] ?></span>
                            <span class="partie-heure"><?= date('G\hi', $t) ?></span>
                        </div>
                        <div class="partie-contenu">
                            <h2><?= e($p['titre']) ?></h2>
                            <p class="partie-sous-titre">
                                <i class="fa-solid fa-dice-d20"></i> <?= e($p['jeu']) ?> ·
                                <i class="fa-solid <?= $formats[$p['format']]['icon'] ?>"></i> <?= e($formats[$p['format']]['label']) ?> ·
                                <i class="fa-solid fa-hourglass-half"></i> <?= e(dureeLisible((int)$p['duree_min'])) ?> ·
                                MJ <?= e($p['mj']) ?>
                            </p>
                            <p><?= e(mb_strimwidth($p['description'], 0, 160, '…')) ?></p>
                        </div>
                        <div class="partie-cote">
                            <span class="partie-prix"><?= e(prixLisible((int)$p['prix_cents'])) ?></span>
                            <?php if ($p['statut'] === 'annulee'): ?>
                                <span class="partie-dispo complet">Annulée</span>
                            <?php elseif ($p['debut'] <= $maintenant): ?>
                                <span class="partie-dispo complet">Terminée</span>
                            <?php else: ?>
                                <span class="partie-dispo <?= $restantes ? '' : 'complet' ?>"><?= $restantes ? $restantes . ' place' . ($restantes > 1 ? 's' : '') : 'Complet' ?></span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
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

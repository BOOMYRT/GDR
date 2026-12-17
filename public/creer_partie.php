<?php
// ---------------------------------------------------------------
// Parties : un MJ propose une nouvelle partie
// ---------------------------------------------------------------
require_once __DIR__ . '/../dev/db.php'; // ouvre aussi la session

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$compteId = compteConnecte();
$niveaux  = ['debutant' => 'Débutants bienvenus', 'tous' => 'Tous niveaux', 'confirme' => 'Joueurs confirmés'];

// Créations publiées du Cellier, pour lier un univers à la partie
$homebrews = $pdo->query("SELECT id, titre FROM homebrews WHERE statut = 'publie' ORDER BY titre")->fetchAll(PDO::FETCH_ASSOC);
$homebrewIds = array_map('intval', array_column($homebrews, 'id'));

$v = ['titre' => '', 'description' => '', 'jeu' => '', 'homebrew_id' => '', 'format' => 'presentiel', 'lieu' => '',
      'niveau' => 'tous', 'date' => '', 'heure' => '14:30', 'duree' => '240', 'places' => '4', 'prix' => '0'];
$erreurs = [];

if ($compteId && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) { $v[$k] = trim($_POST[$k] ?? ''); }

    if (!hash_equals(jetonCsrf(), $_POST['csrf'] ?? ''))                   { $erreurs[] = 'Session expirée, merci de réessayer.'; }
    if (mb_strlen($v['titre']) < 3 || mb_strlen($v['titre']) > 120)       { $erreurs[] = 'Le titre doit faire entre 3 et 120 caractères.'; }
    if (mb_strlen($v['description']) < 20)                                 { $erreurs[] = 'Décrivez votre partie en quelques phrases (20 caractères minimum).'; }
    if ($v['jeu'] === '' || mb_strlen($v['jeu']) > 100)                    { $erreurs[] = 'Indiquez le jeu ou le système utilisé.'; }
    if ($v['homebrew_id'] !== '' && !in_array((int)$v['homebrew_id'], $homebrewIds, true)) { $erreurs[] = 'Création du Cellier inconnue.'; }
    if (!in_array($v['format'], ['presentiel', 'en_ligne'], true))         { $erreurs[] = 'Choisissez un format.'; }
    if ($v['format'] === 'presentiel' && $v['lieu'] === '')                { $erreurs[] = 'Indiquez le lieu de la partie.'; }
    if (!isset($niveaux[$v['niveau']]))                                    { $erreurs[] = 'Choisissez un niveau.'; }

    $debut = DateTime::createFromFormat('Y-m-d H:i', $v['date'] . ' ' . $v['heure']);
    if (!$debut)                                                           { $erreurs[] = 'Date ou heure invalide.'; }
    elseif ($debut <= new DateTime('+1 hour'))                             { $erreurs[] = 'La partie doit commencer dans plus d\'une heure.'; }
    elseif ($debut > new DateTime('+1 year'))                              { $erreurs[] = 'La partie doit avoir lieu dans l\'année.'; }

    $duree  = (int)$v['duree'];
    $places = (int)$v['places'];
    $prix   = (int)round((float)str_replace(',', '.', $v['prix']) * 100);
    if ($duree < 30 || $duree > 720)   { $erreurs[] = 'La durée doit être comprise entre 30 minutes et 12 heures.'; }
    if ($places < 1 || $places > 12)   { $erreurs[] = 'Le nombre de places doit être compris entre 1 et 12.'; }
    if ($prix < 0 || $prix > 20000)    { $erreurs[] = 'Le prix doit être compris entre 0 et 200 €.'; }

    if (!$erreurs) {
        $pdo->prepare('INSERT INTO parties
            (mj_id, titre, description, jeu, homebrew_id, format, lieu, niveau, debut, duree_min, places, prix_cents)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$compteId, $v['titre'], $v['description'], $v['jeu'], $v['homebrew_id'] ?: null,
                       $v['format'], $v['lieu'] ?: null, $v['niveau'], $debut->format('Y-m-d H:i:00'),
                       $duree, $places, $prix]);
        header('Location: /seances.php?id=' . $pdo->lastInsertId());
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposer une partie – Guilde des Rôlistes</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="seance_fond">

    <?php include __DIR__ . '/../include/header.php'; ?>

    <section class="bodysection">
        <a class="cellier-retour" href="/seances.php"><i class="fa-solid fa-arrow-left"></i> Retour aux parties</a>

        <div class="cellier-depot">
            <h1><i class="fa-solid fa-hat-wizard"></i> Proposer une partie</h1>

            <?php if (!$compteId): ?>
                <p>Connectez-vous pour proposer une partie en tant que Maître du Jeu.</p>
                <a class="cellier-btn" href="/Connexion.php">Se connecter</a>
            <?php else: ?>
                <p>Vous menez la table : présentez votre aventure, fixez la date et le nombre de joueurs.</p>

                <?php if ($erreurs): ?>
                    <ul class="cellier-erreurs"><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
                <?php endif; ?>

                <form method="post" class="cellier-form">
                    <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">

                    <label for="titre">Titre de la partie *</label>
                    <input type="text" id="titre" name="titre" maxlength="120" required value="<?= e($v['titre']) ?>">

                    <label for="description">Description * <small>(ambiance, pitch, ce que les joueurs doivent savoir)</small></label>
                    <textarea id="description" name="description" rows="6" required><?= e($v['description']) ?></textarea>

                    <label for="jeu">Jeu / système *</label>
                    <input type="text" id="jeu" name="jeu" maxlength="100" required placeholder="ex. Donjons et Dragons 5e" value="<?= e($v['jeu']) ?>">

                    <label for="homebrew_id">Création du Cellier utilisée <small>(facultatif)</small></label>
                    <select id="homebrew_id" name="homebrew_id">
                        <option value="">Aucune</option>
                        <?php foreach ($homebrews as $h): ?>
                            <option value="<?= (int)$h['id'] ?>" <?= (string)$h['id'] === $v['homebrew_id'] ? 'selected' : '' ?>><?= e($h['titre']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <fieldset>
                        <legend>Format *</legend>
                        <div class="cellier-choix-type">
                            <label><input type="radio" name="format" value="presentiel" <?= $v['format'] === 'presentiel' ? 'checked' : '' ?>><span><i class="fa-solid fa-dungeon"></i> Présentiel</span></label>
                            <label><input type="radio" name="format" value="en_ligne" <?= $v['format'] === 'en_ligne' ? 'checked' : '' ?>><span><i class="fa-solid fa-headset"></i> En ligne</span></label>
                        </div>
                    </fieldset>

                    <label for="lieu">Lieu ou plateforme <small>(adresse en présentiel ; Discord, Roll20… en ligne, visible seulement par les inscrits)</small></label>
                    <input type="text" id="lieu" name="lieu" maxlength="200" value="<?= e($v['lieu']) ?>">

                    <fieldset>
                        <legend>Niveau des joueurs *</legend>
                        <div class="cellier-choix-type">
                            <?php foreach ($niveaux as $cle => $label): ?>
                                <label><input type="radio" name="niveau" value="<?= $cle ?>" <?= $v['niveau'] === $cle ? 'checked' : '' ?>><span><?= e($label) ?></span></label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <div class="partie-form-ligne">
                        <div>
                            <label for="date">Date *</label>
                            <input type="date" id="date" name="date" required min="<?= date('Y-m-d') ?>" value="<?= e($v['date']) ?>">
                        </div>
                        <div>
                            <label for="heure">Heure *</label>
                            <input type="time" id="heure" name="heure" required value="<?= e($v['heure']) ?>">
                        </div>
                        <div>
                            <label for="duree">Durée *</label>
                            <select id="duree" name="duree">
                                <?php foreach ([60, 120, 180, 240, 300, 360, 480] as $d): ?>
                                    <option value="<?= $d ?>" <?= (string)$d === $v['duree'] ? 'selected' : '' ?>><?= e(dureeLisible($d)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="partie-form-ligne">
                        <div>
                            <label for="places">Places joueurs *</label>
                            <input type="number" id="places" name="places" min="1" max="12" required value="<?= e($v['places']) ?>">
                        </div>
                        <div>
                            <label for="prix">Prix par joueur (€) <small>(0 = gratuit)</small></label>
                            <input type="number" id="prix" name="prix" min="0" max="200" step="0.5" value="<?= e($v['prix']) ?>">
                        </div>
                    </div>

                    <button type="submit"><i class="fa-solid fa-scroll"></i> Publier la partie</button>
                </form>
            <?php endif; ?>
        </div>
    </section>

</body>
</html>

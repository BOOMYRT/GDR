<?php
// ---------------------------------------------------------------
// Le Cellier : dépôt d'une création homebrew
// ---------------------------------------------------------------
require_once __DIR__ . '/../dev/db.php'; // ouvre aussi la session

$enLocal = enLocal();
$userId  = compteConnecte();

$types = [
    'univers' => 'Univers',
    'systeme' => 'Système complet',
    'regles'  => 'Règles alternatives',
];

const IMAGE_MAX   = 3 * 1024 * 1024;   // 3 Mo
const FICHIER_MAX = 20 * 1024 * 1024;  // 20 Mo
$dossierUpload = __DIR__ . '/uploads/homebrews/'; // public/uploads/homebrews/ (sur le disque)
$urlUpload     = '/uploads/homebrews/';           // même dossier, vu depuis le navigateur

jetonCsrf();

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Enregistre un fichier envoyé et renvoie son chemin, ou null
function enregistrerUpload(string $champ, array $typesMime, int $max, string $dossier, string $url, array &$erreurs, string $nom): ?string {
    if (empty($_FILES[$champ]) || $_FILES[$champ]['error'] === UPLOAD_ERR_NO_FILE) { return null; }
    $f = $_FILES[$champ];
    if ($f['error'] !== UPLOAD_ERR_OK) { $erreurs[] = "L'envoi du fichier « $nom » a échoué."; return null; }
    if ($f['size'] > $max) { $erreurs[] = "Le fichier « $nom » est trop lourd (max " . ($max / 1024 / 1024) . " Mo)."; return null; }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($typesMime[$mime])) { $erreurs[] = "Format non accepté pour « $nom »."; return null; }
    if (!is_dir($dossier)) { mkdir($dossier, 0775, true); }
    $fichier = bin2hex(random_bytes(8)) . '.' . $typesMime[$mime];
    if (!move_uploaded_file($f['tmp_name'], $dossier . $fichier)) { $erreurs[] = "Impossible d'enregistrer « $nom »."; return null; }
    return $url . $fichier; // chemin web enregistré en base
}

$erreurs = [];
$succes  = false;
$v = ['titre' => '', 'jeu_base' => '', 'resume' => '', 'contenu' => ''];
$cats = []; // catégories cochées

if ($userId && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $erreurs[] = 'Session expirée, merci de réessayer.';
    }
    foreach ($v as $k => $_) { $v[$k] = trim($_POST[$k] ?? ''); }
    $cats = array_values(array_intersect(array_keys($types), (array)($_POST['categories'] ?? [])));
    $univers   = in_array('univers', $cats, true) ? 1 : 0;
    $mecanique = in_array('systeme', $cats, true) ? 'systeme' : (in_array('regles', $cats, true) ? 'regles' : null);

    if (mb_strlen($v['titre']) < 3 || mb_strlen($v['titre']) > 150) { $erreurs[] = 'Le titre doit faire entre 3 et 150 caractères.'; }
    if (!$cats)                                                        { $erreurs[] = 'Choisissez au moins une catégorie.'; }
    if (in_array('systeme', $cats, true) && in_array('regles', $cats, true)) { $erreurs[] = 'Une création ne peut pas être à la fois un système complet et des règles alternatives.'; }
    if ($mecanique === 'regles' && $v['jeu_base'] === '')              { $erreurs[] = 'Indiquez le jeu concerné par vos règles alternatives.'; }
    if (mb_strlen($v['resume']) < 20 || mb_strlen($v['resume']) > 500) { $erreurs[] = 'Le résumé doit faire entre 20 et 500 caractères.'; }
    if (mb_strlen($v['jeu_base']) > 100)                               { $erreurs[] = 'Le nom du jeu est trop long.'; }

    $image = $fichier = null;
    if (!$erreurs) {
        $image   = enregistrerUpload('image',   ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'], IMAGE_MAX, $dossierUpload, $urlUpload, $erreurs, 'image');
        $fichier = enregistrerUpload('fichier', ['application/pdf' => 'pdf'], FICHIER_MAX, $dossierUpload, $urlUpload, $erreurs, 'document');
    }

    if (!$erreurs) {
        // En local, publication directe pour voir le résultat ; en ligne, passage par la modération
        $statut = $enLocal ? 'publie' : 'en_attente';
        $stmt = $pdo->prepare('INSERT INTO homebrews
            (auteur_id, titre, univers, mecanique, jeu_base, resume, contenu, image, fichier, statut)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $userId, $v['titre'], $univers, $mecanique, $v['jeu_base'] ?: null,
            $v['resume'], $v['contenu'] ?: null, $image, $fichier, $statut,
        ]);
        $nouvelId = (int)$pdo->lastInsertId();
        $succes = true;
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    } else {
        // Nettoie les fichiers déjà envoyés si le reste a échoué
        foreach ([$image, $fichier] as $f) { if ($f && is_file(__DIR__ . $f)) { unlink(__DIR__ . $f); } }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déposer une création – Le Cellier</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="jeux_fond">

    <?php include __DIR__ . '/../include/header.php'; ?>

    <section class="bodysection">
        <a class="cellier-retour" href="/jeux.php"><i class="fa-solid fa-arrow-left"></i> Retour au Cellier</a>

        <div class="cellier-depot">
            <h1>Déposer une création</h1>

            <?php if (!$userId): ?>
                <p>Seuls les membres de la Guilde peuvent déposer leurs créations au Cellier.</p>
                <a class="cellier-btn" href="/Connexion.php">Se connecter</a>

            <?php elseif ($succes): ?>
                <div class="cellier-succes">
                    <i class="fa-solid fa-scroll"></i>
                    <?php if ($statut === 'publie'): ?>
                        <p>Votre création a été rangée sur les étagères du Cellier !</p>
                        <a class="cellier-btn" href="/jeux.php?id=<?= $nouvelId ?>">Voir ma création</a>
                    <?php else: ?>
                        <p>Merci, aventurier ! Votre création a bien été reçue. Elle apparaîtra au Cellier dès qu'un membre de la Guilde l'aura relue.</p>
                        <a class="cellier-btn" href="/jeux.php">Retour au Cellier</a>
                    <?php endif; ?>
                </div>

            <?php else: ?>
                <?php if ($enLocal && empty($_SESSION['user_id'])): ?>
                    <p class="cellier-info"><i class="fa-solid fa-flask"></i> Mode local : dépôt au nom de l'utilisateur de test, publication immédiate.</p>
                <?php endif; ?>

                <p>Un univers, des règles maison, un système entier ? Partagez-le avec la communauté.</p>

                <?php if ($erreurs): ?>
                    <ul class="cellier-erreurs">
                        <?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data" class="cellier-form">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">

                    <label for="titre">Titre *</label>
                    <input type="text" id="titre" name="titre" maxlength="150" required value="<?= e($v['titre']) ?>">

                    <fieldset>
                        <legend>Catégories * <small>(un univers peut aussi être un système complet ou des règles alternatives)</small></legend>
                        <div class="cellier-choix-type">
                            <?php foreach ($types as $cle => $label): ?>
                                <label>
                                    <input type="checkbox" name="categories[]" value="<?= $cle ?>" <?= in_array($cle, $cats, true) ? 'checked' : '' ?>>
                                    <span><?= e($label) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <label for="jeu_base">Jeu de base <small>(ex. Donjons et Dragons 5e, laisser vide pour un système complet)</small></label>
                    <input type="text" id="jeu_base" name="jeu_base" maxlength="100" value="<?= e($v['jeu_base']) ?>">

                    <label for="resume">Résumé * <small>(affiché sur la carte, 500 caractères max)</small></label>
                    <textarea id="resume" name="resume" maxlength="500" rows="4" required><?= e($v['resume']) ?></textarea>

                    <label for="contenu">Description détaillée <small>(univers, règles, inspirations…)</small></label>
                    <textarea id="contenu" name="contenu" rows="10"><?= e($v['contenu']) ?></textarea>

                    <label for="image">Image de couverture <small>(JPG, PNG ou WebP, 3 Mo max)</small></label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">

                    <label for="fichier">Document à télécharger <small>(PDF, 20 Mo max)</small></label>
                    <input type="file" id="fichier" name="fichier" accept="application/pdf">

                    <button type="submit"><i class="fa-solid fa-feather-pointed"></i> Déposer au Cellier</button>
                </form>
                <script>
                    // Système complet et Règles alternatives s'excluent : cocher l'un décoche l'autre
                    document.querySelectorAll('input[name="categories[]"]').forEach(function (cb) {
                        cb.addEventListener('change', function () {
                            if (!cb.checked || cb.value === 'univers') return;
                            var autre = cb.value === 'systeme' ? 'regles' : 'systeme';
                            document.querySelector('input[name="categories[]"][value="' + autre + '"]').checked = false;
                        });
                    });
                </script>
            <?php endif; ?>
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

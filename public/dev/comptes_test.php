<?php
// ---------------------------------------------------------------
// Comptes de test : LOCAL UNIQUEMENT (public/dev/comptes_test.php)
// Créer des comptes dans la base SQLite et se connecter avec,
// sans passer par public/Inscription.php / Connexion.php (MySQL).
// Sur le serveur en ligne, cette page renvoie une 404.
// ---------------------------------------------------------------
require_once __DIR__ . '/../../dev/db.php'; // ouvre aussi la session

if (!enLocal()) {
    http_response_code(404);
    exit('Page introuvable.');
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Remplit la session exactement comme public/Connexion.php
function connecter(array $compte) {
    session_regenerate_id(true);
    $_SESSION['user_id']           = (int)$compte['id'];
    $_SESSION['nom_complet']       = $compte['nom_complet'];
    $_SESSION['username']          = $compte['username'];
    $_SESSION['email']             = $compte['email'];
    $_SESSION['role']              = $compte['role'];
    $_SESSION['connexion_success'] = true;
}

$erreurs = [];
$message = '';
$v = ['nom_complet' => '', 'username' => '', 'email' => '', 'role' => 'membre'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals(jetonCsrf(), $_POST['csrf'] ?? '')) {
        $erreurs[] = 'Session expirée, réessayez.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'creer') {
            foreach ($v as $k => $_) { $v[$k] = trim($_POST[$k] ?? ''); }
            $mdp = $_POST['password'] ?? '';
            if ($v['nom_complet'] === '')                         { $erreurs[] = 'Nom complet requis.'; }
            if (!preg_match('/^[\w.-]{3,30}$/u', $v['username'])) { $erreurs[] = "Nom d'utilisateur : 3 à 30 caractères (lettres, chiffres, . - _)."; }
            if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL))  { $erreurs[] = 'E-mail invalide.'; }
            if (strlen($mdp) < 4)                                 { $erreurs[] = 'Mot de passe : 4 caractères minimum.'; }
            if (!in_array($v['role'], ['membre', 'admin'], true)) { $v['role'] = 'membre'; }

            if (!$erreurs) {
                $stmt = $pdo->prepare('SELECT COUNT(*) FROM comptes WHERE username = ? OR email = ?');
                $stmt->execute([$v['username'], $v['email']]);
                if ($stmt->fetchColumn() > 0) { $erreurs[] = "Ce nom d'utilisateur ou cet e-mail existe déjà."; }
            }

            if (!$erreurs) {
                $pdo->prepare('INSERT INTO comptes (nom_complet, username, email, password_hash, role) VALUES (?, ?, ?, ?, ?)')
                    ->execute([$v['nom_complet'], $v['username'], $v['email'], password_hash($mdp, PASSWORD_DEFAULT), $v['role']]);
                $stmt = $pdo->prepare('SELECT * FROM comptes WHERE id = ?');
                $stmt->execute([$pdo->lastInsertId()]);
                connecter($stmt->fetch(PDO::FETCH_ASSOC));
                $message = 'Compte « ' . $v['username'] . ' » créé, vous êtes connecté avec.';
                $v = ['nom_complet' => '', 'username' => '', 'email' => '', 'role' => 'membre'];
            }
        }

        if ($action === 'connecter') {
            $stmt = $pdo->prepare('SELECT * FROM comptes WHERE id = ?');
            $stmt->execute([(int)($_POST['id'] ?? 0)]);
            if ($compte = $stmt->fetch(PDO::FETCH_ASSOC)) {
                connecter($compte);
                $message = 'Connecté en tant que « ' . $compte['username'] . ' ».';
            }
        }

        if ($action === 'deconnecter') {
            foreach (['user_id', 'nom_complet', 'username', 'email', 'role', 'connexion_success'] as $k) { unset($_SESSION[$k]); }
            session_regenerate_id(true);
            $message = 'Déconnecté : retour au compte de test par défaut (n°1).';
        }
    }
}

$comptes = $pdo->query('
    SELECT c.id, c.nom_complet, c.username, c.email, c.role,
           (SELECT COUNT(*) FROM homebrews h WHERE h.auteur_id = c.id) AS nb_creations
    FROM comptes c ORDER BY c.id
')->fetchAll(PDO::FETCH_ASSOC);
$actuel = compteConnecte();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comptes de test – local</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="jeux_fond">

    <?php include __DIR__ . '/../../include/header.php'; ?>

    <section class="bodysection">
        <a class="cellier-retour" href="/jeux.php"><i class="fa-solid fa-arrow-left"></i> Aller au Cellier</a>

        <div class="cellier-depot">
            <h1><i class="fa-solid fa-flask"></i> Comptes de test</h1>
            <p class="cellier-info">Page disponible uniquement en local. Les comptes sont créés dans gdr.sqlite, pas dans la vraie base.</p>

            <?php if ($message): ?><p class="cellier-ok"><?= e($message) ?></p><?php endif; ?>
            <?php if ($erreurs): ?>
                <ul class="cellier-erreurs"><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            <?php endif; ?>

            <h2>Comptes existants</h2>
            <table class="comptes-test">
                <tr><th>#</th><th>Utilisateur</th><th>E-mail</th><th>Rôle</th><th>Créations</th><th></th></tr>
                <?php foreach ($comptes as $c): ?>
                    <tr class="<?= $actuel === (int)$c['id'] ? 'actuel' : '' ?>">
                        <td><?= (int)$c['id'] ?></td>
                        <td><?= e($c['username']) ?><br><small><?= e($c['nom_complet']) ?></small></td>
                        <td><?= e($c['email']) ?></td>
                        <td><?= e($c['role']) ?></td>
                        <td><?= (int)$c['nb_creations'] ?></td>
                        <td>
                            <?php if ($actuel === (int)$c['id']): ?>
                                <strong>Connecté</strong>
                            <?php else: ?>
                                <form method="post">
                                    <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
                                    <input type="hidden" name="action" value="connecter">
                                    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                    <button type="submit">Utiliser</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <?php if (!empty($_SESSION['user_id'])): ?>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
                    <input type="hidden" name="action" value="deconnecter">
                    <button type="submit">Se déconnecter</button>
                </form>
            <?php endif; ?>

            <h2>Créer un compte</h2>
            <form method="post" class="cellier-form">
                <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
                <input type="hidden" name="action" value="creer">

                <label for="nom_complet">Nom complet</label>
                <input type="text" id="nom_complet" name="nom_complet" required value="<?= e($v['nom_complet']) ?>">

                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required value="<?= e($v['username']) ?>">

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required value="<?= e($v['email']) ?>">

                <label for="password">Mot de passe</label>
                <input type="text" id="password" name="password" required value="test1234">

                <fieldset>
                    <legend>Rôle</legend>
                    <div class="cellier-choix-type">
                        <label><input type="radio" name="role" value="membre" <?= $v['role'] !== 'admin' ? 'checked' : '' ?>><span>Membre</span></label>
                        <label><input type="radio" name="role" value="admin" <?= $v['role'] === 'admin' ? 'checked' : '' ?>><span>Admin</span></label>
                    </div>
                </fieldset>

                <button type="submit"><i class="fa-solid fa-user-plus"></i> Créer et se connecter</button>
            </form>
        </div>
    </section>

</body>
</html>

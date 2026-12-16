<?php
// ---------------------------------------------------------------
// Le Cellier : like / unlike d'une création (appelé en JavaScript)
// Réponse JSON : { ok, like, total } ou { ok: false, message }
// ---------------------------------------------------------------
require_once __DIR__ . '/../dev/db.php'; // ouvre aussi la session

header('Content-Type: application/json; charset=utf-8');

function repondre(int $code, array $donnees) {
    http_response_code($code);
    echo json_encode($donnees);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    repondre(405, ['ok' => false, 'message' => 'Méthode non autorisée.']);
}

$compteId = compteConnecte();
if (!$compteId) {
    repondre(401, ['ok' => false, 'message' => 'Connectez-vous pour aimer une création.']);
}

if (!hash_equals(jetonCsrf(), $_POST['csrf'] ?? '')) {
    repondre(403, ['ok' => false, 'message' => 'Session expirée, rechargez la page.']);
}

$homebrewId = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT auteur_id FROM homebrews WHERE id = ? AND statut = 'publie'");
$stmt->execute([$homebrewId]);
$auteurId = $stmt->fetchColumn();

if ($auteurId === false) {
    repondre(404, ['ok' => false, 'message' => 'Création introuvable.']);
}
if ((int)$auteurId === $compteId) {
    repondre(403, ['ok' => false, 'message' => 'Vous ne pouvez pas aimer votre propre création.']);
}

$pdo->beginTransaction();

// Bascule : supprime le like s'il existe, sinon l'ajoute
$del = $pdo->prepare('DELETE FROM homebrew_likes WHERE compte_id = ? AND homebrew_id = ?');
$del->execute([$compteId, $homebrewId]);
$like = $del->rowCount() === 0;
if ($like) {
    $pdo->prepare('INSERT INTO homebrew_likes (compte_id, homebrew_id) VALUES (?, ?)')
        ->execute([$compteId, $homebrewId]);
}

// Compteur recalculé (toujours juste, même en cas de clics simultanés)
$pdo->prepare('UPDATE homebrews SET likes = (SELECT COUNT(*) FROM homebrew_likes WHERE homebrew_id = ?) WHERE id = ?')
    ->execute([$homebrewId, $homebrewId]);
$stmt = $pdo->prepare('SELECT likes FROM homebrews WHERE id = ?');
$stmt->execute([$homebrewId]);
$total = (int)$stmt->fetchColumn();

$pdo->commit();

repondre(200, ['ok' => true, 'like' => $like, 'total' => $total]);

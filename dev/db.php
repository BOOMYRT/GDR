<?php
// ---------------------------------------------------------------
// Connexion BDD locale (SQLite) pour le développement
// Crée automatiquement gdr.sqlite + les tables + des exemples
// au premier lancement. Pour repartir de zéro : supprimer gdr.sqlite
// ---------------------------------------------------------------
// Base stockée hors de public/ (jamais téléchargeable)
$dossierData = __DIR__ . '/../data';
if (!is_dir($dossierData)) { mkdir($dossierData, 0775, true); }
$dbFile = $dossierData . '/gdr.sqlite';

// Version de la structure : à augmenter à chaque changement de tables.
// Si gdr.sqlite est d'une ancienne version, il est recréé automatiquement.
const VERSION_SCHEMA = 6;

if (file_exists($dbFile)) {
    $version = (int)(new PDO('sqlite:' . $dbFile))->query('PRAGMA user_version')->fetchColumn();
    if ($version !== VERSION_SCHEMA) { unlink($dbFile); }
}
$premiereFois = !file_exists($dbFile);

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA foreign_keys = ON');
} catch (PDOException $e) {
    die('Connexion BDD impossible : ' . $e->getMessage());
}

if ($premiereFois) {
    $pdo->exec("
        -- Même structure que la table `comptes` du site (public/Connexion.php)
        CREATE TABLE comptes (
            id            INTEGER PRIMARY KEY AUTOINCREMENT,
            nom_complet   TEXT NOT NULL,
            username      TEXT NOT NULL UNIQUE,
            email         TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            role          TEXT NOT NULL DEFAULT 'membre'
        );

        CREATE TABLE homebrews (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            auteur_id  INTEGER NOT NULL REFERENCES comptes(id) ON DELETE CASCADE,
            titre      TEXT NOT NULL,
            univers    INTEGER NOT NULL DEFAULT 0 CHECK (univers IN (0, 1)),
            mecanique  TEXT CHECK (mecanique IN ('systeme', 'regles')),
            jeu_base   TEXT,
            resume     TEXT NOT NULL,
            contenu    TEXT,
            fichier    TEXT,
            image      TEXT,
            likes      INTEGER NOT NULL DEFAULT 0,
            statut     TEXT NOT NULL DEFAULT 'en_attente' CHECK (statut IN ('brouillon', 'en_attente', 'publie')),
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            CHECK (univers = 1 OR mecanique IS NOT NULL) -- au moins une catégorie
        );
        CREATE INDEX idx_hb_mecanique ON homebrews(mecanique);
        CREATE INDEX idx_hb_statut ON homebrews(statut);

        -- Un like par compte et par création
        CREATE TABLE homebrew_likes (
            compte_id   INTEGER NOT NULL REFERENCES comptes(id) ON DELETE CASCADE,
            homebrew_id INTEGER NOT NULL REFERENCES homebrews(id) ON DELETE CASCADE,
            created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (compte_id, homebrew_id)
        );

        -- Parties proposées par les MJ
        CREATE TABLE parties (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            mj_id       INTEGER NOT NULL REFERENCES comptes(id) ON DELETE CASCADE,
            titre       TEXT NOT NULL,
            description TEXT NOT NULL,
            jeu         TEXT NOT NULL,                       -- système joué (D&D 5e, COF…)
            homebrew_id INTEGER REFERENCES homebrews(id) ON DELETE SET NULL, -- création du Cellier utilisée
            format      TEXT NOT NULL CHECK (format IN ('presentiel', 'en_ligne')),
            lieu        TEXT,                                -- adresse ou plateforme (Discord, Roll20…)
            niveau      TEXT NOT NULL DEFAULT 'tous' CHECK (niveau IN ('debutant', 'tous', 'confirme')),
            debut       TEXT NOT NULL,                       -- 'AAAA-MM-JJ HH:MM:SS'
            duree_min   INTEGER NOT NULL CHECK (duree_min BETWEEN 30 AND 720),
            places      INTEGER NOT NULL CHECK (places BETWEEN 1 AND 12),
            prix_cents  INTEGER NOT NULL DEFAULT 0 CHECK (prix_cents >= 0), -- prix par joueur, en centimes
            statut      TEXT NOT NULL DEFAULT 'ouverte' CHECK (statut IN ('ouverte', 'annulee')),
            created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );
        CREATE INDEX idx_parties_debut ON parties(debut);

        -- Joueurs inscrits à une partie
        CREATE TABLE parties_inscriptions (
            partie_id  INTEGER NOT NULL REFERENCES parties(id) ON DELETE CASCADE,
            compte_id  INTEGER NOT NULL REFERENCES comptes(id) ON DELETE CASCADE,
            paiement   TEXT NOT NULL DEFAULT 'non_requis' CHECK (paiement IN ('non_requis', 'en_attente', 'paye', 'rembourse')), -- pour la monétisation
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (partie_id, compte_id)
        );
    ");

    // Utilisateurs de test (mot de passe : test1234)
    $hash = password_hash('test1234', PASSWORD_DEFAULT);
    $u = $pdo->prepare('INSERT INTO comptes (nom_complet, username, email, password_hash, role) VALUES (?, ?, ?, ?, ?)');
    foreach ([
        ['Loukas Test',  'Loukas',  'loukas@gdr.test',  'admin'],
        ['Thomas Test',  'Thomas',  'thomas@gdr.test',  'membre'],
        ['Elyndra Test', 'Elyndra', 'elyndra@gdr.test', 'membre'],
    ] as [$nom, $user, $mail, $role]) {
        $u->execute([$nom, $user, $mail, $hash, $role]);
    }

    // Créations d'exemple (images déjà présentes dans /images)
    $h = $pdo->prepare('INSERT INTO homebrews
        (auteur_id, titre, univers, mecanique, jeu_base, resume, image, likes, statut, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $exemples = [
        [1, 'Au-delà du temps', 1, null, 'Chroniques Oubliées Contemporain',
         "Incarnez un agent de la police temporelle envoyé dans le passé pour contrer des entités qui cherchent à réécrire l'histoire. Qui contrôle le temps contrôle tout.",
         '/images/au-dela_du_temps.png', 0, 'publie', '2026-11-02 18:00:00'],
        [2, 'Le Saint-Suaire', 1, null, 'Grandeur Nature',
         "Dans les Alpes savoyardes, l'escorte du Saint-Suaire est tombée dans une embuscade. Un scénario GN pour reprendre l'artéfact aux bandits.",
         '/images/Revard.png', 0, 'publie', '2026-11-10 12:30:00'],
        [1, 'Dans les Backrooms', 1, 'systeme', null,
         "Un système d'horreur léger centré sur la jauge de lucidité, pour explorer des salles sans fin peuplées d'entités impossibles.",
         '/images/Backrooms.png', 0, 'publie', '2026-11-20 21:15:00'],
        [3, 'Miryi Academy', 1, 'regles', 'Donjons et Dragons 5e',
         "À Yristil, la magie n'existe pas : les mages sont des charlatans. Vous en faites partie. Préserverez-vous le mensonge ?",
         '/images/Miryi.png', 0, 'publie', '2026-12-01 09:00:00'],
        [2, 'Prophecya Corporation', 0, 'regles', 'Chroniques Oubliées Contemporain',
         "Règles additionnelles de prophéties : chaque joueur reçoit une vision de son avenir et doit la contourner… ou l'accomplir.",
         '/images/Prophecya.png', 0, 'publie', '2026-12-05 16:45:00'],
        [3, 'Streets of Rogues', 0, 'regles', 'Chroniques Oubliées Fantasy',
         "Un module de règles « mi-jeu vidéo mi-JDR » : objectifs de mission, alarmes et fuites chaotiques pour renverser le maire voleur de chips.",
         '/images/Str_of_Rog.png', 0, 'publie', '2026-12-12 20:00:00'],
        [1, 'Brouillon non publié', 0, 'regles', 'Donjons et Dragons 5e',
         "Cette création est en attente de modération : elle ne doit pas apparaître sur la page.",
         null, 0, 'en_attente', '2026-12-15 10:00:00'],
    ];
    foreach ($exemples as $e) { $h->execute($e); }

    // Quelques likes d'exemple (jamais sur sa propre création)
    $l = $pdo->prepare('INSERT INTO homebrew_likes (compte_id, homebrew_id) VALUES (?, ?)');
    foreach ([[2, 1], [3, 1], [1, 2], [3, 2], [2, 3], [1, 4], [2, 4], [1, 5], [3, 5], [1, 6]] as $like) {
        $l->execute($like);
    }
    $pdo->exec('UPDATE homebrews SET likes = (SELECT COUNT(*) FROM homebrew_likes WHERE homebrew_id = homebrews.id)');

    // Parties d'exemple, datées par rapport à aujourd'hui
    $quand = fn(string $rel) => date('Y-m-d H:i:00', strtotime($rel));
    $p = $pdo->prepare('INSERT INTO parties
        (mj_id, titre, description, jeu, homebrew_id, format, lieu, niveau, debut, duree_min, places, prix_cents, statut)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $parties = [
        [2, 'La Taverne du Pendu', "Une initiation au jeu de rôle : une enquête dans une taverne où chacun cache quelque chose. Personnages prétirés, aucune connaissance requise.",
         'Chroniques Oubliées Fantasy', null, 'presentiel', 'Le Cellier, Aix-les-Bains', 'debutant', $quand('saturday this week 14:30'), 240, 5, 3000, 'ouverte'],
        [3, 'Les charlatans de Miryi', "Première année à la Miryi Academy. Votre magie est fausse, vos professeurs aussi. Tenez jusqu'aux examens sans vous faire démasquer.",
         'Donjons et Dragons 5e', 4, 'en_ligne', 'Discord + Foundry VTT', 'tous', $quand('+3 days 20:30'), 180, 4, 1500, 'ouverte'],
        [1, 'Niveau 0 : le couloir jaune', "One-shot d'horreur dans les Backrooms. Ambiance oppressante, mécaniques de lucidité, survie non garantie.",
         'Dans les Backrooms', 3, 'presentiel', 'Le Cellier, Aix-les-Bains', 'confirme', $quand('sunday next week 14:30'), 240, 4, 3000, 'ouverte'],
        [2, 'Prophétie express', "Un scénario court pour découvrir les règles de prophéties : un client, une vision funeste, deux heures pour la contrer.",
         'Chroniques Oubliées Contemporain', 5, 'en_ligne', 'Discord', 'tous', $quand('+10 days 19:00'), 120, 3, 0, 'ouverte'],
        [3, 'Partie annulée', "Exemple de partie annulée : elle ne doit pas apparaître dans la liste.", 'Donjons et Dragons 5e', null,
         'en_ligne', 'Discord', 'tous', $quand('+5 days 20:00'), 180, 4, 1500, 'annulee'],
        [1, 'Partie passée', "Exemple de partie terminée : visible seulement dans « Mes parties ».", 'Chroniques Oubliées Fantasy', null,
         'presentiel', 'Le Cellier, Aix-les-Bains', 'tous', $quand('-7 days 14:30'), 240, 5, 3000, 'ouverte'],
    ];
    foreach ($parties as $partie) { $p->execute($partie); }

    $i = $pdo->prepare('INSERT INTO parties_inscriptions (partie_id, compte_id) VALUES (?, ?)');
    foreach ([[1, 1], [1, 3], [2, 1], [2, 2], [3, 2], [3, 3], [6, 2], [6, 3]] as $insc) { $i->execute($insc); }

    $pdo->exec('PRAGMA user_version = ' . VERSION_SCHEMA);
}

// ---------------------------------------------------------------
// Outils communs
// ---------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function enLocal(): bool {
    return in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true);
}

// Id du compte connecté (session créée par public/Connexion.php).
// En local, on utilise le compte de test n°1 pour pouvoir tout tester sans se connecter.
function compteConnecte(): ?int {
    if (!empty($_SESSION['user_id'])) { return (int)$_SESSION['user_id']; }
    return enLocal() ? 1 : null;
}

// Prix en centimes -> « 15,00 € » ou « Gratuit »
function prixLisible(int $cents): string {
    return $cents === 0 ? 'Gratuit' : number_format($cents / 100, 2, ',', ' ') . ' €';
}

// Date SQL -> « samedi 20 décembre à 14h30 »
function dateLisible(string $sql): string {
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $mois  = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $t = strtotime($sql);
    $annee = date('Y', $t) !== date('Y') ? ' ' . date('Y', $t) : '';
    return $jours[date('w', $t)] . ' ' . date('j', $t) . ' ' . $mois[(int)date('n', $t)] . $annee . ' à ' . date('G\hi', $t);
}

// 150 -> « 2 h 30 »
function dureeLisible(int $minutes): string {
    $h = intdiv($minutes, 60); $m = $minutes % 60;
    return ($h ? $h . ' h' : '') . ($m ? ($h ? ' ' : '') . str_pad($m, 2, '0', STR_PAD_LEFT) . ($h ? '' : ' min') : '');
}

function jetonCsrf(): string {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
    return $_SESSION['csrf'];
}

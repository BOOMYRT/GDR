<?php
// ---------------------------------------------------------------
// Connexion BDD locale (SQLite) pour le développement
// Crée automatiquement gdr.sqlite + les tables + des exemples
// au premier lancement. Pour repartir de zéro : supprimer gdr.sqlite
// ---------------------------------------------------------------
$dbFile = __DIR__ . '/gdr.sqlite';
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
        CREATE TABLE utilisateurs (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            pseudo     TEXT NOT NULL UNIQUE,
            email      TEXT NOT NULL UNIQUE,
            mot_de_passe TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE homebrews (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            auteur_id  INTEGER NOT NULL REFERENCES utilisateurs(id) ON DELETE CASCADE,
            titre      TEXT NOT NULL,
            type       TEXT NOT NULL CHECK (type IN ('univers', 'regles', 'systeme')),
            jeu_base   TEXT,
            resume     TEXT NOT NULL,
            contenu    TEXT,
            fichier    TEXT,
            image      TEXT,
            likes      INTEGER NOT NULL DEFAULT 0,
            statut     TEXT NOT NULL DEFAULT 'en_attente' CHECK (statut IN ('brouillon', 'en_attente', 'publie')),
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );
        CREATE INDEX idx_hb_type   ON homebrews(type);
        CREATE INDEX idx_hb_statut ON homebrews(statut);
    ");

    // Utilisateurs de test (mot de passe : test1234)
    $hash = password_hash('test1234', PASSWORD_DEFAULT);
    $u = $pdo->prepare('INSERT INTO utilisateurs (pseudo, email, mot_de_passe) VALUES (?, ?, ?)');
    foreach ([['Loukas', 'loukas@gdr.test'], ['Thomas', 'thomas@gdr.test'], ['Elyndra', 'elyndra@gdr.test']] as [$p, $m]) {
        $u->execute([$p, $m, $hash]);
    }

    // Créations d'exemple (images déjà présentes dans /images)
    $h = $pdo->prepare('INSERT INTO homebrews
        (auteur_id, titre, type, jeu_base, resume, image, likes, statut, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $exemples = [
        [1, 'Au-delà du patron', 'univers', 'Chroniques Oubliées Contemporain',
         "Incarnez un agent de la police temporelle envoyé dans le passé pour contrer des entités qui cherchent à réécrire l'histoire. Qui contrôle le temps contrôle tout.",
         'images/au-dela_du_temps.png', 42, 'publie', '2026-11-02 18:00:00'],
        [2, 'Le Saint-Suaire', 'univers', 'Grandeur Nature',
         "Dans les Alpes savoyardes, l'escorte du Saint-Suaire est tombée dans une embuscade. Un scénario GN pour reprendre l'artéfact aux bandits.",
         'images/Revard.png', 17, 'publie', '2026-11-10 12:30:00'],
        [1, 'Dans les Backrooms', 'systeme', null,
         "Un système d'horreur léger centré sur la jauge de lucidité, pour explorer des salles sans fin peuplées d'entités impossibles.",
         'images/Backrooms.png', 31, 'publie', '2026-11-20 21:15:00'],
        [3, 'Miryi Academy', 'univers', 'Donjons et Dragons 5e',
         "À Yristil, la magie n'existe pas : les mages sont des charlatans. Vous en faites partie. Préserverez-vous le mensonge ?",
         'images/Miryi.png', 58, 'publie', '2026-12-01 09:00:00'],
        [2, 'Prophecya Corporation', 'regles', 'Chroniques Oubliées Contemporain',
         "Règles additionnelles de prophéties : chaque joueur reçoit une vision de son avenir et doit la contourner… ou l'accomplir.",
         'images/Prophecya.png', 23, 'publie', '2026-12-05 16:45:00'],
        [3, 'Streets of Rogues', 'regles', 'Chroniques Oubliées Fantasy',
         "Un module de règles « mi-jeu vidéo mi-JDR » : objectifs de mission, alarmes et fuites chaotiques pour renverser le maire voleur de chips.",
         'images/Str_of_Rog.png', 12, 'publie', '2026-12-12 20:00:00'],
        [1, 'Brouillon non publié', 'regles', 'Donjons et Dragons 5e',
         "Cette création est en attente de modération : elle ne doit pas apparaître sur la page.",
         null, 0, 'en_attente', '2026-12-15 10:00:00'],
    ];
    foreach ($exemples as $e) { $h->execute($e); }
}
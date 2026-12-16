-- Tables du Cellier (s'appuient sur la table `comptes` existante du site)
-- Catégories : univers (oui/non) + mécanique (système complet OU règles alternatives, ou aucune)
CREATE TABLE homebrews (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    auteur_id   INT NOT NULL,
    titre       VARCHAR(150) NOT NULL,
    univers     TINYINT(1) NOT NULL DEFAULT 0,
    mecanique   ENUM('systeme', 'regles') NULL,
    jeu_base    VARCHAR(100) NULL,
    resume      TEXT NOT NULL,
    contenu     LONGTEXT NULL,
    fichier     VARCHAR(255) NULL,
    image       VARCHAR(255) NULL,
    likes       INT NOT NULL DEFAULT 0,
    statut      ENUM('brouillon', 'en_attente', 'publie') NOT NULL DEFAULT 'en_attente',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (univers = 1 OR mecanique IS NOT NULL),
    FOREIGN KEY (auteur_id) REFERENCES comptes(id) ON DELETE CASCADE,
    INDEX (univers), INDEX (mecanique), INDEX (statut), INDEX (jeu_base)
);

-- Un like par compte et par création
CREATE TABLE homebrew_likes (
    compte_id   INT NOT NULL,
    homebrew_id INT NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (compte_id, homebrew_id),
    FOREIGN KEY (compte_id)   REFERENCES comptes(id)   ON DELETE CASCADE,
    FOREIGN KEY (homebrew_id) REFERENCES homebrews(id) ON DELETE CASCADE
);

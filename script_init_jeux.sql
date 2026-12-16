-- Table des créations homebrew (suppose une table `utilisateurs` avec id + pseudo)
CREATE TABLE homebrews (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    auteur_id   INT NOT NULL,
    titre       VARCHAR(150) NOT NULL,
    type        ENUM('univers', 'regles', 'systeme') NOT NULL,
    jeu_base    VARCHAR(100) NULL,          -- ex. "Donjons et Dragons 5e" (vide pour un système complet)
    resume      TEXT NOT NULL,
    contenu     LONGTEXT NULL,              -- description détaillée pour la page homebrew.php
    fichier     VARCHAR(255) NULL,          -- PDF téléchargeable éventuel
    image       VARCHAR(255) NULL,
    likes       INT NOT NULL DEFAULT 0,
    statut      ENUM('brouillon', 'en_attente', 'publie') NOT NULL DEFAULT 'en_attente',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    INDEX (type), INDEX (statut), INDEX (jeu_base)
);

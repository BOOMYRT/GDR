CREATE DATABASE IF NOT EXISTS site_web
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE site_web;

CREATE TABLE IF NOT EXISTS comptes (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom_complet VARCHAR(150) NOT NULL,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('mj', 'joueur', 'createur') NOT NULL DEFAULT 'joueur',
    PRIMARY KEY (id),
    UNIQUE KEY uq_comptes_email (email),
    UNIQUE KEY uq_comptes_username (username)
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS univers (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL,
    description TEXT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_univers_nom (nom)
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS jeux (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL,
    genre VARCHAR(100) NULL,
    univers_id INT UNSIGNED NULL,
    description TEXT NULL,
    PRIMARY KEY (id),
    KEY idx_jeux_univers_id (univers_id),
    CONSTRAINT fk_jeux_univers
        FOREIGN KEY (univers_id) REFERENCES univers (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS seances (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titre VARCHAR(200) NOT NULL,
    jeu_id INT UNSIGNED NULL,
    mode ENUM('presentiel', 'distanciel') NOT NULL,
    lieu VARCHAR(255) NULL,
    lien VARCHAR(2048) NULL,
    date_heure DATETIME NOT NULL,
    cree_par INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    KEY idx_seances_jeu_id (jeu_id),
    KEY idx_seances_cree_par (cree_par),
    CONSTRAINT fk_seances_jeu
        FOREIGN KEY (jeu_id) REFERENCES jeux (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,
    CONSTRAINT fk_seances_createur
        FOREIGN KEY (cree_par) REFERENCES comptes (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS participe_a (
    seance_id INT UNSIGNED NOT NULL,
    compte_id INT UNSIGNED NOT NULL,
    role_dans_seance ENUM('mj', 'joueur') NOT NULL DEFAULT 'joueur',
    PRIMARY KEY (seance_id, compte_id),
    KEY idx_participe_a_compte_id (compte_id),
    CONSTRAINT fk_participe_a_seance
        FOREIGN KEY (seance_id) REFERENCES seances (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_participe_a_compte
        FOREIGN KEY (compte_id) REFERENCES comptes (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

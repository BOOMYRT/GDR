-- Parties proposées par les MJ et inscriptions des joueurs (MySQL)
-- S'appuie sur les tables existantes `comptes` et `homebrews`.

CREATE TABLE parties (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    mj_id       INT NOT NULL,
    titre       VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    jeu         VARCHAR(100) NOT NULL,
    homebrew_id INT NULL,
    format      ENUM('presentiel', 'en_ligne') NOT NULL,
    lieu        VARCHAR(200) NULL,
    niveau      ENUM('debutant', 'tous', 'confirme') NOT NULL DEFAULT 'tous',
    debut       DATETIME NOT NULL,
    duree_min   SMALLINT NOT NULL,
    places      TINYINT NOT NULL,
    prix_cents  INT NOT NULL DEFAULT 0,          -- prix par joueur, en centimes
    statut      ENUM('ouverte', 'annulee') NOT NULL DEFAULT 'ouverte',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (duree_min BETWEEN 30 AND 720),
    CHECK (places BETWEEN 1 AND 12),
    CHECK (prix_cents >= 0),
    FOREIGN KEY (mj_id)       REFERENCES comptes(id)   ON DELETE CASCADE,
    FOREIGN KEY (homebrew_id) REFERENCES homebrews(id) ON DELETE SET NULL,
    INDEX (debut), INDEX (statut)
);

CREATE TABLE parties_inscriptions (
    partie_id  INT NOT NULL,
    compte_id  INT NOT NULL,
    paiement   ENUM('non_requis', 'en_attente', 'paye', 'rembourse') NOT NULL DEFAULT 'non_requis', -- monétisation
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (partie_id, compte_id),
    FOREIGN KEY (partie_id) REFERENCES parties(id) ON DELETE CASCADE,
    FOREIGN KEY (compte_id) REFERENCES comptes(id) ON DELETE CASCADE
);

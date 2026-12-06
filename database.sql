-- ImmoGest : création de la base de données
-- Les données d'exemple en bas du fichier sont fictives.

CREATE DATABASE IF NOT EXISTS gestion_immobiliere
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gestion_immobiliere;

-- ───────── Tables ─────────

CREATE TABLE IF NOT EXISTS proprietes (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  titre         VARCHAR(150) NOT NULL,
  type          ENUM('appartement', 'maison', 'studio', 'bureau') NOT NULL,
  adresse       VARCHAR(255) NOT NULL,
  loyer_mensuel DECIMAL(12, 2) NOT NULL,
  statut        ENUM('disponible', 'occupé') NOT NULL DEFAULT 'disponible',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS locataires (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  nom       VARCHAR(100) NOT NULL,
  prenom    VARCHAR(100) NOT NULL,
  telephone VARCHAR(30)  NULL,
  email     VARCHAR(150) NULL,
  cin       VARCHAR(40)  NULL
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS contrats (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  propriete_id  INT NOT NULL,
  locataire_id  INT NOT NULL,
  date_debut    DATE NOT NULL,
  date_fin      DATE NULL,
  loyer_convenu DECIMAL(12, 2) NOT NULL,
  statut        ENUM('actif', 'terminé') NOT NULL DEFAULT 'actif',
  CONSTRAINT fk_contrats_propriete FOREIGN KEY (propriete_id)
    REFERENCES proprietes (id) ON DELETE CASCADE,
  CONSTRAINT fk_contrats_locataire FOREIGN KEY (locataire_id)
    REFERENCES locataires (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS paiements (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  contrat_id    INT NOT NULL,
  montant       DECIMAL(12, 2) NOT NULL,
  date_paiement DATE NOT NULL,
  mois_concerne VARCHAR(50) NOT NULL,
  statut        ENUM('payé', 'en retard') NOT NULL DEFAULT 'payé',
  CONSTRAINT fk_paiements_contrat FOREIGN KEY (contrat_id)
    REFERENCES contrats (id) ON DELETE CASCADE
) ENGINE = InnoDB;

-- ───────── Données d'exemple (fictives) ─────────

INSERT INTO proprietes (titre, type, adresse, loyer_mensuel, statut) VALUES
  ('Appartement Plateau 3B', 'appartement', '12 Rue Exemple, Plateau, Dakar',  350000, 'occupé'),
  ('Studio Mermoz',          'studio',      '8 Avenue Exemple, Mermoz, Dakar', 150000, 'occupé'),
  ('Villa Almadies',         'maison',      '3 Route Exemple, Almadies, Dakar', 600000, 'disponible');

INSERT INTO locataires (nom, prenom, telephone, email, cin) VALUES
  ('Sow',    'Fatou',    '+221 77 000 00 01', 'fatou.sow@exemple.com',    '1 0000 0000 00001'),
  ('Ndiaye', 'Ibrahima', '+221 77 000 00 02', 'ibrahima.ndiaye@exemple.com', '1 0000 0000 00002');

INSERT INTO contrats (propriete_id, locataire_id, date_debut, date_fin, loyer_convenu, statut) VALUES
  (1, 1, DATE_SUB(CURDATE(), INTERVAL 6 MONTH), DATE_ADD(CURDATE(), INTERVAL 20 DAY), 350000, 'actif'),
  (2, 2, DATE_SUB(CURDATE(), INTERVAL 2 MONTH), NULL,                                  150000, 'actif');

INSERT INTO paiements (contrat_id, montant, date_paiement, mois_concerne, statut) VALUES
  (1, 350000, CURDATE(),                         'Mois en cours',  'payé'),
  (2, 150000, DATE_SUB(CURDATE(), INTERVAL 1 MONTH), 'Mois dernier', 'payé'),
  (2, 150000, CURDATE(),                         'Mois en cours',  'en retard');

-- EventPass — Workflow événement, réservation et vente

ALTER TABLE `evenement`
  ADD COLUMN `billets_vendus` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `nombre_billets`;

CREATE TABLE IF NOT EXISTS `reservation` (
  `id_reservation`   INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `reference`        VARCHAR(40)   NOT NULL UNIQUE,
  `id_evenement`     INT UNSIGNED  NOT NULL,
  `id_paiement`      INT UNSIGNED  NOT NULL UNIQUE,
  `nom_client`       VARCHAR(150)  NOT NULL,
  `email_client`     VARCHAR(180)  NOT NULL,
  `telephone_client` VARCHAR(30)   NOT NULL,
  `quantite`         INT UNSIGNED  NOT NULL,
  `prix_unitaire`    INT UNSIGNED  NOT NULL,
  `montant_total`    INT UNSIGNED  NOT NULL,
  `statut`           ENUM('en_attente','confirme','annule','rembourse') NOT NULL DEFAULT 'en_attente',
  `date_reservation` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_reservation`),
  KEY `idx_evenement_reservation` (`id_evenement`),
  KEY `idx_statut_reservation` (`statut`),
  CONSTRAINT `fk_reservation_evenement`
    FOREIGN KEY (`id_evenement`) REFERENCES `evenement` (`id_evenement`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_paiement`
    FOREIGN KEY (`id_paiement`) REFERENCES `paiement` (`id_paiement`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `billet`
  ADD COLUMN `id_reservation` INT UNSIGNED DEFAULT NULL AFTER `id_evenement`,
  ADD KEY `idx_reservation` (`id_reservation`),
  ADD CONSTRAINT `fk_billet_reservation`
    FOREIGN KEY (`id_reservation`) REFERENCES `reservation` (`id_reservation`)
    ON DELETE SET NULL ON UPDATE CASCADE;

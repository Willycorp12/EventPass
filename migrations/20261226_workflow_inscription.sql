-- EventPass — Workflow inscription email/téléphone

ALTER TABLE `personne`
  ADD COLUMN `prenom` VARCHAR(120) DEFAULT NULL AFTER `nom`,
  ADD COLUMN `tranche_age` VARCHAR(20) DEFAULT NULL AFTER `cgu_acceptee`,
  ADD COLUMN `email_verifie` TINYINT(1) NOT NULL DEFAULT 0 AFTER `tranche_age`,
  MODIFY COLUMN `email` VARCHAR(180) DEFAULT NULL,
  MODIFY COLUMN `nom_utilisateur` VARCHAR(80) DEFAULT NULL,
  ADD KEY `idx_telephone` (`telephone`);

UPDATE `personne`
SET `email_verifie` = 1
WHERE `email` IS NOT NULL;

CREATE TABLE IF NOT EXISTS `inscription_en_attente` (
  `id_inscription`   INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `email`            VARCHAR(180)  DEFAULT NULL UNIQUE,
  `telephone`        VARCHAR(30)   DEFAULT NULL UNIQUE,
  `mot_de_passe`     VARCHAR(255)  NOT NULL,
  `token_validation` VARCHAR(64)   DEFAULT NULL UNIQUE,
  `expiration_token` DATETIME      DEFAULT NULL,
  `email_verifie`    TINYINT(1)    NOT NULL DEFAULT 0,
  `date_creation`    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_inscription`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

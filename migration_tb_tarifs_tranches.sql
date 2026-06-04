-- Migration: Création de la table tb_tarifs_tranches
-- Tranches globales par classe/type/année scolaire, applicables à tous les élèves

CREATE TABLE IF NOT EXISTS `tb_tarifs_tranches` (
    `id`             INT(11) NOT NULL AUTO_INCREMENT,
    `id_ecole`       INT(11) NOT NULL,
    `classe`         VARCHAR(100) NOT NULL,
    `type`           VARCHAR(100) NOT NULL,
    `annee_scolaire` VARCHAR(20) NOT NULL,
    `numero_tranche` TINYINT(3) NOT NULL DEFAULT 1,
    `libelle`        VARCHAR(150) NOT NULL,
    `montant`        INT(11) NOT NULL DEFAULT 0,
    `date_echeance`  DATE NOT NULL,
    `date_add`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_tranche` (`id_ecole`, `classe`, `type`, `annee_scolaire`, `numero_tranche`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

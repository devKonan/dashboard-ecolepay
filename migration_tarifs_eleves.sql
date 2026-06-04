-- Migration : Tarifs personnalisés par élève et tranches de paiement
-- À exécuter sur la base u698699576_ecole

-- Table des tarifs personnalisés par élève
CREATE TABLE IF NOT EXISTS `tb_eleve_tarifs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_eleve` int(11) NOT NULL,
  `id_ecole` int(11) NOT NULL,
  `type` varchar(50) NOT NULL COMMENT 'Scolarite, Cantine, Transport',
  `montant_total` int(11) NOT NULL COMMENT 'Montant personnalisé pour cet élève',
  `annee_scolaire` varchar(20) NOT NULL COMMENT 'Ex: 2025-2026',
  `date_add` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_eleve_type_annee` (`id_eleve`, `id_ecole`, `type`, `annee_scolaire`),
  KEY `idx_eleve` (`id_eleve`),
  KEY `idx_ecole_annee` (`id_ecole`, `annee_scolaire`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des tranches de paiement par élève
CREATE TABLE IF NOT EXISTS `tb_eleve_tranches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_eleve_tarif` int(11) NOT NULL,
  `numero_tranche` int(11) NOT NULL,
  `montant` int(11) NOT NULL,
  `date_echeance` date NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'en_attente' COMMENT 'en_attente, payee',
  `id_paiement` int(11) DEFAULT NULL COMMENT 'Référence vers payer.id quand payée',
  PRIMARY KEY (`id`),
  KEY `idx_tarif` (`id_eleve_tarif`),
  KEY `idx_statut` (`statut`),
  KEY `idx_echeance` (`date_echeance`),
  CONSTRAINT `fk_tranche_tarif` FOREIGN KEY (`id_eleve_tarif`) REFERENCES `tb_eleve_tarifs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

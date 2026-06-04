-- Migration : ajout des colonnes matricule et code_famille
-- IMPORTANT : à exécuter uniquement sur la base EN LIGNE (pas en local)
-- Table cible : tb_lkmdigital

ALTER TABLE `tb_lkmdigital`
  ADD COLUMN `matricule` VARCHAR(100) NULL AFTER `id_ecole`,
  ADD COLUMN `code_famille` VARCHAR(100) NULL AFTER `matricule`;

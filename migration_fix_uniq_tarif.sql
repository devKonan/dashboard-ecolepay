-- Supprimer l'ancienne contrainte UNIQUE et créer une nouvelle avec affectation
-- Vérifier d'abord si la contrainte existe et la supprimer

-- Pour MySQL, il faut d'abord trouver le nom de la contrainte
-- Puis la supprimer et recréer avec affectation

-- Supprimer la contrainte existante (si elle existe)
ALTER TABLE tb_tarifs DROP INDEX IF EXISTS uniq_tarif;

-- Supprimer aussi d'autres contraintes possibles sur ces colonnes
ALTER TABLE tb_tarifs DROP INDEX IF EXISTS id_ecole;

-- Créer la nouvelle contrainte UNIQUE avec toutes les colonnes nécessaires
ALTER TABLE tb_tarifs ADD UNIQUE KEY uniq_tarif (id_ecole, classe, type, affectation);

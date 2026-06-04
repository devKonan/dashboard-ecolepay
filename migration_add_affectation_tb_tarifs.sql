-- Ajouter la colonne affectation à tb_tarifs si elle n'existe pas
ALTER TABLE tb_tarifs ADD COLUMN IF NOT EXISTS affectation VARCHAR(20) DEFAULT 'affecte';

-- Mettre à jour les enregistrements existants
UPDATE tb_tarifs SET affectation = 'affecte' WHERE affectation IS NULL;

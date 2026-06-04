-- Migration pour le passage à l'année scolaire 2026-2027
-- À exécuter après le 30 avril 2026

-- 1. Mettre à jour les classes pour la nouvelle année scolaire
UPDATE classes SET annee_scolaire = '2026-2027' WHERE annee_scolaire = '2025-2026';

-- 2. Créer une sauvegarde des tarifs 2025-2026 avant migration
CREATE TABLE IF NOT EXISTS tb_eleve_tarifs_2025_2026_backup AS 
SELECT * FROM tb_eleve_tarifs WHERE annee_scolaire = '2025-2026';

-- 3. Migrer les tarifs des élèves vers 2026-2027
-- Pour les élèves qui restent dans la même école
INSERT INTO tb_eleve_tarifs (id_eleve, id_ecole, type, montant_total, annee_scolaire, date_add)
SELECT 
    id_eleve, 
    id_ecole, 
    type, 
    montant_total, 
    '2026-2027' as annee_scolaire,
    NOW() as date_add
FROM tb_eleve_tarifs 
WHERE annee_scolaire = '2025-2026'
AND id_eleve IN (
    SELECT DISTINCT id FROM tb_lkmdigital 
    WHERE id_ecole IN (SELECT DISTINCT id_ecole FROM tb_eleve_tarifs WHERE annee_scolaire = '2025-2026')
)
ON DUPLICATE KEY UPDATE 
    montant_total = VALUES(montant_total),
    date_add = NOW();

-- 4. Mettre à jour les tranches de paiement existantes si nécessaire
-- (Normalement, les tranches restent liées à leur année d'origine)

-- 5. Forcer la nouvelle année par défaut dans les vues
-- Cette partie doit être faite manuellement dans les fichiers PHP

-- 6. Archiver les anciens paiements (optionnel)
-- Les paiements de 2025-2026 restent dans la table mais avec leur annee_scolaire originale

-- 7. Vérifier la migration
SELECT 
    'tb_eleve_tarifs' as table_name,
    annee_scolaire,
    COUNT(*) as count
FROM tb_eleve_tarifs 
WHERE annee_scolaire IN ('2025-2026', '2026-2027')
GROUP BY annee_scolaire

UNION ALL

SELECT 
    'classes' as table_name,
    annee_scolaire,
    COUNT(*) as count
FROM classes 
WHERE annee_scolaire IN ('2025-2026', '2026-2027')
GROUP BY annee_scolaire

UNION ALL

SELECT 
    'payer' as table_name,
    annee_scolaire,
    COUNT(*) as count
FROM payer 
WHERE annee_scolaire IN ('2025-2026', '2026-2027')
GROUP BY annee_scolaire;

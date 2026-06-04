# Procédure de changement d'année scolaire

## Quand effectuer le changement ?
- **Date recommandée :** 1er mai de chaque année
- **Raison :** Après la fin des classes normales (avril) et avant la rentrée (septembre)

## Étapes de la procédure

### 1. Sauvegarde de la base de données
```bash
mysqldump -u username -p database_name > backup_pre_annee_2026_2027.sql
```

### 2. Exécuter la migration SQL
```bash
mysql -u username -p database_name < migration_annee_scolaire_2026_2027.sql
```

### 3. Mettre à jour les fichiers PHP

#### Dans les fichiers de vues, modifier les années par défaut :
- `_views/fr/edit-student.view.php` (lignes 7-8)
- `_views/fr/paiements-manuels.view.php` (lignes 499-501)
- `_views/fr/accueil.view.php` (lignes 638-639)
- `_views/fr/scolarite-ecole.view.php`
- `_views/fr/liste-classes.view.php`
- `_views/fr/edit-classe.view.php`

**Exemple de modification :**
```php
// Ancien code
<option value="2025-2026" <?= $anneeDefault === '2025-2026' ? 'selected' : '' ?>>2025 - 2026</option>
<option value="2026-2027" <?= $anneeDefault === '2026-2027' ? 'selected' : '' ?>>2026 - 2027</option>

// Nouveau code
<option value="2026-2027" <?= $anneeDefault === '2026-2027' ? 'selected' : '' ?>>2026 - 2027</option>
<option value="2027-2028" <?= $anneeDefault === '2027-2028' ? 'selected' : '' ?>>2027 - 2028</option>
```

### 4. Mettre à jour la logique de détection automatique
Dans `_views/fr/edit-student.view.php` :
```php
// Ancienne logique
$annee = (int) date('Y');
$annee_scolaire = ($mois >= 9) ? $annee . '-' . ($annee + 1) : ($annee - 1) . '-' . $annee;

// Nouvelle logique (pour 2026-2027)
$annee = (int) date('Y');
if ($annee == 2026) {
    $annee_scolaire = '2026-2027'; // Force l'année scolaire actuelle
} else {
    $annee_scolaire = ($mois >= 9) ? $annee . '-' . ($annee + 1) : ($annee - 1) . '-' . $annee;
}
```

### 5. Vérifier la migration
Exécuter la requête de vérification incluse dans le fichier SQL pour confirmer que :
- Les classes ont été migrées
- Les tarifs des élèves ont été dupliqués
- Les paiements restent dans leur année d'origine

### 6. Nettoyer les anciennes données (optionnel)
Après 3 mois, vous pouvez archiver ou supprimer les données de 2025-2026 si nécessaire :
```sql
-- Archivage des anciens tarifs (déjà fait par la migration)
-- Suppression des anciennes classes si nécessaire
DELETE FROM classes WHERE annee_scolaire = '2025-2026';
```

## Points d'attention

### ⚠️ Risques potentiels
1. **Perte de données** : Toujours faire une sauvegarde avant la migration
2. **Incohérence** : Certains paiements peuvent ne pas avoir la bonne année
3. **Utilisateurs actifs** : Éviter de faire la migration pendant les heures de pointe

### ✅ Bonnes pratiques
1. **Tester en environnement de dev** avant la production
2. **Notifier les utilisateurs** du changement d'année
3. **Vérifier les rapports** après la migration
4. **Conserver une sauvegarde** pendant au moins 6 mois

## Automatisation future

Pour les années futures, créer un script PHP automatisé :
```php
// script_migration_annee.php
$annee_actuelle = date('Y');
$annee_prochaine = $annee_actuelle + 1;
$nouvelle_annee = "$annee_actuelle-$annee_prochaine";

// Exécuter les migrations automatiquement
// ...
```

## Validation post-migration

1. ✅ Les listes de classes montrent la bonne année
2. ✅ Les tarifs des élèves sont disponibles pour 2026-2027
3. ✅ Les paiements s'enregistrent avec la bonne année
4. ✅ Les rapports filtrent correctement par année
5. ✅ L'interface mobile fonctionne avec la nouvelle année

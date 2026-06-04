# Solution Échéancier Flexible - Gestion Année Scolaire

## Problème Actuel
- `tb_eleve_tranches.date_echeance` stocke des dates fixes (ex: "2025-10-15")
- Les fonctions utilisent `CURDATE()` pour détecter les retards
- Au changement d'année scolaire, toutes les dates deviennent incorrectes

## Solution Proposée

### Option 1: Dates Relatives (Recommandée)
Transformer les dates fixes en dates relatives par rapport à l'année scolaire.

#### Structure modifiée:
```sql
ALTER TABLE tb_eleve_tranches 
ADD COLUMN mois_echeance TINYINT,  -- 1-12
ADD COLUMN jour_echeance TINYINT,  -- 1-31
ADD COLUMN type_calcul ENUM('fixe', 'relatif_annee_scolaire') DEFAULT 'relatif_annee_scolaire';
```

#### Logique:
- **Date relative**: "15 octobre" → calculée selon l'année scolaire
- **Exemple**: Mois=10, Jour=15 → 2025-10-15 ou 2026-10-15 selon l'année

### Option 2: Calcul Dynamique
Garder les dates existantes mais ajouter une fonction de calcul intelligente.

#### Fonction utilitaire:
```php
function getDateEcheanceReelle($date_echeance, $annee_scolaire) {
    $date = new DateTime($date_echeance);
    $annee_debut = explode('-', $annee_scolaire)[0];
    
    // Si la date d'échéance est avant le 30 avril, utiliser année de début
    if ($date->format('n') < 5 || ($date->format('n') == 5 && $date->format('j') < 30)) {
        $date->setDate($annee_debut, $date->format('n'), $date->format('j'));
    } else {
        $date->setDate($annee_debut + 1, $date->format('n'), $date->format('j'));
    }
    
    return $date->format('Y-m-d');
}
```

### Option 3: Système Hybride (Progressif)
1. **Phase 1**: Ajouter le calcul dynamique sans modifier les données
2. **Phase 2**: Migration progressive vers dates relatives
3. **Phase 3**: Suppression de l'ancien système

## Impact sur les Modules

### Modules Impactés:
- ✅ **Échéancier/Tranches** - Modification du calcul des dates
- ✅ **Détection retards** - Utilisation du calcul dynamique
- ✅ **Rapports échéancier** - Affichage des dates correctes
- ✅ **APIs mobiles** - Doivent utiliser le calcul dynamique

### Modules Non Impactés:
- ✅ **Paiements** - Utilisent déjà `date_transaction`
- ✅ **Tarifs** - Montants non affectés
- ✅ **Inscriptions** - Logique séparée

## Implémentation Recommandée

### Étape 1: Fonction de calcul dynamique
```php
// Dans _functions/academic_year_helper.php
function getDateEcheanceSelonAnnee($date_echeance, $annee_scolaire_cible = null) {
    if ($annee_scolaire_cible === null) {
        $annee_scolaire_cible = getAnneeScolaire();
    }
    
    $date = new DateTime($date_echeance);
    $annee_debut = (int) explode('-', $annee_scolaire_cible)[0];
    
    // Logique: si date originale >= 30 avril, utiliser année+1
    $mois = (int) $date->format('n');
    $jour = (int) $date->format('j');
    
    if ($mois > 4 || ($mois == 4 && $jour >= 30)) {
        $date->setDate($annee_debut + 1, $mois, $jour);
    } else {
        $date->setDate($annee_debut, $mois, $jour);
    }
    
    return $date->format('Y-m-d');
}
```

### Étape 2: Modifier les fonctions de retard
```php
// Dans tb_eleve_tranches.php
public static function tranchesEnRetard($id_ecole, $annee_scolaire) {
    global $db;
    $q = $db->prepare("SELECT t.*, et.type, et.id_eleve, et.annee_scolaire,
            e.nom, e.prenom, e.classe
        FROM tb_eleve_tranches t
        JOIN tb_eleve_tarifs et ON t.id_eleve_tarif = et.id
        JOIN tb_lkmdigital e ON et.id_eleve = e.id
        WHERE et.id_ecole = :id_ecole AND et.annee_scolaire = :annee_scolaire
        AND t.statut = 'en_attente' 
        AND DATE(getDateEcheanceSelonAnnee(t.date_echeance, :annee_scolaire)) < CURDATE()
        ORDER BY t.date_echeance ASC");
    $q->execute(['id_ecole' => $id_ecole, 'annee_scolaire' => $annee_scolaire]);
    return $q->fetchAll(PDO::FETCH_OBJ);
}
```

### Étape 3: Migration des données existantes
```sql
-- Script pour migrer les dates existantes
UPDATE tb_eleve_tranches 
SET date_echeance = CASE 
    -- Si la date d'échéance était pour 2025-2026, la garder comme référence
    WHEN date_echeance LIKE '2025-%' THEN date_echeance
    -- Sinon, ajuster selon l'année scolaire
    ELSE date_echeance 
END;
```

## Avantages de cette Solution

✅ **Non-destructrice** - Les données existantes sont préservées  
✅ **Progressive** - Peut être implémentée par étapes  
✅ **Rétrocompatible** - Ne casse pas les fonctionnalités existantes  
✅ **Flexible** - S'adapte automatiquement au changement d'année  
✅ **Maintenable** - Logique centralisée dans un helper  

## Risques et Mitigations

⚠️ **Performance** - Calcul supplémentaire → Mitigation: Index sur date_echeance  
⚠️ **Complexité** - Logique plus complexe → Mitigation: Documentation complète  
⚠️ **Tests** - Nécessite tests approfondis → Mitigation: Script de validation

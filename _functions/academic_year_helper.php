<?php
/**
 * Helper pour la gestion automatique de l'année scolaire
 * Basé sur la date : 30 avril = changement d'année scolaire
 */

/**
 * Détermine l'année scolaire automatiquement selon la date
 * @param string|null $date Date au format Y-m-d (utilise la date actuelle si null)
 * @return string Année scolaire au format YYYY-YYYY
 */
function getAnneeScolaire($date = null) {
    if ($date === null) {
        $date = date('Y-m-d');
    }
    
    $timestamp = strtotime($date);
    $year = date('Y', $timestamp);
    $month = date('n', $timestamp); // mois sans 0
    
    // Si date >= 30 avril, on passe à l'année suivante
    if ($month > 4 || ($month == 4 && date('d', $timestamp) >= 30)) {
        return $year . '-' . ($year + 1);
    } else {
        return ($year - 1) . '-' . $year;
    }
}

/**
 * Vérifie si une date appartient à une année scolaire spécifique
 * @param string $date Date à vérifier
 * @param string $anneeScolaire Année scolaire au format YYYY-YYYY
 * @return bool
 */
function isDateInAnneeScolaire($date, $anneeScolaire) {
    $anneeScolaireCalculee = getAnneeScolaire($date);
    return $anneeScolaireCalculee === $anneeScolaire;
}

/**
 * Met à jour l'année scolaire d'un paiement basé sur sa date de transaction
 * @param int $paymentId ID du paiement
 * @return bool Succès de la mise à jour
 */
function updatePaymentAnneeScolaire($paymentId) {
    global $db;
    
    try {
        // Récupérer la date du paiement
        $stmt = $db->prepare("SELECT date_transaction FROM payer WHERE id = ?");
        $stmt->execute([$paymentId]);
        $payment = $stmt->fetch(PDO::FETCH_OBJ);
        
        if (!$payment) {
            return false;
        }
        
        // Calculer l'année scolaire
        $anneeScolaire = getAnneeScolaire($payment->date_transaction);
        
        // Mettre à jour le paiement
        $update = $db->prepare("UPDATE payer SET annee_scolaire = ? WHERE id = ?");
        return $update->execute([$anneeScolaire, $paymentId]);
        
    } catch (Exception $e) {
        error_log("Erreur updatePaymentAnneeScolaire: " . $e->getMessage());
        return false;
    }
}

/**
 * Met à jour tous les paiements sans année scolaire
 * @return int Nombre de paiements mis à jour
 */
function updateAllPaymentsWithoutAnneeScolaire() {
    global $db;
    
    try {
        // Récupérer tous les paiements sans année scolaire
        $stmt = $db->prepare("SELECT id, date_transaction FROM payer WHERE annee_scolaire IS NULL OR annee_scolaire = ''");
        $stmt->execute();
        $payments = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        $updated = 0;
        foreach ($payments as $payment) {
            $anneeScolaire = getAnneeScolaire($payment->date_transaction);
            $update = $db->prepare("UPDATE payer SET annee_scolaire = ? WHERE id = ?");
            if ($update->execute([$anneeScolaire, $payment->id])) {
                $updated++;
            }
        }
        
        return $updated;
        
    } catch (Exception $e) {
        error_log("Erreur updateAllPaymentsWithoutAnneeScolaire: " . $e->getMessage());
        return 0;
    }
}

/**
 * Corrige les années scolaires incorrectes basées sur la date de transaction
 * @param string $anneeIncorrecte Année scolaire à corriger
 * @return int Nombre de paiements corrigés
 */
function correctAnneeScolaireByDate($anneeIncorrecte = null) {
    global $db;
    
    try {
        $sql = "SELECT id, date_transaction, annee_scolaire FROM payer";
        $params = [];
        
        if ($anneeIncorrecte) {
            $sql .= " WHERE annee_scolaire = ?";
            $params[] = $anneeIncorrecte;
        }
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $payments = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        $corrected = 0;
        foreach ($payments as $payment) {
            $anneeScolaireCorrecte = getAnneeScolaire($payment->date_transaction);
            
            if ($payment->annee_scolaire !== $anneeScolaireCorrecte) {
                $update = $db->prepare("UPDATE payer SET annee_scolaire = ? WHERE id = ?");
                if ($update->execute([$anneeScolaireCorrecte, $payment->id])) {
                    $corrected++;
                }
            }
        }
        
        return $corrected;
        
    } catch (Exception $e) {
        error_log("Erreur correctAnneeScolaireByDate: " . $e->getMessage());
        return 0;
    }
}

/**
 * Génère les options de sélection pour les années scolaires
 * @param string $selected Année sélectionnée
 * @param int $yearsBack Nombre d'années en arrière
 * @param int $yearsForward Nombre d'années en avant
 * @return string HTML des options
 */
function generateAnneeScolaireOptions($selected = '', $yearsBack = 2, $yearsForward = 2) {
    $currentYear = (int) date('Y');
    $options = '';
    
    for ($i = -$yearsBack; $i <= $yearsForward; $i++) {
        $year = $currentYear + $i;
        $anneeScolaire = $year . '-' . ($year + 1);
        
        $isSelected = ($anneeScolaire === $selected) ? 'selected' : '';
        $options .= "<option value=\"$anneeScolaire\" $isSelected>" . str_replace('-', ' - ', $anneeScolaire) . "</option>";
    }
    
    return $options;
}

/**
 * Affiche l'année scolaire actuelle pour le debugging
 */
function debugAnneeScolaire() {
    $today = date('Y-m-d');
    $currentAnnee = getAnneeScolaire();
    
    echo "<!-- DEBUG ANNEE SCOLAIRE -->\n";
    echo "<!-- Date actuelle: $today -->\n";
    echo "<!-- Année scolaire calculée: $currentAnnee -->\n";
    echo "<!-- Règle: >= 30 avril = année suivante -->\n";
    echo "<!-- END DEBUG -->\n";
}

/**
 * Calcule la date d'échéance réelle selon l'année scolaire
 * Transforme une date fixe en date adaptée à l'année scolaire cible
 * @param string $date_echeance Date d'échéance originale (ex: "2025-10-15")
 * @param string|null $annee_scolaire_cible Année scolaire cible (ex: "2026-2027")
 * @return string Date d'échéance adaptée au format Y-m-d
 */
function getDateEcheanceSelonAnnee($date_echeance, $annee_scolaire_cible = null) {
    if ($annee_scolaire_cible === null) {
        $annee_scolaire_cible = getAnneeScolaire();
    }
    
    $date = new DateTime($date_echeance);
    $annee_debut = (int) explode('-', $annee_scolaire_cible)[0];
    
    // Extraire mois et jour de la date originale
    $mois = (int) $date->format('n');
    $jour = (int) $date->format('j');
    
    // Logique: si date originale >= 30 avril, utiliser année+1 de l'année scolaire cible
    // Sinon, utiliser année de début de l'année scolaire cible
    if ($mois > 4 || ($mois == 4 && $jour >= 30)) {
        $date->setDate($annee_debut + 1, $mois, $jour);
    } else {
        $date->setDate($annee_debut, $mois, $jour);
    }
    
    return $date->format('Y-m-d');
}

/**
 * Vérifie si une tranche est en retard selon l'année scolaire
 * @param string $date_echeance Date d'échéance de la tranche
 * @param string $annee_scolaire Année scolaire de référence
 * @param string $date_reference Date de référence (par défaut: aujourd'hui)
 * @return bool True si en retard
 */
function isTrancheEnRetard($date_echeance, $annee_scolaire, $date_reference = null) {
    if ($date_reference === null) {
        $date_reference = date('Y-m-d');
    }
    
    $date_echeance_reelle = getDateEcheanceSelonAnnee($date_echeance, $annee_scolaire);
    return $date_echeance_reelle < $date_reference;
}

/**
 * Calcule toutes les dates d'échéance pour une année scolaire
 * @param array $dates_echeances Liste des dates d'échéance originales
 * @param string $annee_scolaire Année scolaire cible
 * @return array Dates d'échéance adaptées
 */
function getDatesEcheancesPourAnnee($dates_echeances, $annee_scolaire) {
    $result = [];
    foreach ($dates_echeances as $date) {
        $result[] = getDateEcheanceSelonAnnee($date, $annee_scolaire);
    }
    return $result;
}
?>

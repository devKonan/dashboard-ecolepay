<?php
/**
 * Méthodes pour les transactions du wallet parent (wallet_transactions).
 * Utilisé quand l'école scanne le QR et prélève le wallet pour la cantine.
 * Les recharges (CREDIT) sont enregistrées par le webhook Malia Pay (OnlinePaymentService).
 * Table: wallet_transactions (id_transaction, id_user, id_ecole, id_eleve, type, sens, montant, details, created_at)
 */
class wallet_transactions {

    /**
     * Montant total des débits cantine pour une école (tous les temps)
     */
    public static function totalCantineWallet($id_ecole) {
        global $db;
        $query = $db->prepare("SELECT COALESCE(SUM(montant), 0) AS total 
            FROM wallet_transactions 
            WHERE id_ecole = :id_ecole AND type = 'CANTINE' AND sens = 'DEBIT'");
        $query->execute(['id_ecole' => $id_ecole]);
        $row = $query->fetch(PDO::FETCH_OBJ);
        return $row ? intval($row->total) : 0;
    }

    /**
     * Montant du jour (débits cantine wallet)
     */
    public static function montantCantineWalletDuJour($id_ecole) {
        global $db;
        $aujourd_hui = date('Y-m-d');
        $query = $db->prepare("SELECT COALESCE(SUM(montant), 0) AS total 
            FROM wallet_transactions 
            WHERE id_ecole = :id_ecole AND type = 'CANTINE' AND sens = 'DEBIT' 
            AND DATE(created_at) = :date_jour");
        $query->execute(['id_ecole' => $id_ecole, 'date_jour' => $aujourd_hui]);
        $row = $query->fetch(PDO::FETCH_OBJ);
        return $row ? intval($row->total) : 0;
    }

    /**
     * Montant cantine wallet sur une période
     */
    public static function cantineWalletInter($id_ecole, $date_debut, $date_fin) {
        global $db;
        $query = $db->prepare("SELECT COALESCE(SUM(montant), 0) AS total 
            FROM wallet_transactions 
            WHERE id_ecole = :id_ecole AND type = 'CANTINE' AND sens = 'DEBIT'
            AND DATE(created_at) BETWEEN :date_debut AND :date_fin");
        $query->execute([
            'id_ecole' => $id_ecole,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
        $row = $query->fetch(PDO::FETCH_OBJ);
        return $row ? intval($row->total) : 0;
    }

    /**
     * Liste des paiements cantine par wallet (avec détails plats, élève, parent)
     */
    public static function paiementsCantineWallet($id_ecole, $date_debut = null, $date_fin = null, $recherche = null, $id_plat = null) {
        global $db;
        $sql = "SELECT wt.*, 
                l.nom AS eleve_nom, l.prenom AS eleve_prenom, l.classe AS eleve_classe,
                u.nom AS parent_nom, u.prenom AS parent_prenom, u.telephone AS parent_tel
            FROM wallet_transactions wt
            LEFT JOIN tb_lkmdigital l ON wt.id_eleve = l.id
            LEFT JOIN users u ON wt.id_user = u.id_user
            WHERE wt.id_ecole = :id_ecole AND wt.type = 'CANTINE' AND wt.sens = 'DEBIT'";

        $params = ['id_ecole' => $id_ecole];

        if ($date_debut && $date_fin) {
            $sql .= " AND DATE(wt.created_at) BETWEEN :date_debut AND :date_fin";
            $params['date_debut'] = $date_debut;
            $params['date_fin'] = $date_fin;
        }

        if ($recherche) {
            $sql .= " AND (l.nom LIKE :recherche OR l.prenom LIKE :recherche OR u.nom LIKE :recherche OR u.prenom LIKE :recherche OR u.telephone LIKE :recherche)";
            $params['recherche'] = '%' . $recherche . '%';
        }

        $sql .= " ORDER BY wt.created_at DESC";

        $query = $db->prepare($sql);
        $query->execute($params);
        $rows = $query->fetchAll(PDO::FETCH_OBJ);

        // Filtrage par plat (dans details JSON) si demandé
        if ($id_plat && !empty($rows)) {
            $rows = array_filter($rows, function($r) use ($id_plat) {
                $details = json_decode($r->details, true);
                if (!empty($details['plats'])) {
                    foreach ($details['plats'] as $p) {
                        if (isset($p['id']) && intval($p['id']) == intval($id_plat)) return true;
                    }
                }
                return false;
            });
        }

        return array_values($rows);
    }
}

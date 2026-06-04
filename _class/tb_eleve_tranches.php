<?php
class tb_eleve_tranches extends spacework
{
    public $fields = ['id_eleve_tarif', 'numero_tranche', 'montant', 'date_echeance', 'statut', 'id_paiement'];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Récupère toutes les tranches pour un tarif élève donné.
     */
    public static function getByTarif($id_eleve_tarif)
    {
        global $db;
        $q = $db->prepare("SELECT * FROM tb_eleve_tranches WHERE id_eleve_tarif = :id_eleve_tarif ORDER BY numero_tranche ASC");
        $q->execute(['id_eleve_tarif' => $id_eleve_tarif]);
        return $q->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Récupère toutes les tranches d'un élève pour une école et année scolaire.
     */
    public static function getByEleve($id_eleve, $id_ecole, $annee_scolaire = null)
    {
        global $db;
        $sql = "SELECT t.*, et.type, et.montant_total, et.annee_scolaire
            FROM tb_eleve_tranches t
            JOIN tb_eleve_tarifs et ON t.id_eleve_tarif = et.id
            WHERE et.id_eleve = :id_eleve AND et.id_ecole = :id_ecole";
        $params = ['id_eleve' => $id_eleve, 'id_ecole' => $id_ecole];

        if ($annee_scolaire) {
            $sql .= " AND et.annee_scolaire = :annee_scolaire";
            $params['annee_scolaire'] = $annee_scolaire;
        }

        $sql .= " ORDER BY et.type, t.numero_tranche ASC";
        $q = $db->prepare($sql);
        $q->execute($params);
        return $q->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Remplace toutes les tranches d'un tarif élève par de nouvelles.
     * $tranches = [['montant' => 100000, 'date_echeance' => '2025-10-01'], ...]
     */
    public static function saveTranches($id_eleve_tarif, $tranches)
    {
        global $db;

        // Supprimer les tranches existantes non payées
        $db->prepare("DELETE FROM tb_eleve_tranches WHERE id_eleve_tarif = :id AND (statut = 'en_attente' OR statut IS NULL)")
            ->execute(['id' => $id_eleve_tarif]);

        $numero = 1;
        // Récupérer le numéro max des tranches payées restantes
        $q = $db->prepare("SELECT MAX(numero_tranche) as max_num FROM tb_eleve_tranches WHERE id_eleve_tarif = :id");
        $q->execute(['id' => $id_eleve_tarif]);
        $max = $q->fetch(PDO::FETCH_OBJ);
        if ($max && $max->max_num) {
            $numero = (int) $max->max_num + 1;
        }

        foreach ($tranches as $tranche) {
            $t = new tb_eleve_tranches;
            $t->id_eleve_tarif = $id_eleve_tarif;
            $t->numero_tranche = $numero;
            $t->montant = (int) max(0, intval($tranche['montant']));
            $t->date_echeance = $tranche['date_echeance'];
            $t->statut = 'en_attente';
            $t->id_paiement = '';
            $t->add();
            $numero++;
        }
        return true;
    }

    /**
     * Marque une tranche comme payée.
     */
    public static function marquerPayee($id_tranche, $id_paiement)
    {
        global $db;
        $q = $db->prepare("UPDATE tb_eleve_tranches SET statut = 'payee', id_paiement = :id_paiement WHERE id = :id");
        return $q->execute(['id_paiement' => $id_paiement, 'id' => $id_tranche]);
    }

    /**
     * Résumé des tranches pour un élève : total dû, total payé, reste.
     */
    public static function resume($id_eleve, $id_ecole, $annee_scolaire)
    {
        global $db;
        $q = $db->prepare("SELECT et.type,
                SUM(t.montant) as total_du,
                SUM(CASE WHEN t.statut = 'payee' THEN t.montant ELSE 0 END) as total_paye,
                SUM(CASE WHEN t.statut != 'payee' THEN t.montant ELSE 0 END) as reste,
                COUNT(*) as nb_tranches,
                SUM(CASE WHEN t.statut = 'payee' THEN 1 ELSE 0 END) as nb_payees
            FROM tb_eleve_tranches t
            JOIN tb_eleve_tarifs et ON t.id_eleve_tarif = et.id
            WHERE et.id_eleve = :id_eleve AND et.id_ecole = :id_ecole AND et.annee_scolaire = :annee_scolaire
            GROUP BY et.type");
        $q->execute(['id_eleve' => $id_eleve, 'id_ecole' => $id_ecole, 'annee_scolaire' => $annee_scolaire]);
        return $q->fetchAll(PDO::FETCH_OBJ);
    }

    public static function totauxParType($id_eleve, $id_ecole, $annee_scolaire)
    {
        global $db;
        $q = $db->prepare("SELECT et.type,
                COALESCE(SUM(t.montant), 0) as total_tranches,
                COUNT(t.id) as nb_tranches
            FROM tb_eleve_tarifs et
            LEFT JOIN tb_eleve_tranches t ON t.id_eleve_tarif = et.id
            WHERE et.id_eleve = :id_eleve AND et.id_ecole = :id_ecole AND et.annee_scolaire = :annee_scolaire
            GROUP BY et.type");
        $q->execute(['id_eleve' => $id_eleve, 'id_ecole' => $id_ecole, 'annee_scolaire' => $annee_scolaire]);
        $rows = $q->fetchAll(PDO::FETCH_OBJ);
        $out = [];
        foreach ($rows as $r) {
            $out[$r->type] = [
                'total_tranches' => (int) $r->total_tranches,
                'nb_tranches' => (int) $r->nb_tranches,
            ];
        }
        return $out;
    }

    /**
     * Réconcilie les tranches en_attente avec les paiements réels de la table payer.
     * Appelé avant tout calcul de solde pour s'assurer que les paiements mobiles
     * (Wave, Orange, Djamo, Visa) sont bien reflétés dans les statuts de tranches.
     */
    public static function reconcilePaiements($id_eleve, $id_ecole, $annee_scolaire)
    {
        global $db;

        // Calcul du total réellement payé par service via payer::totalPayeParEleve
        $totaux_payes = payer::totalPayeParEleve($id_eleve, $id_ecole, $annee_scolaire);

        // Pour chaque type de service, marquer les tranches en_attente comme payées
        // jusqu'à concurrence du montant réellement payé
        foreach ($totaux_payes as $type => $montant_paye) {
            if ($montant_paye <= 0) continue;

            // Récupérer le tarif élève pour ce type
            $qTarif = $db->prepare("SELECT id FROM tb_eleve_tarifs WHERE id_eleve = :id_eleve AND id_ecole = :id_ecole AND type = :type AND annee_scolaire = :annee_scolaire LIMIT 1");
            $qTarif->execute(['id_eleve' => $id_eleve, 'id_ecole' => $id_ecole, 'type' => $type, 'annee_scolaire' => $annee_scolaire]);
            $tarif = $qTarif->fetch(PDO::FETCH_OBJ);
            if (!$tarif) continue;

            // Calculer ce qui est déjà marqué payé en DB
            $qDeja = $db->prepare("SELECT COALESCE(SUM(montant), 0) as deja_paye FROM tb_eleve_tranches WHERE id_eleve_tarif = :id AND statut = 'payee'");
            $qDeja->execute(['id' => $tarif->id]);
            $deja_paye = (int) $qDeja->fetch(PDO::FETCH_OBJ)->deja_paye;

            // Reste à réconcilier
            $reste_a_marquer = $montant_paye - $deja_paye;
            if ($reste_a_marquer <= 0) continue;

            // Marquer les tranches en_attente dans l'ordre chronologique
            $qTranches = $db->prepare("SELECT id, montant FROM tb_eleve_tranches WHERE id_eleve_tarif = :id AND statut = 'en_attente' ORDER BY numero_tranche ASC");
            $qTranches->execute(['id' => $tarif->id]);
            $tranches = $qTranches->fetchAll(PDO::FETCH_OBJ);

            foreach ($tranches as $tranche) {
                if ($reste_a_marquer <= 0) break;
                $reste_a_marquer -= (int) $tranche->montant;
                $db->prepare("UPDATE tb_eleve_tranches SET statut = 'payee' WHERE id = :id")
                   ->execute(['id' => $tranche->id]);
            }
        }
    }

    /**
     * Retourne les IDs des élèves ayant au moins une tranche en retard pour une école.
     */
    public static function elevesEnRetard($id_ecole)
    {
        global $db;
        $q = $db->prepare("SELECT DISTINCT et.id_eleve
            FROM tb_eleve_tranches t
            JOIN tb_eleve_tarifs et ON t.id_eleve_tarif = et.id
            WHERE et.id_ecole = :id_ecole
            AND t.statut = 'en_attente' AND t.date_echeance < CURDATE()");
        $q->execute(['id_ecole' => $id_ecole]);
        $rows = $q->fetchAll(PDO::FETCH_OBJ);
        $ids = [];
        foreach ($rows as $r) {
            $ids[$r->id_eleve] = true;
        }
        return $ids;
    }

    /**
     * Liste les tranches en retard (date dépassée + non payée) pour une école.
     */
    public static function tranchesEnRetard($id_ecole, $annee_scolaire)
    {
        global $db;
        $q = $db->prepare("SELECT t.*, et.type, et.id_eleve, et.annee_scolaire,
                e.nom, e.prenom, e.classe
            FROM tb_eleve_tranches t
            JOIN tb_eleve_tarifs et ON t.id_eleve_tarif = et.id
            JOIN tb_lkmdigital e ON et.id_eleve = e.id
            WHERE et.id_ecole = :id_ecole AND et.annee_scolaire = :annee_scolaire
            AND t.statut = 'en_attente' AND t.date_echeance < CURDATE()
            ORDER BY t.date_echeance ASC");
        $q->execute(['id_ecole' => $id_ecole, 'annee_scolaire' => $annee_scolaire]);
        return $q->fetchAll(PDO::FETCH_OBJ);
    }
}

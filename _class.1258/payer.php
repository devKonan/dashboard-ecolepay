<?php

class payer extends spacework
{

    public $fields = [
        'id_ecole',
        'id_user',
        'id_eleve',
        'mode_paiement',
        'montant_initial',
        'montant',
        'reference',
        'date_transaction',
        'statut',
        'type',
        'abonnement',
        'services', // JSON des services payés
        'all_students' // JSON des élèves concernés
    ];


    public function __construct()
    {

        parent::__construct();
    }

    public static function allPayment($id_ecole)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE id_ecole = '$id_ecole' ORDER BY id DESC ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }
    public static function paiementScolarite($classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE  classe = '$classe' AND statut = 1 AND type = 'Frais scolaires' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function paiementCantine($id_ecole, $classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE  classe = '$classe' AND statut = 1 AND type = 'Cantine' AND id_ecole = '$id_ecole' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function paiementTransport($id_ecole, $classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE  classe = '$classe' AND statut = 1 AND type = 'Transport' AND id_ecole = '$id_ecole' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function paiementSortiesScolaires($id_ecole, $classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE  classe = '$classe' AND statut = 1 AND type = 'Sorties Scolaires' AND id_ecole = '$id_ecole' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function paiementKits($classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE  classe = '$classe' AND statut = 1 AND type = 'Kit Scolaire' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function paiementTenue($classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE  classe = '$classe' AND statut = 1 AND type = 'Tenues Scolaires' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }
    // tous les paiements de l'écoles
    public static function payments($id_ecole)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE  statut = 1 AND id_ecole = '$id_ecole' ORDER BY id DESC ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function scolariteInter($id_ecole, $classe, $date1, $date2)
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND classe = '$classe' AND statut = 1 AND type = 'Frais scolaires' AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function cantineInter($id_ecole, $classe, $date1, $date2)
    {
        // ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND classe = '$classe' AND statut = 1 AND type = 'cantine' AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function transportInter($id_ecole, $classe, $date1, $date2)
    {
        // ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND classe = '$classe' AND statut = 1 AND type = 'transport' AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function totalScolarite($id_ecole, $classe)
    {
        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND classe = '$classe' AND statut = 1 AND type = 'Frais scolaires' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function totalCantine($id_ecole, $classe)
    {
        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND classe = '$classe' AND statut = 1 AND type = 'cantine' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function totalTransport($id_ecole, $classe)
    {
        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND classe = '$classe' AND statut = 1 AND type = 'transport' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function AccueilFraisXtra($id_ecole)
    {
        global $db;
        $type = "FRAIS EXTRA SCOLAIRE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole'  AND type = '$type' AND statut = 1  ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function AccueilFraisXtraInter($id_ecole, $date1, $date2)
    {
        global $db;
        $type = "FRAIS EXTRA SCOLAIRE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole'  AND type = '$type' AND statut = 1 AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function Cantine($id_ecole)
    {
        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND type = 'cantine' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function AccueilFraisEcolage($id_ecole)
    {

        global $db;
        $type = "FRAIS D\'ÉCOLAGE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND  type = '$type' AND statut = 1");
        $query->execute();
        return $query->FetchAll();
    }

    public static function AccueilFraisEcolageInter($id_ecole, $date1, $date2)
    {

        global $db;
        $type = "FRAIS D\'ÉCOLAGE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND  type = '$type' AND statut = 1 AND date_transaction BETWEEN '$date1' AND '$date2'");
        $query->execute();
        return $query->FetchAll();
    }

    public static function accueilScolariteInter($date1, $date2) #total scolarite date
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE  statut = 1  AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function accueilPaymentInter($id_ecole, $date1, $date2) #fonction calcul montant avec date
    {

        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE statut = 1 AND id_ecole = '$id_ecole' AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function Total($id_ecole)
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function TotalInter($id_ecole, $date1, $date2)
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND date_transaction BETWEEN '$date1' AND '$date2'");
        $query->execute();
        return $query->FetchAll();
    }

    public static function fraisEcolageInter($id_ecole, $date1, $date2) #total frais d'écolage date
    {

        global $db;
        $type = "FRAIS D\'ÉCOLAGE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = '$type' AND statut = 1  AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function TotalFraisEcolage($id_ecole)
    {

        global $db;
        $type = "FRAIS D\'ÉCOLAGE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = '$type' AND statut = 1 ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function fraisDecolage($id_ecole, $date1, $date2)
    {

        global $db;
        $type = "FRAIS D\'ÉCOLAGE";

        $query = $db->prepare("SELECT * FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND type = '$type'  AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function allFraisEcolage($id_ecole)
    {

        global $db;
        $type = "FRAIS D\'ÉCOLAGE";

        $query = $db->prepare("SELECT * FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND type = '$type' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function xtraInter($id_ecole, $date1, $date2) #total frais d'écolage date
    {

        global $db;
        $type = "FRAIS EXTRA SCOLAIRE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = '$type' AND statut = 1  AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function Totalxtra($id_ecole)
    {

        global $db;
        $type = "FRAIS EXTRA SCOLAIRE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = '$type' AND statut = 1 ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function xtra($id_ecole, $date1, $date2)
    {

        global $db;
        $type = "FRAIS EXTRA SCOLAIRE";

        $query = $db->prepare("SELECT * FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND type = '$type'  AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function allXtra($id_ecole)
    {

        global $db;
        $type = "FRAIS EXTRA SCOLAIRE";

        $query = $db->prepare("SELECT * FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND type = '$type' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }


    public static function wave()
    {

        global $db;

        $query = $db->prepare("SELECT SUM(frais_operateur) AS sum FROM payer WHERE mode_paiement = 'WAVE'  AND statut = 1");
        $query->execute();
        return $query->FetchAll();
    }

    public static function chiffre_daffaire_scolarite($id_ecole)
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE type = 'Frais scolaires' AND id_ecole = '$id_ecole' AND statut = 1");
        $query->execute();
        return $query->FetchAll();
    }

    public static function AccueilScolariteInt($id_ecole, $date1, $date2)
    {
        global $db;
        $type = "Frais scolaires";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = '$type' AND statut = 1 AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function orange()
    {

        global $db;

        $query = $db->prepare("SELECT SUM(frais_operateur) AS sum FROM payer WHERE mode_paiement = 'ORANGE MONEY'  AND statut = 1");
        $query->execute();
        return $query->FetchAll();
    }

    public static function chiffre_daffaire_transport($id_ecole, $date_debut = null, $date_fin = null)
    {
        global $db;

        $sql = "SELECT SUM(montant_initial) AS sum FROM payer 
                WHERE id_ecole = :id_ecole AND type = 'Transport' AND statut = 1";

        if ($date_debut && $date_fin) {
            $sql .= " AND date_transaction BETWEEN :date_debut AND :date_fin";
        }

        $query = $db->prepare($sql);
        $query->bindParam(':id_ecole', $id_ecole);

        if ($date_debut && $date_fin) {
            $query->bindParam(':date_debut', $date_debut);
            $query->bindParam(':date_fin', $date_fin);
        }

        $query->execute();
        return $query->fetchAll();
    }


    public static function mtn()
    {

        global $db;

        $query = $db->prepare("SELECT SUM(frais_eliah) AS sum FROM payer WHERE mode_paiement = 'MTN MOMO'  AND statut = 1");
        $query->execute();
        return $query->FetchAll();
    }

    public static function chiffre_daffaire_cantine($id_ecole)
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = 'Cantine'  AND statut = 1");
        $query->execute();
        return $query->FetchAll();
    }

    public static function chiffre_daffaire_extra($id_ecole)
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = 'Extra Scolaire'  AND statut = 1");
        $query->execute();
        return $query->FetchAll();
    }

    public static function paymentsFiltered($id_ecole, $date_debut = null, $date_fin = null)
    {
        global $db;

        $sql = "SELECT * FROM payer WHERE id_ecole = :id_ecole AND statut = 1";

        if ($date_debut && $date_fin) {
            $sql .= " AND DATE(date_transaction) BETWEEN :date_debut AND :date_fin";
        }

        $sql .= " ORDER BY date_transaction DESC";

        $query = $db->prepare($sql);
        $query->bindParam(':id_ecole', $id_ecole);

        if ($date_debut && $date_fin) {
            $query->bindParam(':date_debut', $date_debut);
            $query->bindParam(':date_fin', $date_fin);
        }

        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public static function getStatsByDateRange($merchant_id, $date_debut, $date_fin)
    {
        global $db;

        try {
            // Calcul des totaux pour la période sélectionnée
            $query = $db->prepare("SELECT 
                COALESCE(SUM(CASE WHEN status = 1 THEN montant ELSE 0 END), 0) as total_periode,
                COALESCE(SUM(CASE WHEN status = 1 AND DATE(date) = :date_fin THEN montant ELSE 0 END), 0) as total_aujourd_hui,
                COALESCE(SUM(CASE WHEN status = 1 AND DATE(date) = DATE_SUB(:date_fin, INTERVAL 1 DAY) THEN montant ELSE 0 END), 0) as total_hier
                FROM payer 
                WHERE merchant_id = :merchant_id 
                AND DATE(date) BETWEEN :date_debut AND :date_fin");

            $query->bindParam(":merchant_id", $merchant_id, PDO::PARAM_STR);
            $query->bindParam(":date_debut", $date_debut, PDO::PARAM_STR);
            $query->bindParam(":date_fin", $date_fin, PDO::PARAM_STR);
            $query->execute();

            $result = $query->fetch(PDO::FETCH_ASSOC);

            // Calcul des reversements pour la période sélectionnée
            $query_reversements = $db->prepare("SELECT 
                COALESCE(SUM(montant), 0) as total_reversements 
                FROM reversement 
                WHERE merchant_id = :merchant_id 
                AND etat = 'Approuvé'
                AND DATE(date) BETWEEN :date_debut AND :date_fin");

            $query_reversements->bindParam(":merchant_id", $merchant_id, PDO::PARAM_STR);
            $query_reversements->bindParam(":date_debut", $date_debut, PDO::PARAM_STR);
            $query_reversements->bindParam(":date_fin", $date_fin, PDO::PARAM_STR);
            $query_reversements->execute();

            $result_reversements = $query_reversements->fetch(PDO::FETCH_ASSOC);

            // Retourner les statistiques calculées
            return [
                'solde' => $result['total_periode'] - $result_reversements['total_reversements'],
                'reversements' => $result_reversements['total_reversements'],
                'aujourd_hui' => $result['total_aujourd_hui'],
                'hier' => $result['total_hier']
            ];
        } catch (PDOException $e) {
            // En cas d'erreur, retourner des valeurs par défaut
            return [
                'solde' => 0,
                'reversements' => 0,
                'aujourd_hui' => 0,
                'hier' => 0
            ];
        }
    }

    // Méthodes pour la page withdraw.view.php
    public static function getSoldeActuel($id_ecole)
    {
        global $db;

        // Calcul du total des paiements reçus
        $query_total = $db->prepare("SELECT COALESCE(SUM(montant_initial), 0) AS total FROM payer WHERE id_ecole = :id_ecole AND statut = 1");
        $query_total->execute(['id_ecole' => $id_ecole]);
        $total_paiements = $query_total->fetch(PDO::FETCH_OBJ)->total;

        // Calcul du total des reversements approuvés
        $query_reversements = $db->prepare("SELECT COALESCE(SUM(montant), 0) AS total FROM reversements WHERE id_ecole = :id_ecole AND statut = 1");
        $query_reversements->execute(['id_ecole' => $id_ecole]);
        $total_reversements = $query_reversements->fetch(PDO::FETCH_OBJ)->total;

        return $total_paiements - $total_reversements;
    }

    public static function getTotalReversement($id_ecole)
    {
        global $db;

        $query = $db->prepare("SELECT COALESCE(SUM(montant), 0) AS total FROM reversements WHERE id_ecole = :id_ecole AND statut = 1");
        $query->execute(['id_ecole' => $id_ecole]);
        return $query->fetch(PDO::FETCH_OBJ)->total;
    }

    public static function montantCollecteAuj($id_ecole)
    {
        global $db;

        $aujourd_hui = date('Y-m-d');
        $query = $db->prepare("SELECT COALESCE(SUM(montant_initial), 0) AS total FROM payer WHERE id_ecole = :id_ecole AND statut = 1 AND DATE(date_transaction) = :date");
        $query->execute(['id_ecole' => $id_ecole, 'date' => $aujourd_hui]);
        return $query->fetch(PDO::FETCH_OBJ)->total;
    }

    public static function montantCollecteHier($id_ecole)
    {
        global $db;

        $hier = date('Y-m-d', strtotime('-1 day'));
        $query = $db->prepare("SELECT COALESCE(SUM(montant_initial), 0) AS total FROM payer WHERE id_ecole = :id_ecole AND statut = 1 AND DATE(date_transaction) = :date");
        $query->execute(['id_ecole' => $id_ecole, 'date' => $hier]);
        return $query->fetch(PDO::FETCH_OBJ)->total;
    }
}
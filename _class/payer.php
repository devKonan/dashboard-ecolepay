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
        'annee_scolaire',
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

        $query = $db->prepare("SELECT * FROM payer WHERE  classe = '$classe' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'Frais scolaires' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function paiementCantine($id_ecole, $classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE  classe = '$classe' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'Cantine' AND id_ecole = '$id_ecole' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function paiementTransport($id_ecole, $classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE  classe = '$classe' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'Transport' AND id_ecole = '$id_ecole' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function paiementSortiesScolaires($id_ecole, $classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE  classe = '$classe' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'Sorties Scolaires' AND id_ecole = '$id_ecole' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function paiementKits($classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE  classe = '$classe' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'Kit Scolaire' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function paiementTenue($classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE  classe = '$classe' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'Tenues Scolaires' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }
    // tous les paiements de l'écoles
    public static function payments($id_ecole)
    {
        global $db;

        $query = $db->prepare("SELECT payer.*,
            tb_lkmdigital.telephone2 AS second_numero,
            tb_lkmdigital.matricule AS matricule_eleve,
            users.code_famille
            FROM payer
            LEFT JOIN tb_lkmdigital ON payer.id_eleve = tb_lkmdigital.id
            LEFT JOIN users ON payer.id_user = users.id_user
            WHERE payer.statut = 1 AND (payer.is_manuel = 0 OR payer.is_manuel IS NULL) AND payer.id_ecole = '$id_ecole'
            ORDER BY payer.id DESC ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function scolariteInter($id_ecole, $classe, $date1, $date2)
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND classe = '$classe' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'Frais scolaires' AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function cantineInter($id_ecole, $classe, $date1, $date2)
    {
        // ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND classe = '$classe' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'cantine' AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function transportInter($id_ecole, $classe, $date1, $date2)
    {
        // ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND classe = '$classe' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'transport' AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function totalScolarite($id_ecole, $classe)
    {
        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND classe = '$classe' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'Frais scolaires' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function totalCantine($id_ecole, $classe)
    {
        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND classe = '$classe' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'cantine' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function totalTransport($id_ecole, $classe)
    {
        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND classe = '$classe' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'transport' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function AccueilFraisXtra($id_ecole)
    {
        global $db;
        $type = "FRAIS EXTRA SCOLAIRE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole'  AND type = '$type' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)  ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function AccueilFraisXtraInter($id_ecole, $date1, $date2)
    {
        global $db;
        $type = "FRAIS EXTRA SCOLAIRE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole'  AND type = '$type' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function Cantine($id_ecole)
    {
        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = 'cantine' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function AccueilFraisEcolage($id_ecole)
    {

        global $db;
        $type = "FRAIS D\'ÉCOLAGE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND  type = '$type' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)");
        $query->execute();
        return $query->FetchAll();
    }

    public static function AccueilFraisEcolageInter($id_ecole, $date1, $date2)
    {

        global $db;
        $type = "FRAIS D\'ÉCOLAGE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND  type = '$type' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND date_transaction BETWEEN '$date1' AND '$date2'");
        $query->execute();
        return $query->FetchAll();
    }

    public static function accueilScolariteInter($date1, $date2) #total scolarite date
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE  statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)  AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function accueilPaymentInter($id_ecole, $date1, $date2) #fonction calcul montant avec date
    {

        global $db;

        $query = $db->prepare("SELECT * FROM payer WHERE statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND id_ecole = '$id_ecole' AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function Total($id_ecole)
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function TotalInter($id_ecole, $date1, $date2)
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND date_transaction BETWEEN '$date1' AND '$date2'");
        $query->execute();
        return $query->FetchAll();
    }

    public static function fraisEcolageInter($id_ecole, $date1, $date2) #total frais d'écolage date
    {

        global $db;
        $type = "FRAIS D\'ÉCOLAGE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = '$type' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)  AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function TotalFraisEcolage($id_ecole)
    {

        global $db;
        $type = "FRAIS D\'ÉCOLAGE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = '$type' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function fraisDecolage($id_ecole, $date1, $date2)
    {

        global $db;
        $type = "FRAIS D\'ÉCOLAGE";

        $query = $db->prepare("SELECT * FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = '$type'  AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function allFraisEcolage($id_ecole)
    {

        global $db;
        $type = "FRAIS D\'ÉCOLAGE";

        $query = $db->prepare("SELECT * FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = '$type' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function xtraInter($id_ecole, $date1, $date2) #total frais d'écolage date
    {

        global $db;
        $type = "FRAIS EXTRA SCOLAIRE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = '$type' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)  AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function Totalxtra($id_ecole)
    {

        global $db;
        $type = "FRAIS EXTRA SCOLAIRE";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = '$type' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function xtra($id_ecole, $date1, $date2)
    {

        global $db;
        $type = "FRAIS EXTRA SCOLAIRE";

        $query = $db->prepare("SELECT * FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = '$type'  AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function allXtra($id_ecole)
    {

        global $db;
        $type = "FRAIS EXTRA SCOLAIRE";

        $query = $db->prepare("SELECT * FROM payer WHERE id_ecole = '$id_ecole' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND type = '$type' ");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }


    public static function wave()
    {

        global $db;

        $query = $db->prepare("SELECT SUM(frais_operateur) AS sum FROM payer WHERE mode_paiement = 'WAVE'  AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)");
        $query->execute();
        return $query->FetchAll();
    }

    public static function chiffre_daffaire_scolarite($id_ecole)
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE type = 'Frais scolaires' AND id_ecole = '$id_ecole' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)");
        $query->execute();
        return $query->FetchAll();
    }

    public static function AccueilScolariteInt($id_ecole, $date1, $date2)
    {
        global $db;
        $type = "Frais scolaires";

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = '$type' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND date_transaction BETWEEN '$date1' AND '$date2' ");
        $query->execute();
        return $query->FetchAll();
    }

    public static function orange()
    {

        global $db;

        $query = $db->prepare("SELECT SUM(frais_operateur) AS sum FROM payer WHERE mode_paiement = 'ORANGE MONEY'  AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)");
        $query->execute();
        return $query->FetchAll();
    }

    public static function chiffre_daffaire_transport($id_ecole, $date_debut = null, $date_fin = null)
    {
        global $db;

        $sql = "SELECT SUM(montant_initial) AS sum FROM payer 
                WHERE id_ecole = :id_ecole AND type = 'Transport' AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)";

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

        $query = $db->prepare("SELECT SUM(frais_eliah) AS sum FROM payer WHERE mode_paiement = 'MTN MOMO'  AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)");
        $query->execute();
        return $query->FetchAll();
    }

    public static function chiffre_daffaire_cantine($id_ecole)
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = 'Cantine'  AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)");
        $query->execute();
        return $query->FetchAll();
    }

    public static function chiffre_daffaire_extra($id_ecole)
    {

        global $db;

        $query = $db->prepare("SELECT SUM(montant_initial) AS sum FROM payer WHERE id_ecole = '$id_ecole' AND type = 'Extra Scolaire'  AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)");
        $query->execute();
        return $query->FetchAll();
    }

    public static function paymentsFiltered($id_ecole, $date_debut = null, $date_fin = null)
    {
        global $db;

        $sql = "SELECT payer.*,
            tb_lkmdigital.telephone2 AS second_numero,
            tb_lkmdigital.matricule AS matricule_eleve,
            users.code_famille
            FROM payer
            LEFT JOIN tb_lkmdigital ON payer.id_eleve = tb_lkmdigital.id
            LEFT JOIN users ON payer.id_user = users.id_user
            WHERE payer.id_ecole = :id_ecole AND payer.statut = 1 AND (payer.is_manuel = 0 OR payer.is_manuel IS NULL)";

        if ($date_debut && $date_fin) {
            $sql .= " AND DATE(payer.date_transaction) BETWEEN :date_debut AND :date_fin";
        }

        $sql .= " ORDER BY payer.date_transaction DESC";

        $query = $db->prepare($sql);
        $query->bindParam(':id_ecole', $id_ecole);

        if ($date_debut && $date_fin) {
            $query->bindParam(':date_debut', $date_debut);
            $query->bindParam(':date_fin', $date_fin);
        }

        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public static function paymentsByAnneeScolaire($id_ecole, $annee_scolaire)
    {
        global $db;

        // Année scolaire démarre le 1er mai : ex. "2026-2027" → 2026-05-01 au 2027-04-30
        $parts      = explode('-', $annee_scolaire);
        $date_debut = $parts[0] . '-05-01';
        $date_fin   = $parts[1] . '-04-30';

        $sql = "SELECT payer.*,
            tb_lkmdigital.telephone2 AS second_numero,
            tb_lkmdigital.matricule AS matricule_eleve,
            users.code_famille
            FROM payer
            LEFT JOIN tb_lkmdigital ON payer.id_eleve = tb_lkmdigital.id
            LEFT JOIN users ON payer.id_user = users.id_user
            WHERE payer.id_ecole = :id_ecole
              AND payer.statut = 1
              AND (payer.is_manuel = 0 OR payer.is_manuel IS NULL)
              AND DATE(payer.date_transaction) BETWEEN :date_debut AND :date_fin
            ORDER BY payer.date_transaction DESC";

        $query = $db->prepare($sql);
        $query->bindParam(':id_ecole',    $id_ecole);
        $query->bindParam(':date_debut',  $date_debut);
        $query->bindParam(':date_fin',    $date_fin);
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
        $query_total = $db->prepare("SELECT COALESCE(SUM(montant_initial), 0) AS total FROM payer WHERE id_ecole = :id_ecole AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL)");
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
        $query = $db->prepare("SELECT COALESCE(SUM(montant_initial), 0) AS total FROM payer WHERE id_ecole = :id_ecole AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND DATE(date_transaction) = :date");
        $query->execute(['id_ecole' => $id_ecole, 'date' => $aujourd_hui]);
        return $query->fetch(PDO::FETCH_OBJ)->total;
    }

    public static function montantCollecteHier($id_ecole)
    {
        global $db;

        $hier = date('Y-m-d', strtotime('-1 day'));
        $query = $db->prepare("SELECT COALESCE(SUM(montant_initial), 0) AS total FROM payer WHERE id_ecole = :id_ecole AND statut = 1 AND (is_manuel = 0 OR is_manuel IS NULL) AND DATE(date_transaction) = :date");
        $query->execute(['id_ecole' => $id_ecole, 'date' => $hier]);
        return $query->fetch(PDO::FETCH_OBJ)->total;
    }

    /**
     * Calcule le total payé par service pour un élève donné.
     * Parse le JSON all_students/services pour les MULTI_PAIEMENT.
     * Cherche par id_eleve ET par nom/prénom (car l'id peut changer entre réinscriptions).
     * Retourne ['Scolarite' => montant, 'Cantine' => montant, 'Transport' => montant]
     */
    public static function totalPayeParEleve($id_eleve, $id_ecole, $annee_scolaire = null)
    {
        global $db;

        $totaux = [
            'Scolarite' => 0, 'Inscription' => 0, 'Cantine' => 0, 'Transport' => 0,
            'Internat' => 0, 'Kits Scolaires' => 0, 'Uniformes' => 0, 'Autres paiements' => 0,
        ];

        // Récupérer nom/prénom de l'élève pour matching alternatif
        $eleve = tb_lkmdigital::find($id_eleve);
        $nom_eleve = strtolower(trim($eleve->nom ?? ''));
        $prenom_eleve = strtolower(trim($eleve->prenom ?? ''));

        // Mapping des noms de services dans le JSON vers nos clés
        $service_map = [
            'scolarité' => 'Scolarite',
            'scolarite' => 'Scolarite',
            'frais scolaires' => 'Scolarite',
            'inscription' => 'Inscription',
            'cantine' => 'Cantine',
            'transport' => 'Transport',
            'internat' => 'Internat',
            'kits scolaires' => 'Kits Scolaires',
            'uniformes' => 'Uniformes',
            'autres paiements' => 'Autres paiements',
        ];

        // Déterminer la plage de dates pour l'année scolaire
        $sql = "SELECT * FROM payer WHERE id_ecole = :id_ecole AND statut = 1 AND (id_eleve = :id_eleve OR type = 'MULTI_PAIEMENT')";
        $params = ['id_ecole' => $id_ecole, 'id_eleve' => $id_eleve];

        if ($annee_scolaire) {
            // Ex: "2025-2026" -> du 2025-09-01 au 2026-08-31
            $parts = explode('-', $annee_scolaire);
            if (count($parts) == 2) {
                $date_debut = $parts[0] . '-09-01';
                $date_fin = $parts[1] . '-08-31';
                $sql .= " AND date_transaction BETWEEN :date_debut AND :date_fin";
                $params['date_debut'] = $date_debut;
                $params['date_fin'] = $date_fin;
            }
        }

        $q = $db->prepare($sql);
        $q->execute($params);
        $paiements = $q->fetchAll(PDO::FETCH_OBJ);

        foreach ($paiements as $p) {
            // Paiements simples (non MULTI) avec id_eleve direct
            if ($p->type !== 'MULTI_PAIEMENT' && (int)$p->id_eleve === (int)$id_eleve) {
                $type_lower = strtolower($p->type);
                foreach ($service_map as $key => $mapped) {
                    if (strpos($type_lower, $key) !== false) {
                        $totaux[$mapped] += (int)$p->montant_initial;
                        break;
                    }
                }
                continue;
            }

            // MULTI_PAIEMENT : parser le JSON all_students
            if ($p->type === 'MULTI_PAIEMENT' && !empty($p->all_students)) {
                $json = $p->all_students;
                $json = trim($json, '"');
                $json = str_replace('\\"', '"', $json);
                $students = json_decode($json, true);

                if (!is_array($students)) continue;

                foreach ($students as $st) {
                    // Match par id_eleve OU par nom+prénom (pour gérer les réinscriptions)
                    $match_id = ((int)($st['id_eleve'] ?? 0) === (int)$id_eleve);
                    $match_nom = (!empty($nom_eleve) && !empty($prenom_eleve)
                        && strtolower(trim($st['nom'] ?? '')) === $nom_eleve
                        && strtolower(trim($st['prenom'] ?? '')) === $prenom_eleve);

                    if (!$match_id && !$match_nom) continue;

                    if (isset($st['services']) && is_array($st['services'])) {
                        foreach ($st['services'] as $svc) {
                            $svc_name = strtolower($svc['name'] ?? '');
                            foreach ($service_map as $key => $mapped) {
                                if (strpos($svc_name, $key) !== false) {
                                    $totaux[$mapped] += (int)($svc['amount'] ?? 0);
                                    break;
                                }
                            }
                        }
                    }
                }
            }
        }

        return $totaux;
    }
}
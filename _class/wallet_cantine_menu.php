<?php
/**
 * Classe pour gérer le menu des plats de cantine (wallet_cantine_menu).
 * Ces plats sont utilisés par l'app ecolepay_business pour le débit du wallet parent.
 * Table: wallet_cantine_menu (id, id_ecole, nom, prix, actif)
 */
class wallet_cantine_menu extends spacework {

    public $fields = ['id_ecole', 'nom', 'prix', 'actif'];

    public function __construct() {
        parent::__construct();
    }

    /**
     * Liste des plats actifs pour une école
     */
    public static function listeByEcole($id_ecole) {
        global $db;
        $query = $db->prepare("SELECT * FROM wallet_cantine_menu WHERE id_ecole = :id_ecole AND actif = 1 ORDER BY nom ASC");
        $query->execute(['id_ecole' => $id_ecole]);
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Liste complète (actifs et inactifs) pour la gestion
     */
    public static function listeComplete($id_ecole) {
        global $db;
        $query = $db->prepare("SELECT * FROM wallet_cantine_menu WHERE id_ecole = :id_ecole ORDER BY actif DESC, nom ASC");
        $query->execute(['id_ecole' => $id_ecole]);
        return $query->fetchAll(PDO::FETCH_OBJ);
    }
}

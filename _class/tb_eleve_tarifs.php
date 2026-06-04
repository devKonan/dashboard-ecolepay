<?php
class tb_eleve_tarifs extends spacework
{
    public $fields = ['id_eleve', 'id_ecole', 'type', 'montant_total', 'annee_scolaire', 'date_add'];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Récupère les tarifs personnalisés d'un élève pour une année scolaire.
     * Retourne un tableau associatif type => montant, ou vide si aucun tarif perso.
     */
    public static function getByEleve($id_eleve, $id_ecole, $annee_scolaire = null)
    {
        global $db;
        $sql = "SELECT * FROM tb_eleve_tarifs WHERE id_eleve = :id_eleve AND id_ecole = :id_ecole";
        $params = ['id_eleve' => $id_eleve, 'id_ecole' => $id_ecole];

        if ($annee_scolaire) {
            $sql .= " AND annee_scolaire = :annee_scolaire";
            $params['annee_scolaire'] = $annee_scolaire;
        }

        $q = $db->prepare($sql);
        $q->execute($params);
        $rows = $q->fetchAll(PDO::FETCH_OBJ);

        $out = [];
        foreach ($rows as $r) {
            $out[$r->type] = $r;
        }
        return $out;
    }

    /**
     * Insère ou met à jour un tarif personnalisé pour un élève.
     */
    private static $TYPE_MAP = [
        'scolarite'        => 'Scolarite',
        'scolarité'        => 'Scolarite',
        'inscription'      => 'Inscription',
        'cantine'          => 'Cantine',
        'transport'        => 'Transport',
        'internat'         => 'Internat',
        'kits scolaires'   => 'Kits Scolaires',
        'kits_scolaires'   => 'Kits Scolaires',
        'uniformes'        => 'Uniformes',
        'autres paiements' => 'Autres paiements',
        'autres_paiements' => 'Autres paiements',
    ];

    public static function normalizeType($type)
    {
        $key = strtolower(trim($type));
        return self::$TYPE_MAP[$key] ?? $type;
    }

    public static function upsert($id_eleve, $id_ecole, $type, $montant_total, $annee_scolaire)
    {
        global $db;
        $type = self::normalizeType($type);
        $montant_total = (int) max(0, intval($montant_total));

        $q = $db->prepare("SELECT id FROM tb_eleve_tarifs WHERE id_eleve = :id_eleve AND id_ecole = :id_ecole AND type = :type AND annee_scolaire = :annee_scolaire LIMIT 1");
        $q->execute(['id_eleve' => $id_eleve, 'id_ecole' => $id_ecole, 'type' => $type, 'annee_scolaire' => $annee_scolaire]);
        $row = $q->fetch(PDO::FETCH_OBJ);

        if ($row) {
            $u = $db->prepare("UPDATE tb_eleve_tarifs SET montant_total = :montant_total WHERE id = :id");
            return $u->execute(['montant_total' => $montant_total, 'id' => $row->id]);
        } else {
            $t = new tb_eleve_tarifs;
            $t->id_eleve = $id_eleve;
            $t->id_ecole = $id_ecole;
            $t->type = $type;
            $t->montant_total = $montant_total;
            $t->annee_scolaire = $annee_scolaire;
            $t->date_add = date('Y-m-d H:i:s');
            return $t->add();
        }
    }

    /**
     * Supprime tous les tarifs personnalisés d'un élève pour un type et une année.
     */
    public static function deleteByEleve($id_eleve, $id_ecole, $type, $annee_scolaire)
    {
        global $db;
        $q = $db->prepare("DELETE FROM tb_eleve_tarifs WHERE id_eleve = :id_eleve AND id_ecole = :id_ecole AND type = :type AND annee_scolaire = :annee_scolaire");
        return $q->execute(['id_eleve' => $id_eleve, 'id_ecole' => $id_ecole, 'type' => $type, 'annee_scolaire' => $annee_scolaire]);
    }

    /**
     * Récupère le montant effectif pour un élève (perso si existe, sinon tarif classe).
     */
    public static function getMontantEffectif($id_eleve, $id_ecole, $classe, $type, $annee_scolaire)
    {
        $perso = self::getByEleve($id_eleve, $id_ecole, $annee_scolaire);
        $type_key = self::normalizeType($type);

        if (isset($perso[$type_key])) {
            return (int) $perso[$type_key]->montant_total;
        }

        $tarifs_classe = tb_tarifs::getByClasse($id_ecole, $classe);
        return isset($tarifs_classe[$type_key]) ? (int) $tarifs_classe[$type_key] : 0;
    }

    /**
     * Retourne l'id d'un tb_eleve_tarif existant, ou en crée un avec le montant_classe si absent.
     */
    public static function getOrCreateTarif($id_eleve, $id_ecole, $type, $montant_classe, $annee_scolaire)
    {
        global $db;
        $type = self::normalizeType($type);
        $montant = (int) max(0, $montant_classe);

        // INSERT IGNORE : ne plante pas si la contrainte UNIQUE déclenche un doublon
        $ins = $db->prepare("INSERT IGNORE INTO tb_eleve_tarifs (id_eleve, id_ecole, type, montant_total, annee_scolaire, date_add) VALUES (:id_eleve, :id_ecole, :type, :montant_total, :annee_scolaire, :date_add)");
        $ins->execute([
            'id_eleve'       => $id_eleve,
            'id_ecole'       => $id_ecole,
            'type'           => $type,
            'montant_total'  => $montant,
            'annee_scolaire' => $annee_scolaire,
            'date_add'       => date('Y-m-d H:i:s'),
        ]);

        // Récupérer l'id (qu'il vienne de l'INSERT ou d'un enregistrement existant)
        $q = $db->prepare("SELECT id FROM tb_eleve_tarifs WHERE id_eleve = :id_eleve AND id_ecole = :id_ecole AND type = :type AND annee_scolaire = :annee_scolaire LIMIT 1");
        $q->execute(['id_eleve' => $id_eleve, 'id_ecole' => $id_ecole, 'type' => $type, 'annee_scolaire' => $annee_scolaire]);
        $row = $q->fetch(PDO::FETCH_OBJ);
        return $row ? $row->id : null;
    }

    /**
     * Liste tous les élèves avec tarifs perso pour une école et année.
     */
    public static function listeByEcole($id_ecole, $annee_scolaire)
    {
        global $db;
        $q = $db->prepare("SELECT et.*, e.nom, e.prenom, e.classe
            FROM tb_eleve_tarifs et
            JOIN tb_lkmdigital e ON et.id_eleve = e.id
            WHERE et.id_ecole = :id_ecole AND et.annee_scolaire = :annee_scolaire
            ORDER BY e.classe, e.nom");
        $q->execute(['id_ecole' => $id_ecole, 'annee_scolaire' => $annee_scolaire]);
        return $q->fetchAll(PDO::FETCH_OBJ);
    }
}

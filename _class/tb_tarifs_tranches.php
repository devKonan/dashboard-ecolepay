<?php
class tb_tarifs_tranches extends spacework
{
    public $fields = ['id_ecole', 'classe', 'type', 'annee_scolaire', 'numero_tranche', 'libelle', 'montant', 'date_echeance', 'date_add'];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Récupère toutes les tranches globales pour une classe, type et année scolaire.
     */
    public static function getByClasse($id_ecole, $classe, $type, $annee_scolaire)
    {
        global $db;
        $q = $db->prepare("SELECT * FROM tb_tarifs_tranches
            WHERE id_ecole = :id_ecole AND classe = :classe AND type = :type AND annee_scolaire = :annee_scolaire
            ORDER BY numero_tranche ASC");
        $q->execute([
            'id_ecole'       => $id_ecole,
            'classe'         => $classe,
            'type'           => $type,
            'annee_scolaire' => $annee_scolaire,
        ]);
        return $q->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Remplace toutes les tranches globales d'une classe/type/année.
     * $tranches = [['libelle' => '1er versement', 'montant' => 50000, 'date_echeance' => '2025-10-15'], ...]
     */
    public static function saveTranches($id_ecole, $classe, $type, $annee_scolaire, $tranches)
    {
        global $db;

        // Supprimer les tranches existantes pour ce groupe
        $db->prepare("DELETE FROM tb_tarifs_tranches WHERE id_ecole = :id_ecole AND classe = :classe AND type = :type AND annee_scolaire = :annee_scolaire")
            ->execute(['id_ecole' => $id_ecole, 'classe' => $classe, 'type' => $type, 'annee_scolaire' => $annee_scolaire]);

        $numero = 1;
        foreach ($tranches as $tranche) {
            if ((int)$tranche['montant'] <= 0 || empty($tranche['date_echeance'])) continue;

            $t = new tb_tarifs_tranches;
            $t->id_ecole       = $id_ecole;
            $t->classe         = $classe;
            $t->type           = $type;
            $t->annee_scolaire = $annee_scolaire;
            $t->numero_tranche = $numero;
            $t->libelle        = trim($tranche['libelle'] ?? ($numero . 'er versement'));
            $t->montant        = (int) $tranche['montant'];
            $t->date_echeance  = $tranche['date_echeance'];
            $t->date_add       = date('Y-m-d H:i:s');
            $t->add();
            $numero++;
        }
        return true;
    }

    /**
     * Applique les tranches globales à TOUS les élèves de la classe pour ce type.
     * Crée automatiquement un tb_eleve_tarif si l'élève n'en a pas encore (utilise alors le tarif classe).
     * Ne touche pas aux tranches déjà payées.
     * Retourne le nombre d'élèves mis à jour.
     */
    public static function appliquerATousLesEleves($id_ecole, $classe, $type, $annee_scolaire)
    {
        global $db;

        // Récupérer les tranches globales de cette classe/type/année
        $tranches_globales = self::getByClasse($id_ecole, $classe, $type, $annee_scolaire);
        if (empty($tranches_globales)) return 0;

        // Construire la liste de tranches une seule fois
        $tranches = [];
        foreach ($tranches_globales as $tg) {
            $tranches[] = [
                'montant'       => $tg->montant,
                'date_echeance' => $tg->date_echeance,
            ];
        }

        // Récupérer TOUS les élèves de la classe (comparaison insensible à la casse)
        $q = $db->prepare("SELECT id FROM tb_lkmdigital WHERE id_ecole = :id_ecole AND LOWER(TRIM(classe)) = LOWER(TRIM(:classe))");
        $q->execute(['id_ecole' => $id_ecole, 'classe' => $classe]);
        $eleves = $q->fetchAll(PDO::FETCH_OBJ);

        if (empty($eleves)) return 0;

        // Récupérer le montant du tarif classe pour ce type (fallback)
        $tarifs_classe = tb_tarifs::getByClasse($id_ecole, $classe);
        $montant_classe = isset($tarifs_classe[$type]) ? (int) $tarifs_classe[$type] : 0;

        $nb_updated = 0;
        foreach ($eleves as $eleve) {
            // S'assurer que l'élève a un tb_eleve_tarif pour ce type/année
            $id_tarif = tb_eleve_tarifs::getOrCreateTarif(
                $eleve->id, $id_ecole, $type, $montant_classe, $annee_scolaire
            );
            if (!$id_tarif) continue;

            tb_eleve_tranches::saveTranches($id_tarif, $tranches);
            $nb_updated++;
        }

        return $nb_updated;
    }
}

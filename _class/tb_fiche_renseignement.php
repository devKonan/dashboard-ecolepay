<?php

class tb_fiche_renseignement extends spacework
{
    public $fields = ['id_ecole', 'nom_fichier', 'chemin_fichier', 'mime_type', 'taille', 'uploaded_by', 'date_upload'];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Récupère la fiche active d'une école (1 seule par école).
     */
    public static function getByEcole($id_ecole)
    {
        global $db;
        $q = $db->prepare("SELECT * FROM tb_fiche_renseignement WHERE id_ecole = :id_ecole LIMIT 1");
        $q->execute(['id_ecole' => $id_ecole]);
        return $q->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Remplace la fiche d'une école : supprime l'ancienne en DB (et son fichier)
     * puis insère la nouvelle. Retourne l'id inséré ou false.
     */
    public static function replaceForEcole($id_ecole, $nom_fichier, $chemin_fichier, $mime_type, $taille, $uploaded_by)
    {
        global $db;

        $ancienne = self::getByEcole($id_ecole);
        if ($ancienne) {
            $ancien_path = __DIR__ . '/../' . $ancienne->chemin_fichier;
            if (is_file($ancien_path)) {
                @unlink($ancien_path);
            }
            $del = $db->prepare("DELETE FROM tb_fiche_renseignement WHERE id = :id");
            $del->execute(['id' => $ancienne->id]);
        }

        $ins = $db->prepare("INSERT INTO tb_fiche_renseignement
            (id_ecole, nom_fichier, chemin_fichier, mime_type, taille, uploaded_by, date_upload)
            VALUES (:id_ecole, :nom_fichier, :chemin_fichier, :mime_type, :taille, :uploaded_by, :date_upload)");
        $ok = $ins->execute([
            'id_ecole' => $id_ecole,
            'nom_fichier' => $nom_fichier,
            'chemin_fichier' => $chemin_fichier,
            'mime_type' => $mime_type,
            'taille' => $taille,
            'uploaded_by' => $uploaded_by,
            'date_upload' => date('Y-m-d H:i:s'),
        ]);

        return $ok ? $db->lastInsertId() : false;
    }

    /**
     * Supprime la fiche d'une école (DB + fichier physique).
     */
    public static function deleteForEcole($id_ecole)
    {
        global $db;
        $fiche = self::getByEcole($id_ecole);
        if (!$fiche) return false;

        $path = __DIR__ . '/../' . $fiche->chemin_fichier;
        if (is_file($path)) {
            @unlink($path);
        }

        $q = $db->prepare("DELETE FROM tb_fiche_renseignement WHERE id = :id");
        return $q->execute(['id' => $fiche->id]);
    }
}

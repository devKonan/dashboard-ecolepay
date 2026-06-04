<?php
//Genéré pour gérer les congés

class tb_conges extends spacework
{

    public $fields = ['libelle', 'date_debut', 'date_fin', 'id_ecole', 'date_add'];

    public function __construct()
    {

        parent::__construct();
    }

    public static function ListeConges($id_ecole)
    {
        global $db;
        $query = $db->prepare("SELECT * FROM tb_conges WHERE id_ecole = '$id_ecole' ORDER BY date_debut DESC");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }
}
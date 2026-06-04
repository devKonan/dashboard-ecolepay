<?php
//Genéré par GeneratorClassV4.0.0 le 04-04-2023 à 09:24:59

class tb_matiere extends spacework
{

    public $fields = ['libelle', 'classe', 'date_add'];

    public function __construct()
    {

        parent::__construct();
    }

    public static function matiereslist($classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM tb_matiere WHERE  classe = '$classe' ORDER BY id DESC");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }
}

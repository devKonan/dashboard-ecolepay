<?php
//Genéré par GeneratorClassV4.0.0 le 03-04-2023 à 16:40:56

class tb_prof extends spacework
{

    public $fields = ['nom', 'prenom', 'email', 'telephone', 'matiere', 'classe', 'date_add'];

    public function __construct()
    {

        parent::__construct();
    }

    public static function proflist($classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM tb_prof WHERE  classe = '$classe' ORDER BY id DESC");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }
}

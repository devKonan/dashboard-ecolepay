<?php
//Genéré par GeneratorClassV4.0.0 le 04-04-2023 à 13:32:25

class tb_examen extends spacework
{

    public $fields = ['semestre', 'matiere', 'date', 'heure_debut', 'heure_fin', 'classe', 'date_add'];

    public function __construct()
    {

        parent::__construct();
    }

    public static function examlist($classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM tb_examen WHERE  classe = '$classe' ORDER BY id DESC");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }
}

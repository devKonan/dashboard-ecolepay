<?php 
  //Genéré par GeneratorClassV4.0.0 le 14-09-2022 à 23:59:37

     class transport extends spacework {

        public $fields=['libelle','montant','id_classe','classe'];

        public function __construct(){

            parent::__construct();
        }
        public static function liste($id_classe)
    {
        global $db;

        $query=$db->prepare("SELECT * FROM transport WHERE id_classe = $id_classe");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }
    }
<?php 
  //Genéré par GeneratorClassV4.0.0 le 04-04-2023 à 13:32:28

     class tb_devoirs extends spacework {

        public $fields=['semestre','matiere','date','heure_debut','heure_fin','classe','date_add'];

        public function __construct(){

            parent::__construct();
        }

        public static function devoirlist($classe)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM tb_devoirs WHERE  classe = '$classe' ORDER BY id DESC");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }
    }
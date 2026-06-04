<?php 
  //Genéré par GeneratorClassV4.0.0 le 06-04-2023 à 16:20:19

     class tb_emploidutemps extends spacework {

        public $fields=['semestre','classe','matiere','jour','prof','heure_debut','heure_fin','date_add'];

        public function __construct(){

            parent::__construct();
        }

        public static function list($classe,$jour)
    {
        global $db;

        $query = $db->prepare("SELECT * FROM tb_emploidutemps WHERE  classe = '$classe' AND jour = '$jour' ORDER BY id DESC");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }
    }
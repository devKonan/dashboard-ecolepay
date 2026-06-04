<?php 
  //Genéré par GeneratorClassV4.0.0 le 27-03-2023 à 00:05:50

     class tb_lkmdigital extends spacework {

        public $fields=['id_ecole','matricule','nom','prenom','date_naissance','lieu_naissance','classe','telephone'];

        public function __construct(){

            parent::__construct();
        }

        public static function ListeEleves($id_ecole)
        {
            global $db;
            $query = $db->prepare("SELECT * FROM tb_lkmdigital WHERE id_ecole = '$id_ecole' ORDER BY id DESC");
            $query->execute();
            return $query->FetchAll(PDO::FETCH_OBJ);
        }
    }
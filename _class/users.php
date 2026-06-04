<?php 
  //Genéré par GeneratorClassV4.0.0 le 20-12-2022 à 18:12:45

     class users extends spacework {

        public $fields=['id_user','nom','prenom','email','telephone','password','date_ajout'];

        public function __construct(){

            parent::__construct();
        }

        public static function ParentsEcole($id_ecole)
        {
            global $db;
            $query = $db->prepare("
                SELECT DISTINCT u.*
                FROM users u
                INNER JOIN tb_lkmdigital e ON u.telephone = e.telephone AND e.id_ecole = :id_ecole
                ORDER BY u.nom ASC
            ");
            $query->execute(['id_ecole' => $id_ecole]);
            return $query->FetchAll(PDO::FETCH_OBJ);
        }
    }
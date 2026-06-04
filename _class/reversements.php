<?php 
  //Genéré par GeneratorClassV4.0.0 le 29-08-2025 à 15:20:21

     class reversements extends spacework {

        public $fields=['id_ecole','montant','date_demande','statut','date_approbation','note'];

        public function __construct(){

            parent::__construct();
        }
        
        public static function getReversements($id_ecole)
            {
                global $db;
        
                $query=$db->prepare("SELECT * FROM reversements WHERE id_ecole = '$id_ecole' ORDER BY id DESC ");
                $query->execute();
                return $query->FetchAll(PDO::FETCH_OBJ);
            }
    }
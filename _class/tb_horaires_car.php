<?php 
  //Classe pour gérer les horaires du car

     class tb_horaires_car extends spacework {

        public $fields=['heure_montee','heure_descente','id_ecole','date_add'];

        public function __construct(){

            parent::__construct();
        }

        public static function ListeHoraires($id_ecole, $classe = null)
        {
            global $db;
            
            // Toujours récupérer les horaires par id_ecole uniquement (horaires généraux pour l'école)
            $query = $db->prepare("SELECT * FROM tb_horaires_car WHERE id_ecole = '$id_ecole' ORDER BY id DESC");
            $query->execute();
            return $query->FetchAll(PDO::FETCH_OBJ);
        }
    }


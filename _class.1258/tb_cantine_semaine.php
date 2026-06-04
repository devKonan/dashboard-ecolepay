<?php 
  //Classe pour gérer la cantine par jour de la semaine

     class tb_cantine_semaine extends spacework {

        public $fields=['jour','menu','id_ecole','date_add'];

        public function __construct(){

            parent::__construct();
        }

        public static function ListeMenus($id_ecole, $jour = null)
        {
            global $db;
            
            if ($jour) {
                $query = $db->prepare("SELECT * FROM tb_cantine_semaine WHERE id_ecole = '$id_ecole' AND jour = '$jour' ORDER BY id DESC");
            } else {
                $query = $db->prepare("SELECT * FROM tb_cantine_semaine WHERE id_ecole = '$id_ecole' ORDER BY jour ASC, id DESC");
            }
            $query->execute();
            return $query->FetchAll(PDO::FETCH_OBJ);
        }

        public static function getMenuByJour($id_ecole, $jour)
        {
            global $db;
            
            $query = $db->prepare("SELECT * FROM tb_cantine_semaine WHERE id_ecole = '$id_ecole' AND jour = '$jour' ORDER BY id DESC LIMIT 1");
            $query->execute();
            $result = $query->Fetch(PDO::FETCH_OBJ);
            return $result ? $result->menu : '';
        }
    }


<?php 
  //Genéré par GeneratorClassV4.0.0 le 18-03-2021 à 13:13:33

     class super_user extends spacework {

        public $fields=['first_name','avatar','email','login','password','date_add','active','role','id_ecole','status'];

        public function __construct(){

            parent::__construct();
        }


        public static function connexion($login,$password){

        	global $db;

            $requete=$db->prepare(" SELECT `id` FROM super_user WHERE login=:login AND password=:password AND status=1 AND active=1");
            $requete->execute(["login"=>$login,"password"=>hash('ripemd160', $password)]);

            return $requete->FetchColumn();            
        }

        public static function adminEcole($login,$password){

        	global $db;

            $requete=$db->prepare(" SELECT `id` FROM super_user WHERE login=:login AND password=:password AND status=1 AND active=1");
            $requete->execute(["login"=>$login,"password"=>hash('ripemd160', $password)]);

            return $requete->FetchColumn();            
        }

        public static function ListeSuperUser($id_ecole){
            global $db;
            $requete=$db->prepare("SELECT * FROM super_user WHERE id_ecole=:id_ecole");
            $requete->execute(["id_ecole"=>$id_ecole]);
            return $requete->FetchAll(PDO::FETCH_OBJ);
        }
        public static function deconnexion(){

           unset($_SESSION['IdSuper_user']);
           return true;
        }
    }
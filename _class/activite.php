<?php 
  //Genéré par GeneratorClassV4.0.0 le 18-03-2022 à 10:49:14

     class activite extends spacework {

        public $fields=['libelle','type','img','description','montant','date_ajout','super_user_id','date','lieu'];



       public function __construct($id=null){
           $this->bd=$db = new PDO("mysql:host=".SERVER.";dbname=".DB, USER, PASSWORD);
           $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

           if ($id!=null) {
               $requete=$this->bd->prepare("SELECT * FROM activite WHERE id=:id");
               $requete->execute(["id"=>$id]);
               $resultats=$requete->FetchAll();
               foreach ($resultats as $value) {
                   $this->id= $value["id"];
                   $this->libelle= $value["libelle"];
                   $this->type= $value["type"];
                   $this->img= $value["img"];
                   $this->description= $value["description"];
                   $this->montant= $value["montant"];
                   $this->date_ajout= $value["date_ajout"];
                   $this->date= $value["date"];
                   $this->lieu= $value["lieu"];
                 
               }
           }
       }
        
       public static function ListeActiviteEvenement(){
   
        $bd  = new PDO("mysql:host=".SERVER.";dbname=".DB, USER, PASSWORD);
        $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $requete=$bd->prepare(" SELECT * FROM activite WHERE Type = 'Evenement' ORDER BY id DESC");
        $requete->execute();
        return $requete->FetchAll();    
        

              
    }

    public static function ListeActiviteProgramme(){
   
        $bd  = new PDO("mysql:host=".SERVER.";dbname=".DB, USER, PASSWORD);
        $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $requete=$bd->prepare(" SELECT * FROM activite WHERE Type = 'Programme' ORDER BY id DESC");
        $requete->execute();
        return $requete->FetchAll();    
        

              
    }

    public static function ListeActiviteMediatheque(){
   
        $bd  = new PDO("mysql:host=".SERVER.";dbname=".DB, USER, PASSWORD);
        $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $requete=$bd->prepare(" SELECT * FROM activite WHERE Type = 'Mediatheque' ORDER BY id DESC");
        $requete->execute();
        return $requete->FetchAll();    
        

              
    }

    public static function ListeActiviteDons(){
   
        $bd  = new PDO("mysql:host=".SERVER.";dbname=".DB, USER, PASSWORD);
        $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $requete=$bd->prepare(" SELECT * FROM activite WHERE Type = 'Dons' ORDER BY id DESC");
        $requete->execute();
        return $requete->FetchAll();    
        

              
    }
        
    

        public static function ListeActivite(){
   
        	$bd  = new PDO("mysql:host=".SERVER.";dbname=".DB, USER, PASSWORD);
            $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
            $requete=$bd->prepare(" SELECT * FROM activite ORDER BY id DESC");
    		$requete->execute();
            return $requete->FetchAll();    
            

                  
        }
        public function ModifierActivite(){

            $requete = $this->bd->prepare("UPDATE activite SET libelle=:libelle ,type=:type ,img=:img ,description=:description,montant=:montant,date_ajout=:date_ajout ,date=:date ,lieu=:lieu WHERE id=$this->id ");
                 $requete->bindValue(':libelle', strip_tags($this->libelle));
                 $requete->bindValue(':type', strip_tags($this->type));
                 $requete->bindValue(':img', strip_tags($this->img));
                 $requete->bindValue(':description', strip_tags($this->description));
                 $requete->bindValue(':montant', strip_tags($this->montant));
                 $requete->bindValue(':date_ajout', strip_tags($this->date_ajout));
                 $requete->bindValue(':date', strip_tags($this->date));
                 $requete->bindValue(':lieu', strip_tags($this->lieu));
                 
  
             return $requete->execute();
            }

        public static function SupprimerActivite($id){

            $bd  = new PDO("mysql:host=".SERVER.";dbname=".DB, USER, PASSWORD);
            $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
                $requete=$bd->prepare(" DELETE FROM activite WHERE id=:id");
                
                return $requete->execute(["id"=>$id]);            
            }
    }
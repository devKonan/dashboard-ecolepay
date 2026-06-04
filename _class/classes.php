<?php 
  //Genéré par GeneratorClassV4.0.0 le 16-08-2022 à 12:05:13

class classes extends spacework {
    public $fields=['id_ecole','classe','date_ajout'];

    public function __construct($id=null)
    {
        $this->bd=$db = new PDO("mysql:host=".SERVER.";dbname=".DB, USER, PASSWORD);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


        if ($id!=null) {
            $requete=$this->bd->prepare("SELECT * FROM classes WHERE id=:id");
            $requete->execute(["id"=>$id]);
            $resultats=$requete->FetchAll();
            foreach ($resultats as $value) {
                $this->id= $value["id"];
                $this->annee_scolaire= $value["annee_scolaire"];
                $this->classe= $value["classe"];
                $this->date_ajout= $value["date_ajout"];
            }
        }
    }


    public static function ListeClasses($id_ecole)
    {
        global $db;

        $query=$db->prepare("SELECT * FROM classes WHERE id_ecole = '$id_ecole' ORDER BY id DESC");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public function ModifierClasses(){

        $requete = $this->bd->prepare("UPDATE classes SET annee_scolaire=:annee_scolaire,classe=:classe,date_ajout=:date_ajout WHERE id=$this->id ");
             $requete->bindValue(':annee_scolaire', strip_tags($this->annee_scolaire));
             $requete->bindValue(':classe', strip_tags($this->classe));
             $requete->bindValue(':date_ajout', strip_tags($this->date_ajout));

         return $requete->execute();
        }
}

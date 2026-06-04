<?php 
  //Genéré par GeneratorClassV4.0.0 le 07-09-2022 à 15:46:18

     class scolarite extends spacework {

        public $fields=['libelle','montant','id_classe','classe'];

        public function __construct($id=null)
    {
        $this->bd=$db = new PDO("mysql:host=".SERVER.";dbname=".DB, USER, PASSWORD);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


        if ($id!=null) {
            $requete=$this->bd->prepare("SELECT * FROM scolarite WHERE id=:id");
            $requete->execute(["id"=>$id]);
            $resultats=$requete->FetchAll();
            foreach ($resultats as $value) {
                $this->id= $value["id"];
                $this->libelle= $value["libelle"];
                $this->montant= $value["montant"];
                $this->choisir= $value["choisir"];
                $this->id_classe= $value["id_classe"];
                $this->classe= $value["classe"];

            }
        }
    }

    public static function liste($id_classe)
    {
        global $db;

        $query=$db->prepare("SELECT * FROM scolarite WHERE id_classe = $id_classe");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }
    }
<?php 
  class tb_tarifs extends spacework {
    public $fields=['type','montant','classe','id_ecole','date_add'];
    public function __construct(){ parent::__construct(); }

    public static function getByClasse($id_ecole, $classe){
      global $db; $q=$db->prepare("SELECT * FROM tb_tarifs WHERE id_ecole = :id_ecole AND classe = :classe");
      $q->execute(['id_ecole'=>$id_ecole,'classe'=>$classe]);
      $rows=$q->fetchAll(PDO::FETCH_OBJ); $out=['Scolarite'=>0,'Cantine'=>0,'Transport'=>0];
      foreach($rows as $r){ $key=ucfirst(strtolower($r->type)); if(isset($out[$key])) $out[$key]=$r->montant; }
      return $out;
    }

    public static function upsert($id_ecole, $classe, $type, $montant){
      global $db; $type=ucfirst(strtolower($type));
      $montant = (int) max(0, intval($montant));
      $q=$db->prepare("SELECT id FROM tb_tarifs WHERE id_ecole=:id_ecole AND classe=:classe AND type=:type LIMIT 1");
      $q->execute(['id_ecole'=>$id_ecole,'classe'=>$classe,'type'=>$type]);
      $row=$q->fetch(PDO::FETCH_OBJ);
      if($row){
        $u=$db->prepare("UPDATE tb_tarifs SET montant=:montant WHERE id=:id");
        return $u->execute(['montant'=>$montant,'id'=>$row->id]);
      } else {
        $t=new tb_tarifs; $t->type=$type; $t->montant=$montant; $t->classe=$classe; $t->id_ecole=$id_ecole; $t->date_add=date('Y-m-d H:i:s');
        return $t->add();
      }
    }
  }



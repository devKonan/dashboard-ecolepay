<?php
  class tb_tarifs extends spacework {
    public $fields=['type','montant','classe','id_ecole','affectation','date_add'];
    public function __construct(){ parent::__construct(); }

    // Tous les types de services disponibles
    public static $ALL_TYPES = [
      'Scolarite', 'Inscription', 'Cantine', 'Transport',
      'Internat', 'Kits Scolaires', 'Uniformes', 'Autres paiements'
    ];

    public static function getByClasse($id_ecole, $classe, $affectation = 'affecte'){
      global $db;
      $q=$db->prepare("SELECT * FROM tb_tarifs WHERE id_ecole = :id_ecole AND classe = :classe AND affectation = :affectation");
      $q->execute(['id_ecole'=>$id_ecole,'classe'=>$classe,'affectation'=>$affectation]);
      $rows=$q->fetchAll(PDO::FETCH_OBJ);
      $out = [];
      foreach(self::$ALL_TYPES as $t) { $out[$t] = 0; }
      foreach($rows as $r){ $key = $r->type; if(isset($out[$key])) $out[$key] = $r->montant; }
      return $out;
    }

    public static function upsert($id_ecole, $classe, $type, $montant, $affectation = 'affecte'){
      global $db;
      try {
        $montant = (int) max(0, intval($montant));
        $q=$db->prepare("SELECT id FROM tb_tarifs WHERE id_ecole=:id_ecole AND classe=:classe AND type=:type AND affectation=:affectation LIMIT 1");
        $q->execute(['id_ecole'=>$id_ecole,'classe'=>$classe,'type'=>$type,'affectation'=>$affectation]);
        $row=$q->fetch(PDO::FETCH_OBJ);
        if($row){
          $u=$db->prepare("UPDATE tb_tarifs SET montant=:montant WHERE id=:id");
          $result = $u->execute(['montant'=>$montant,'id'=>$row->id]);
          return $result ? true : ['error' => 'UPDATE failed: ' . json_encode($db->errorInfo())];
        } else {
          $t=new tb_tarifs; $t->type=$type; $t->montant=$montant; $t->classe=$classe; $t->id_ecole=$id_ecole; $t->affectation=$affectation; $t->date_add=date('Y-m-d H:i:s');
          $result = $t->add();
          return $result ? true : ['error' => 'INSERT failed: ' . json_encode($db->errorInfo())];
        }
      } catch (PDOException $e) {
        return ['error' => $e->getMessage()];
      }
    }
  }

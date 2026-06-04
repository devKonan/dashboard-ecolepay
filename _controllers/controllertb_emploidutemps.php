<?php
    #Genéré par GeneratorClassV4.0.0 le 06-04-2023 à 16:20:19

    session_start();
    include "../_class/config.php";
    include "../_constantes/constantes.php";
    include "../_functions/functions.php";

    spl_autoload_register(function($class){
        include "../_class/".$class.".php";
    });

    extract($_GET);

    function add_tb_emploidutemps(){
        header('Content-Type: application/json; charset=utf-8');
        
        $requireds=[];

        if(count(required($_POST,$requireds))==0){

            $tb_emploidutemps = new tb_emploidutemps;

            $tb_emploidutemps->semestre=$_POST["semestre"];
            $tb_emploidutemps->classe=$_POST["classe"];
            $tb_emploidutemps->matiere=$_POST["matiere"];
            $tb_emploidutemps->jour=$_POST["jour"];
            $tb_emploidutemps->prof=$_POST["prof"];
            $tb_emploidutemps->heure_debut=$_POST["heure_debut"];
            $tb_emploidutemps->heure_fin=$_POST["heure_fin"];
            if (isset($_POST["id_ecole"])) {
                $tb_emploidutemps->id_ecole = $_POST["id_ecole"];
            }
            $tb_emploidutemps->date_add=date('Y-m-d H:i:s');


            if($tb_emploidutemps->add()){

                echo json_encode(["message"=>"Ajout effectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de l'ajout veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
    }

    function update_tb_emploidutemps(){
        header('Content-Type: application/json; charset=utf-8');
        
        $requireds=[];
        
        if(count(required($_POST,$requireds))==0){

            $tb_emploidutemps = tb_emploidutemps::find($_POST["id"]);

            $tb_emploidutemps->semestre=$_POST["semestre"];
            $tb_emploidutemps->classe=$_POST["classe"];
            $tb_emploidutemps->matiere=$_POST["matiere"];
            $tb_emploidutemps->jour=$_POST["jour"];
            $tb_emploidutemps->prof=$_POST["prof"];
            $tb_emploidutemps->heure_debut=$_POST["heure_debut"];
            $tb_emploidutemps->heure_fin=$_POST["heure_fin"];
            if (isset($_POST["id_ecole"])) {
                $tb_emploidutemps->id_ecole = $_POST["id_ecole"];
            }
            $tb_emploidutemps->date_add=date('Y-m-d H:i:s');


            if($tb_emploidutemps->update()){

                echo json_encode(["message"=>"Modification effectuée avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de la modification veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
        
    }

    function delete_tb_emploidutemps(){
        header('Content-Type: application/json; charset=utf-8');
        
        $id = $_POST["id"];

        if(!isset($id))
            routes::index();

        if(tb_emploidutemps::delete($id)){

            echo json_encode(["message"=>"Suppresion effectuée avec succès","status"=>"success"]);
        }else{

            echo json_encode(["message"=>"Echec de la suppression","status"=>"error"]);
        }
    
    }

    if (function_exists($function)) {
    
        $function();

    }else{
    
        routes::index();
    }

    
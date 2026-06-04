<?php
    #Contrôleur pour gérer la cantine par jour de la semaine

    session_start();
    include "../_class/config.php";
    include "../_constantes/constantes.php";
    include "../_functions/functions.php";

    spl_autoload_register(function($class){
        include "../_class/".$class.".php";
    });

    extract($_GET);

    function add_tb_cantine_semaine(){
        header('Content-Type: application/json; charset=utf-8');
        
        $requireds=[];

        if(count(required($_POST,$requireds))==0){

            $tb_cantine_semaine = new tb_cantine_semaine;

            $tb_cantine_semaine->jour=$_POST["jour"];
            $tb_cantine_semaine->menu=$_POST["menu"];
            $tb_cantine_semaine->id_ecole=$_POST["id_ecole"];
            $tb_cantine_semaine->date_add=date('Y-m-d H:i:s');

            if($tb_cantine_semaine->add()){

                echo json_encode(["message"=>"Menu de la cantine ajouté avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de l'ajout veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
    }

    function update_tb_cantine_semaine(){

        header('Content-Type: application/json; charset=utf-8');
        $requireds=[];
        
        if(count(required($_POST,$requireds))==0){

            $tb_cantine_semaine = tb_cantine_semaine::find($_POST["id"]);

            $tb_cantine_semaine->jour=$_POST["jour"];
            $tb_cantine_semaine->menu=$_POST["menu"];
            $tb_cantine_semaine->id_ecole=$_POST["id_ecole"];

            if($tb_cantine_semaine->update()){

                echo json_encode(["message"=>"Modification effectuée avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de la modification veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
        
    }

    function delete_tb_cantine_semaine(){

        header('Content-Type: application/json; charset=utf-8');
        $id = $_POST["id"];

        if(!isset($id))
            routes::index();

        if(tb_cantine_semaine::delete($id)){

            echo json_encode(["message"=>"Suppression effectuée avec succès","status"=>"success"]);
        }else{

            echo json_encode(["message"=>"Echec de la suppression","status"=>"error"]);
        }
    
    }

    if (function_exists($function)) {
    
        $function();

    }else{
    
        routes::index();
    }

    


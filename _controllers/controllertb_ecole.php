<?php
    #Genéré par GeneratorClassV4.0.0 le 06-05-2025 à 14:56:49

    session_start();
    include "../_class/config.php";
    include "../_constantes/constantes.php";
    include "../_functions/functions.php";

    spl_autoload_register(function($class){
        include "../_class/".$class.".php";
    });

    extract($_GET);

    function add_tb_ecole(){

        $requireds=[];

        if(count(required($_POST,$requireds))==0){

            $tb_ecole = new tb_ecole;

            $tb_ecole->code=$_POST["code"];
            $tb_ecole->nom=$_POST["nom"];
            $tb_ecole->logo=$_POST["logo"];
            $tb_ecole->abonnement=$_POST["abonnement"];
            $tb_ecole->date_add=$_POST["date_add"];


            if($tb_ecole->add()){

                echo json_encode(["message"=>"Ajout éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de l'ajout veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
    }

    function update_tb_ecole(){

        $requireds=[];
        
        if(count(required($_POST,$requireds))==0){

            $tb_ecole = tb_ecole::find($_POST["id"]);

            $tb_ecole->code=$_POST["code"];
            $tb_ecole->nom=$_POST["nom"];
            $tb_ecole->logo=$_POST["logo"];
            $tb_ecole->abonnement=$_POST["abonnement"];
            $tb_ecole->date_add=$_POST["date_add"];


            if($tb_ecole->update()){

                echo json_encode(["message"=>"Mofdification éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de la mofdification veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
        
    }

    function delete_tb_ecole(){

        $id = $_GET["id"];

        if(!isset($id))
            routes::index();

        if(tb_ecole::delete($id)){

            echo json_encode(["message"=>"Suppresion éffectué avec succès","status"=>"success"]);
        }else{

            echo json_encode(["message"=>"Echec de la suppression","status"=>"error"]);
        }
    
    }

    if (function_exists($function)) {
    
        $function();

    }else{
    
        routes::index();
    }

    
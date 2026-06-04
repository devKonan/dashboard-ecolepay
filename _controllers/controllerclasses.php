<?php
    #Genéré par GeneratorClassV4.0.0 le 16-08-2022 à 12:05:13

    session_start();
    include "../_class/config.php";
    include "../_constantes/constantes.php";
    include "../_functions/functions.php";

    spl_autoload_register(function($class){
        include "../_class/".$class.".php";
    });

    extract($_GET);

    function add_classes(){

        $requireds=[];

        if(count(required($_POST,$requireds))==0){

            $classes = new classes;

            $classes->id_ecole=$_POST["id_ecole"];
            $classes->classe=$_POST["classe"];
            $classes->date_ajout=date('Y-m-d H:i:s');


            if($classes->add()){

                echo json_encode(["message"=>"Ajout éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de l'ajout veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
    }

    function update_classes(){
        ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);

        $requireds=[];
        
        if(count(required($_POST,$requireds))==0){

            $classes = classes::find($_POST["id"]);

            $classes->annee_scolaire=$_POST["annee_scolaire"];
            $classes->classe=$_POST["classe"];
            $classes->id_ecole=$_POST["id_ecole"];
            
            $classes->date_ajout=date('Y-m-d H:i:s');


            if($classes->ModifierClasses()){

                echo json_encode(["message"=>"Modification effectuée avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de la modification veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
        
    }

    function delete_classes(){

        $id = $_POST["id"];

        if(!isset($id))
            routes::index();

        if(classes::delete($id)){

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

    
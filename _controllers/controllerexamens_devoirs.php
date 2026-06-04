<?php
    #Genéré par GeneratorClassV4.0.0 le 23-03-2023 à 16:29:02

    session_start();
    include "../_class/config.php";
    include "../_constantes/constantes.php";
    include "../_functions/functions.php";

    spl_autoload_register(function($class){
        include "../_class/".$class.".php";
    });

    extract($_GET);

    function add_examens_devoirs(){

        $requireds=[];

        if(count(required($_POST,$requireds))==0){

            $examens_devoirs = new examens_devoirs;

            $examens_devoirs->classe=$_POST["classe"];
            $examens_devoirs->type=$_POST["type"];
            $examens_devoirs->libelle=$_POST["libelle"];
            $examens_devoirs->date=$_POST["date"];
            $examens_devoirs->date_add=$_POST["date_add"];


            if($examens_devoirs->add()){

                echo json_encode(["message"=>"Ajout éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de l'ajout veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
    }

    function update_examens_devoirs(){

        $requireds=[];
        
        if(count(required($_POST,$requireds))==0){

            $examens_devoirs = examens_devoirs::find($_POST["id"]);

            $examens_devoirs->classe=$_POST["classe"];
            $examens_devoirs->type=$_POST["type"];
            $examens_devoirs->libelle=$_POST["libelle"];
            $examens_devoirs->date=$_POST["date"];
            $examens_devoirs->date_add=$_POST["date_add"];


            if($examens_devoirs->update()){

                echo json_encode(["message"=>"Mofdification éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de la mofdification veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
        
    }

    function delete_examens_devoirs(){

        $id = $_GET["id"];

        if(!isset($id))
            routes::index();

        if(examens_devoirs::delete($id)){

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

    
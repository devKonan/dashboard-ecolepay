<?php

    session_start();
    include "../_class/config.php";
    include "../_constantes/constantes.php";
    include "../_functions/functions.php";

    spl_autoload_register(function($class){
        include "../_class/".$class.".php";
    });

    extract($_GET);

    function add_payer(){

        $requireds=[];

        if(count(required($_POST,$requireds))==0){

            $payer = new payer;

            $payer->nom=$_POST["nom"];
            $payer->prenom=$_POST["prenom"];
            $payer->email=$_POST["email"];
            $payer->telephone=$_POST["telephone"];
            $payer->pays=$_POST["pays"];
            $payer->ville=$_POST["ville"];
            $payer->montant=$_POST["montant"];
            $payer->echeancier=$_POST["echeancier"];
            $payer->objet=$_POST["objet"];
            $payer->reference=$_POST["reference"];
            $payer->id_activite=$_POST["id_activite"];
            $payer->type_activiite=$_POST["type_activiite"];
            $payer->statut=$_POST["statut"];


            if($payer->add()){

                echo json_encode(["message"=>"Ajout éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de l'ajout veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
    }

    function update_payer(){

        $requireds=[];
        
        if(count(required($_POST,$requireds))==0){

            $payer = payer::find($_POST["id"]);

            $payer->nom=$_POST["nom"];
            $payer->prenom=$_POST["prenom"];
            $payer->email=$_POST["email"];
            $payer->telephone=$_POST["telephone"];
            $payer->pays=$_POST["pays"];
            $payer->ville=$_POST["ville"];
            $payer->montant=$_POST["montant"];
            $payer->objet=$_POST["objet"];
            $payer->reference=$_POST["reference"];
            $payer->id_activite=$_POST["id_activite"];
            $payer->type_activiite=$_POST["type_activiite"];
            $payer->statut=$_POST["statut"];


            if($payer->update()){

                echo json_encode(["message"=>"Mofdification éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de la mofdification veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
        
    }

    function delete_payer(){

        $id = $_GET["id"];

        if(!isset($id))
            routes::index();

        if(payer::delete($id)){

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

    
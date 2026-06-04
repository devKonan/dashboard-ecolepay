<?php
    #Genéré par GeneratorClassV4.0.0 le 07-09-2022 à 15:46:18

    session_start();
    include "../_class/config.php";
    include "../_constantes/constantes.php";
    include "../_functions/functions.php";

    spl_autoload_register(function($class){
        include "../_class/".$class.".php";
    });

    extract($_GET);

    function add_scolarite(){

        $requireds=[];

        if(count(required($_POST,$requireds))==0){

            $scolarite = new scolarite;

            $scolarite->libelle=$_POST["libelle"];
            $scolarite->montant=$_POST["montant"];
            $scolarite->id_classe=$_POST["id_classe"];
            $scolarite->classe=$_POST["classe"];



            if($scolarite->add()){

                echo json_encode(["message"=>"Ajout effectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de l'ajout veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
    }

    function update_scolarite(){

        $requireds=[];
        
        if(count(required($_POST,$requireds))==0){

            $scolarite = scolarite::find($_POST["id"]);

            $scolarite->libelle=$_POST["libelle"];
            $scolarite->montant=$_POST["montant"];
            $scolarite->id_classe=$_POST["id_classe"];
            $scolarite->classe=$_POST["classe"];



            if($scolarite->update()){

                echo json_encode(["message"=>"Mofdification éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de la mofdification veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
        
    }

    function delete_scolarite(){

        $id = $_POST["id"];

        if(!isset($id))
            routes::index();

        if(scolarite::delete($id)){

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

    
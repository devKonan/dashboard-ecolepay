<?php
    #Genéré par GeneratorClassV4.0.0 le 14-09-2022 à 23:59:37

    session_start();
    include "../_class/config.php";
    include "../_constantes/constantes.php";
    include "../_functions/functions.php";

    spl_autoload_register(function($class){
        include "../_class/".$class.".php";
    });

    extract($_GET);

    function add_transport(){

        $requireds=[];

        if(count(required($_POST,$requireds))==0){

            $transport = new transport;

            $transport->libelle=$_POST["libelle"];
            $transport->montant=$_POST["montant"];
            $transport->id_classe=$_POST["id_classe"];
            $transport->classe=$_POST["classe"];



            if($transport->add()){

                echo json_encode(["message"=>"Ajout éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de l'ajout veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
    }

    function update_transport(){

        $requireds=[];
        
        if(count(required($_POST,$requireds))==0){

            $transport = transport::find($_POST["id"]);

            $transport->libelle=$_POST["libelle"];
            $transport->montant=$_POST["montant"];
            $transport->id_classe=$_POST["id_classe"];
            $transport->classe=$_POST["classe"];



            if($transport->update()){

                echo json_encode(["message"=>"Mofdification éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de la mofdification veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
        
    }

    function delete_transport(){

        $id = $_POST["id"];

        if(!isset($id))
            routes::index();

        if(transport::delete($id)){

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

    
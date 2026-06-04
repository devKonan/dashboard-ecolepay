<?php
    #Genéré par GeneratorClassV4.0.0 le 04-04-2023 à 09:19:57

    session_start();
    include "../_class/config.php";
    include "../_constantes/constantes.php";
    include "../_functions/functions.php";

    spl_autoload_register(function($class){
        include "../_class/".$class.".php";
    });

    extract($_GET);

    function add_tb_prof(){

        $requireds=[];

        if(count(required($_POST,$requireds))==0){

            $tb_prof = new tb_prof;

            $tb_prof->nom=$_POST["nom"];
            $tb_prof->prenom=$_POST["prenom"];
            $tb_prof->email=$_POST["email"];
            $tb_prof->telephone=$_POST["telephone"];
            $tb_prof->matiere=$_POST["matiere"];
            $tb_prof->classe=$_POST["classe"];
            $tb_prof->date_add=date('Y-m-d H:i:s');


            if($tb_prof->add()){

                echo json_encode(["message"=>"Ajout éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de l'ajout veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
    }

    function update_tb_prof(){

        $requireds=[];
        
        if(count(required($_POST,$requireds))==0){

            $tb_prof = tb_prof::find($_POST["id"]);

            $tb_prof->nom=$_POST["nom"];
            $tb_prof->prenom=$_POST["prenom"];
            $tb_prof->email=$_POST["email"];
            $tb_prof->telephone=$_POST["telephone"];
            $tb_prof->matiere=$_POST["matiere"];
            $tb_prof->classe=$_POST["classe"];
            $tb_prof->date_add=date('Y-m-d H:i:s');


            if($tb_prof->update()){

                echo json_encode(["message"=>"Mofdification éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de la mofdification veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
        
    }

    function delete_tb_prof(){

        $id = $_GET["id"];

        if(!isset($id))
            routes::index();

        if(tb_prof::delete($id)){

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

    
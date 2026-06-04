<?php
    #Genéré par GeneratorClassV4.0.0 le 04-04-2023 à 13:32:25

    session_start();
    include "../_class/config.php";
    include "../_constantes/constantes.php";
    include "../_functions/functions.php";

    spl_autoload_register(function($class){
        include "../_class/".$class.".php";
    });

    extract($_GET);

    function add_tb_examen(){
        header('Content-Type: application/json; charset=utf-8');
        
        $requireds=[];

        if(count(required($_POST,$requireds))==0){

            $tb_examen = new tb_examen;

            $tb_examen->semestre=$_POST["semestre"];
            $tb_examen->matiere=$_POST["matiere"];
            $tb_examen->date=$_POST["date"];
            $tb_examen->heure_debut=$_POST["heure_debut"];
            $tb_examen->heure_fin=$_POST["heure_fin"];
            $tb_examen->classe=$_POST["classe"];
            $tb_examen->date_add=date('Y-m-d H:i:s');


            if($tb_examen->add()){

                echo json_encode(["message"=>"Ajout effectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de l'ajout veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
    }

    function update_tb_examen(){
        header('Content-Type: application/json; charset=utf-8');
        
        $requireds=[];
        
        if(count(required($_POST,$requireds))==0){

            $tb_examen = tb_examen::find($_POST["id"]);

            $tb_examen->semestre=$_POST["semestre"];
            $tb_examen->matiere=$_POST["matiere"];
            $tb_examen->date=$_POST["date"];
            $tb_examen->heure_debut=$_POST["heure_debut"];
            $tb_examen->heure_fin=$_POST["heure_fin"];
            $tb_examen->classe=$_POST["classe"];
            $tb_examen->date_add=date('Y-m-d H:i:s');


            if($tb_examen->update()){

                echo json_encode(["message"=>"Modification effectuée avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de la modification veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
        
    }

    function delete_tb_examen(){
        header('Content-Type: application/json; charset=utf-8');
        
        $id = $_POST["id"];

        if(!isset($id))
            routes::index();

        if(tb_examen::delete($id)){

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

    
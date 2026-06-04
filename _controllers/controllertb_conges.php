<?php
#Contrôleur pour gérer les congés

session_start();
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";

spl_autoload_register(function ($class) {
    include "../_class/" . $class . ".php";
});

extract($_GET);

function add_tb_conges()
{
    header('Content-Type: application/json; charset=utf-8');

    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $tb_conges = new tb_conges;

        $tb_conges->libelle = $_POST["libelle"];
        $tb_conges->date_debut = $_POST["date_debut"];
        $tb_conges->date_fin = $_POST["date_fin"];
        $tb_conges->id_ecole = $_POST["id_ecole"];
        $tb_conges->date_add = date('Y-m-d H:i:s');

        if ($tb_conges->add()) {

            echo json_encode(["message" => "Congé ajouté avec succès", "status" => "success"]);
        } else {

            echo json_encode(["message" => "Echec de l'ajout veuillez réessayer", "status" => "error"]);
        }
    } else {
        echo json_encode(
            ["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]
        );
    }
}

function update_tb_conges()
{

    header('Content-Type: application/json; charset=utf-8');
    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $tb_conges = tb_conges::find($_POST["id"]);

        $tb_conges->libelle = $_POST["libelle"];
        $tb_conges->date_debut = $_POST["date_debut"];
        $tb_conges->date_fin = $_POST["date_fin"];
        $tb_conges->id_ecole = $_POST["id_ecole"];

        if ($tb_conges->update()) {

            echo json_encode(["message" => "Modification effectuée avec succès", "status" => "success"]);
        } else {

            echo json_encode(["message" => "Echec de la modification veuillez réessayer", "status" => "error"]);
        }
    } else {
        echo json_encode(
            ["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]
        );
    }
}

function delete_tb_conges()
{

    header('Content-Type: application/json; charset=utf-8');
    $id = $_POST["id"];

    if (!isset($id))
        routes::index();

    if (tb_conges::delete($id)) {

        echo json_encode(["message" => "Suppression effectuée avec succès", "status" => "success"]);
    } else {

        echo json_encode(["message" => "Echec de la suppression", "status" => "error"]);
    }
}

if (function_exists($function)) {

    $function();
} else {

    routes::index();
}
<?php
#Contrôleur pour gérer les horaires du car

session_start();
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";

spl_autoload_register(function ($class) {
    include "../_class/" . $class . ".php";
});
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

extract($_GET);

function add_tb_horaires_car()
{
    header('Content-Type: application/json; charset=utf-8');

    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $tb_horaires_car = new tb_horaires_car;

        $tb_horaires_car->heure_montee = $_POST["heure_montée"];
        $tb_horaires_car->heure_descente = $_POST["heure_descente"];
        $tb_horaires_car->id_ecole = $_POST["id_ecole"];
        $tb_horaires_car->date_add = date('Y-m-d H:i:s');

        if ($tb_horaires_car->add()) {

            echo json_encode(["message" => "Horaire du car ajouté avec succès", "status" => "success"]);
        } else {

            echo json_encode(["message" => "Echec de l'ajout veuillez réessayer", "status" => "error"]);
        }
    } else {
        echo json_encode(
            ["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]
        );
    }
}

function update_tb_horaires_car()
{

    header('Content-Type: application/json; charset=utf-8');
    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $tb_horaires_car = tb_horaires_car::find($_POST["id"]);

        $tb_horaires_car->heure_montee = $_POST["heure_montée"];
        $tb_horaires_car->heure_descente = $_POST["heure_descente"];
        $tb_horaires_car->id_ecole = $_POST["id_ecole"];

        if ($tb_horaires_car->update()) {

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

function delete_tb_horaires_car()
{

    header('Content-Type: application/json; charset=utf-8');
    $id = $_POST["id"];

    if (!isset($id))
        routes::index();

    if (tb_horaires_car::delete($id)) {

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
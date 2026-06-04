<?php
#Genéré par GeneratorClassV4.0.0 le 04-04-2023 à 13:32:28

session_start();
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";

spl_autoload_register(function ($class) {
    include "../_class/" . $class . ".php";
});

extract($_GET);

function add_tb_devoirs()
{
    header('Content-Type: application/json; charset=utf-8');
    // ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);

    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $tb_devoirs = new tb_devoirs;

        $tb_devoirs->semestre = $_POST["semestre"];
        $tb_devoirs->matiere = $_POST["matiere"];
        $tb_devoirs->date = $_POST["date"];
        $tb_devoirs->heure_debut = $_POST["heure_debut"];
        $tb_devoirs->heure_fin = $_POST["heure_fin"];
        $tb_devoirs->classe = $_POST["classe"];
        if (isset($_POST["id_ecole"])) {
            $tb_devoirs->id_ecole = $_POST["id_ecole"];
        }
        $tb_devoirs->date_add = date('Y-m-d H:i:s');


        if ($tb_devoirs->add()) {

            echo json_encode(["message" => "Ajout éffectué avec succès", "status" => "success"]);
        } else {

            echo json_encode(["message" => "Echec de l'ajout veuillez réessayer", "status" => "error"]);
        }
    } else {
        echo json_encode(
            ["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]
        );
    }
}

function update_tb_devoirs()
{
    header('Content-Type: application/json; charset=utf-8');

    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $tb_devoirs = tb_devoirs::find($_POST["id"]);

        $tb_devoirs->semestre = $_POST["semestre"];
        $tb_devoirs->matiere = $_POST["matiere"];
        $tb_devoirs->date = $_POST["date"];
        $tb_devoirs->heure_debut = $_POST["heure_debut"];
        $tb_devoirs->heure_fin = $_POST["heure_fin"];
        $tb_devoirs->classe = $_POST["classe"];
        if (isset($_POST["id_ecole"])) {
            $tb_devoirs->id_ecole = $_POST["id_ecole"];
        }
        $tb_devoirs->date_add = date('Y-m-d H:i:s');


        if ($tb_devoirs->update()) {

            echo json_encode(["message" => "Mofdification éffectué avec succès", "status" => "success"]);
        } else {

            echo json_encode(["message" => "Echec de la mofdification veuillez réessayer", "status" => "error"]);
        }
    } else {
        echo json_encode(
            ["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]
        );
    }
}

function delete_tb_devoirs()
{
    header('Content-Type: application/json; charset=utf-8');

    $id = $_POST["id"];

    if (!isset($id))
        routes::index();

    if (tb_devoirs::delete($id)) {

        echo json_encode(["message" => "Suppresion éffectué avec succès", "status" => "success"]);
    } else {

        echo json_encode(["message" => "Echec de la suppression", "status" => "error"]);
    }
}

if (function_exists($function)) {

    $function();
} else {

    routes::index();
}
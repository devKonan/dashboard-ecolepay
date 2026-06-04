<?php

#Genéré par GeneratorClassV4.0.0 le 04-04-2023 à 09:24:59

session_start();
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";

spl_autoload_register(function ($class) {
    include "../_class/" . $class . ".php";
});

extract($_GET);

function add_tb_matiere()
{
    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {
        $tb_matiere = new tb_matiere();

        $tb_matiere->libelle = $_POST["libelle"];
        $tb_matiere->classe = $_POST["classe"];
        $tb_matiere->date_add = date('Y-m-d H:i:s');

        if ($tb_matiere->add()) {
            echo json_encode(["message" => "Ajout effectué avec succès", "status" => "success"]);
        } else {
            echo json_encode(["message" => "Echec de l'ajout veuillez réessayez", "status" => "error"]);
        }
    } else {
        echo json_encode(
            ["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]
        );
    }
}

function update_tb_matiere()
{
    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {
        $tb_matiere = tb_matiere::find($_POST["id"]);

        $tb_matiere->libelle = $_POST["libelle"];
        $tb_matiere->classe = $_POST["classe"];
        $tb_matiere->date_add = date('Y-m-d H:i:s');

        if ($tb_matiere->update()) {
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

function delete_tb_matiere()
{
    $id = $_GET["id"];

    if (!isset($id)) {
        routes::index();
    }

    if (tb_matiere::delete($id)) {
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

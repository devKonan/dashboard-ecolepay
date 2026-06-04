<?php
/**
 * Contrôleur pour la gestion des plats de cantine (wallet_cantine_menu).
 * Ces plats sont utilisés par l'app ecolepay_business pour le débit du wallet.
 */
session_start();
if (!isset($_SESSION['IdSuper_user'])) {
    header('Content-Type: application/json');
    echo json_encode(["message" => "Non autorisé", "status" => "error"]);
    exit;
}
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";

spl_autoload_register(function($class){
    include "../_class/".$class.".php";
});

extract($_GET);

function add_wallet_cantine_menu(){
    header('Content-Type: application/json; charset=utf-8');
    $requireds = ['nom', 'prix', 'id_ecole'];

    if (count(required($_POST, $requireds)) == 0) {
        $plat = new wallet_cantine_menu;
        $plat->id_ecole = intval($_POST['id_ecole']);
        $plat->nom = trim($_POST['nom']);
        $plat->prix = intval($_POST['prix']);
        $plat->actif = isset($_POST['actif']) ? 1 : 1;

        if ($plat->add()) {
            echo json_encode(["message" => "Plat ajouté avec succès", "status" => "success"]);
        } else {
            echo json_encode(["message" => "Échec de l'ajout, veuillez réessayer", "status" => "error"]);
        }
    } else {
        echo json_encode(["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]);
    }
}

function update_wallet_cantine_menu(){
    header('Content-Type: application/json; charset=utf-8');
    $requireds = ['id', 'nom', 'prix'];

    if (count(required($_POST, $requireds)) == 0) {
        $plat = wallet_cantine_menu::find($_POST['id']);
        if ($plat && $plat->id) {
            $plat->nom = trim($_POST['nom']);
            $plat->prix = intval($_POST['prix']);
            $plat->actif = isset($_POST['actif']) ? 1 : 0;

            if ($plat->update()) {
                echo json_encode(["message" => "Plat modifié avec succès", "status" => "success"]);
            } else {
                echo json_encode(["message" => "Échec de la modification", "status" => "error"]);
            }
        } else {
            echo json_encode(["message" => "Plat introuvable", "status" => "error"]);
        }
    } else {
        echo json_encode(["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]);
    }
}

function delete_wallet_cantine_menu(){
    header('Content-Type: application/json; charset=utf-8');
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id <= 0) {
        echo json_encode(["message" => "ID invalide", "status" => "error"]);
        return;
    }

    if (wallet_cantine_menu::delete($id)) {
        echo json_encode(["message" => "Plat supprimé avec succès", "status" => "success"]);
    } else {
        echo json_encode(["message" => "Échec de la suppression", "status" => "error"]);
    }
}

$allowed = ['add_wallet_cantine_menu', 'update_wallet_cantine_menu', 'delete_wallet_cantine_menu'];
if (isset($function) && in_array($function, $allowed) && function_exists($function)) {
    $function();
} else {
    routes::index();
}

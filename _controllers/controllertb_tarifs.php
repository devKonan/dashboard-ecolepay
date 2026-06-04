<?php
session_start();
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";
spl_autoload_register(function ($class) {
    include "../_class/" . $class . ".php";
});
extract($_GET);

function save_tb_tarifs()
{
    header('Content-Type: application/json; charset=utf-8');
    $required = ['id_ecole', 'classe'];
    if (count(required($_POST, $required)) == 0) {
        $id_ecole = $_POST['id_ecole'];
        $classe = $_POST['classe'];
        $affectation = isset($_POST['affectation']) ? $_POST['affectation'] : 'affecte';

        $types = [
            'scolarite'         => 'Scolarite',
            'inscription'       => 'Inscription',
            'cantine'           => 'Cantine',
            'transport'         => 'Transport',
            'internat'          => 'Internat',
            'kits_scolaires'    => 'Kits Scolaires',
            'uniformes'         => 'Uniformes',
            'autres_paiements'  => 'Autres paiements',
        ];

        $ok = true;
        $error_details = [];
        foreach ($types as $post_key => $type_name) {
            $montant = (int) max(0, intval($_POST[$post_key] ?? 0));
            $result = tb_tarifs::upsert($id_ecole, $classe, $type_name, $montant, $affectation);
            if ($result !== true) {
                $ok = false;
                $error_details[] = $type_name . ': ' . ($result['error'] ?? 'Unknown error');
            }
        }

        if ($ok) {
            echo json_encode(["status" => "success", "message" => "Tarifs mis à jour"]);
        } else {
            $error_msg = "Erreur: " . implode('; ', array_slice($error_details, 0, 3));
            echo json_encode(["status" => "error", "message" => $error_msg]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Champs manquants", "fields" => required($_POST, $required)]);
    }
}

if (function_exists($function)) {
    $function();
} else {
    routes::index();
}

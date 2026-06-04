<?php
session_start();
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";
spl_autoload_register(function ($class) {
    include "../_class/" . $class . ".php";
});
extract($_GET);

/**
 * Sauvegarde les tarifs personnalisés + tranches d'un élève.
 */
function save_eleve_tarifs()
{
    header('Content-Type: application/json; charset=utf-8');

    $required = ['id_eleve', 'id_ecole', 'annee_scolaire'];
    if (count(required($_POST, $required)) > 0) {
        echo json_encode(["status" => "error", "message" => "Champs manquants", "fields" => required($_POST, $required)]);
        return;
    }

    $id_eleve = (int) $_POST['id_eleve'];
    $id_ecole = (int) $_POST['id_ecole'];
    $annee_scolaire = $_POST['annee_scolaire'];

    $types_map = [
        'Scolarite'        => 'scolarite',
        'Inscription'      => 'inscription',
        'Cantine'          => 'cantine',
        'Transport'        => 'transport',
        'Internat'         => 'internat',
        'Kits Scolaires'   => 'kits_scolaires',
        'Uniformes'        => 'uniformes',
        'Autres paiements' => 'autres_paiements',
    ];
    $success = true;

    foreach ($types_map as $type => $key) {
        $montant = isset($_POST['montant_' . $key]) ? (int) $_POST['montant_' . $key] : -1;

        // Si montant est vide ou 0, supprimer le tarif perso (revient au tarif classe)
        if ($montant <= 0) {
            tb_eleve_tarifs::deleteByEleve($id_eleve, $id_ecole, $type, $annee_scolaire);
            continue;
        }

        // Upsert le tarif
        $ok = tb_eleve_tarifs::upsert($id_eleve, $id_ecole, $type, $montant, $annee_scolaire);
        if (!$ok) $success = false;

        // Sauvegarder les tranches si fournies
        $tranches_montants = isset($_POST['tranches_montant_' . $key]) ? $_POST['tranches_montant_' . $key] : [];
        $tranches_dates = isset($_POST['tranches_date_' . $key]) ? $_POST['tranches_date_' . $key] : [];

        // Récupérer l'ID du tarif pour sauvegarder les tranches
        $tarifs = tb_eleve_tarifs::getByEleve($id_eleve, $id_ecole, $annee_scolaire);
        $type_key = ucfirst(strtolower($type));
        if (isset($tarifs[$type_key])) {
            $id_tarif = $tarifs[$type_key]->id;

            if (!empty($tranches_montants) && is_array($tranches_montants)) {
                $tranches = [];
                for ($i = 0; $i < count($tranches_montants); $i++) {
                    if ((int) $tranches_montants[$i] > 0 && !empty($tranches_dates[$i])) {
                        $tranches[] = [
                            'montant' => (int) $tranches_montants[$i],
                            'date_echeance' => $tranches_dates[$i]
                        ];
                    }
                }
                if (!empty($tranches)) {
                    tb_eleve_tranches::saveTranches($id_tarif, $tranches);
                }
            }
        }
    }

    if ($success) {
        echo json_encode(["status" => "success", "message" => "Tarifs et tranches mis à jour avec succès"]);
    } else {
        echo json_encode(["status" => "warning", "message" => "Certains tarifs n'ont pas pu être mis à jour"]);
    }
}

/**
 * Récupère les tarifs et tranches d'un élève (appelé en AJAX).
 */
function get_eleve_tarifs()
{
    header('Content-Type: application/json; charset=utf-8');

    $id_eleve = (int) ($_GET['id_eleve'] ?? $_POST['id_eleve'] ?? 0);
    $id_ecole = (int) ($_GET['id_ecole'] ?? $_POST['id_ecole'] ?? 0);
    $annee_scolaire = $_GET['annee_scolaire'] ?? $_POST['annee_scolaire'] ?? '';

    if (!$id_eleve || !$id_ecole || !$annee_scolaire) {
        echo json_encode(["status" => "error", "message" => "Paramètres manquants"]);
        return;
    }

    // Réconcilier les tranches avec les paiements réels avant le calcul
    tb_eleve_tranches::reconcilePaiements($id_eleve, $id_ecole, $annee_scolaire);

    $student = tb_lkmdigital::find($id_eleve);
    $tarifs_classe = tb_tarifs::getByClasse($id_ecole, $student->classe);
    $tarifs_perso = tb_eleve_tarifs::getByEleve($id_eleve, $id_ecole, $annee_scolaire);

    $result = [];
    foreach (tb_tarifs::$ALL_TYPES as $type) {
        $montant_classe = isset($tarifs_classe[$type]) ? (int) $tarifs_classe[$type] : 0;
        $montant_perso = isset($tarifs_perso[$type]) ? (int) $tarifs_perso[$type]->montant_total : 0;
        $is_perso = isset($tarifs_perso[$type]);

        $tranches = [];
        if ($is_perso) {
            $tranches = tb_eleve_tranches::getByTarif($tarifs_perso[$type]->id);
        }

        $result[$type] = [
            'montant_classe' => $montant_classe,
            'montant_perso' => $montant_perso,
            'is_perso' => $is_perso,
            'tranches' => $tranches
        ];
    }

    echo json_encode(["status" => "success", "data" => $result]);
}

/**
 * Marque une tranche comme payée.
 */
function payer_tranche()
{
    header('Content-Type: application/json; charset=utf-8');

    $id_tranche = (int) ($_POST['id_tranche'] ?? 0);
    $id_paiement = (int) ($_POST['id_paiement'] ?? 0);

    if (!$id_tranche) {
        echo json_encode(["status" => "error", "message" => "ID tranche manquant"]);
        return;
    }

    if (tb_eleve_tranches::marquerPayee($id_tranche, $id_paiement ?: null)) {
        echo json_encode(["status" => "success", "message" => "Tranche marquée comme payée"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Erreur lors de la mise à jour"]);
    }
}

/**
 * Supprime une tranche.
 */
function delete_eleve_tranche()
{
    header('Content-Type: application/json; charset=utf-8');

    $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
    if ($id && tb_eleve_tranches::delete($id)) {
        echo json_encode(["status" => "success", "message" => "Tranche supprimée"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Erreur lors de la suppression"]);
    }
}

if (function_exists($function)) {
    $function();
} else {
    routes::index();
}

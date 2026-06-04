<?php
session_start();
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";
spl_autoload_register(function ($class) {
    include "../_class/" . $class . ".php";
});
extract($_GET);

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['IdSuper_user']) || empty($_SESSION['IdSuper_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Non autorisé']);
    exit;
}
$super_user = super_user::find($_SESSION['IdSuper_user']);

/**
 * Sauvegarde les tranches globales d'une classe/type/année scolaire.
 * Optionnellement applique à tous les élèves.
 */
function save_tarifs_tranches()
{
    global $super_user;
    $id_ecole       = (int) $super_user->id_ecole;
    $classe         = trim($_POST['classe'] ?? '');
    $type           = trim($_POST['type'] ?? '');
    $annee_scolaire = trim($_POST['annee_scolaire'] ?? '');
    $appliquer      = ($_POST['appliquer_tous'] ?? '0') === '1';

    if (!$classe || !$type || !$annee_scolaire) {
        echo json_encode(['status' => 'error', 'message' => 'Paramètres manquants (classe, type, annee_scolaire)']);
        return;
    }

    $libelles       = $_POST['libelle'] ?? [];
    $montants       = $_POST['montant'] ?? [];
    $dates          = $_POST['date_echeance'] ?? [];

    if (!is_array($montants) || empty($montants)) {
        echo json_encode(['status' => 'error', 'message' => 'Aucune tranche fournie']);
        return;
    }

    $tranches = [];
    for ($i = 0; $i < count($montants); $i++) {
        if ((int)($montants[$i] ?? 0) > 0 && !empty($dates[$i])) {
            $tranches[] = [
                'libelle'       => $libelles[$i] ?? (($i + 1) . 'er versement'),
                'montant'       => (int) $montants[$i],
                'date_echeance' => $dates[$i],
            ];
        }
    }

    if (empty($tranches)) {
        echo json_encode(['status' => 'error', 'message' => 'Aucune tranche valide (montant > 0 et date requise)']);
        return;
    }

    tb_tarifs_tranches::saveTranches($id_ecole, $classe, $type, $annee_scolaire, $tranches);

    $nb_eleves = 0;
    if ($appliquer) {
        $nb_eleves = tb_tarifs_tranches::appliquerATousLesEleves($id_ecole, $classe, $type, $annee_scolaire);
    }

    $msg = 'Tranches globales sauvegardées.';
    if ($appliquer) {
        $msg .= " Appliquées à $nb_eleves élève(s).";
    }

    echo json_encode(['status' => 'success', 'message' => $msg, 'nb_eleves' => $nb_eleves]);
}

/**
 * Applique les tranches globales existantes à tous les élèves de la classe.
 */
function appliquer_tranches_tous()
{
    global $super_user;
    $id_ecole       = (int) $super_user->id_ecole;
    $classe         = trim($_POST['classe'] ?? '');
    $type           = trim($_POST['type'] ?? '');
    $annee_scolaire = trim($_POST['annee_scolaire'] ?? '');

    if (!$classe || !$type || !$annee_scolaire) {
        echo json_encode(['status' => 'error', 'message' => 'Paramètres manquants']);
        return;
    }

    $nb_eleves = tb_tarifs_tranches::appliquerATousLesEleves($id_ecole, $classe, $type, $annee_scolaire);
    echo json_encode(['status' => 'success', 'message' => "Tranches appliquées à $nb_eleves élève(s).", 'nb_eleves' => $nb_eleves]);
}

/**
 * Récupère les tranches globales d'une classe/type/année (pour pré-remplir le formulaire).
 */
function get_tarifs_tranches()
{
    global $super_user;
    $id_ecole       = (int) $super_user->id_ecole;
    $classe         = trim($_GET['classe'] ?? '');
    $type           = trim($_GET['type'] ?? '');
    $annee_scolaire = trim($_GET['annee_scolaire'] ?? '');

    if (!$classe || !$type || !$annee_scolaire) {
        echo json_encode(['status' => 'error', 'message' => 'Paramètres manquants']);
        return;
    }

    $tranches = tb_tarifs_tranches::getByClasse($id_ecole, $classe, $type, $annee_scolaire);
    echo json_encode(['status' => 'success', 'tranches' => $tranches]);
}

if (function_exists($function)) {
    $function();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Fonction inconnue']);
}

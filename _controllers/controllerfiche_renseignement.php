<?php
session_start();
include __DIR__ . '/../_class/config.php';
include __DIR__ . '/../_constantes/constantes.php';
include __DIR__ . '/../_functions/functions.php';

spl_autoload_register(function ($class) {
    include __DIR__ . '/../_class/' . $class . '.php';
});

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['IdSuper_user']) || empty($_SESSION['IdSuper_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Non autorisé']);
    exit;
}
$super_user = super_user::find($_SESSION['IdSuper_user']);
$id_ecole = (int) $super_user->id_ecole;
$id_super = (int) $super_user->id;

$function = $_GET['function'] ?? '';

if ($function === 'save_fiche_renseignement') {
    save_fiche_renseignement($id_ecole, $id_super);
} elseif ($function === 'delete_fiche_renseignement') {
    delete_fiche_renseignement($id_ecole);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Fonction inconnue']);
}

function save_fiche_renseignement($id_ecole, $id_super)
{
    if (!isset($_FILES['fiche']) || $_FILES['fiche']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['status' => 'error', 'message' => 'Aucun fichier reçu']);
        return;
    }

    $fichier = $_FILES['fiche'];
    $allowed = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
    $maxSize = 10 * 1024 * 1024; // 10 Mo

    $mime = mime_content_type($fichier['tmp_name']);
    if (!in_array($mime, $allowed, true)) {
        echo json_encode(['status' => 'error', 'message' => 'Format non autorisé (PDF, JPG, PNG uniquement)']);
        return;
    }

    if ($fichier['size'] > $maxSize) {
        echo json_encode(['status' => 'error', 'message' => 'Fichier trop volumineux (max 10 Mo)']);
        return;
    }

    $dir = __DIR__ . '/../_files/fiches/' . $id_ecole;
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        echo json_encode(['status' => 'error', 'message' => 'Impossible de créer le dossier de destination']);
        return;
    }

    $ext = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
    $nom_disque = 'FICHE_' . time() . '_' . CodeActivation(4) . '.' . $ext;
    $chemin_relatif = '_files/fiches/' . $id_ecole . '/' . $nom_disque;

    if (!move_uploaded_file($fichier['tmp_name'], $dir . '/' . $nom_disque)) {
        echo json_encode(['status' => 'error', 'message' => "Échec de l'enregistrement du fichier"]);
        return;
    }

    $id = tb_fiche_renseignement::replaceForEcole(
        $id_ecole,
        $fichier['name'],
        $chemin_relatif,
        $mime,
        (int) $fichier['size'],
        $id_super
    );

    if ($id) {
        echo json_encode(['status' => 'success', 'message' => 'Fiche enregistrée', 'id' => $id]);
    } else {
        @unlink($dir . '/' . $nom_disque);
        echo json_encode(['status' => 'error', 'message' => "Échec de l'enregistrement en base"]);
    }
}

function delete_fiche_renseignement($id_ecole)
{
    $ok = tb_fiche_renseignement::deleteForEcole($id_ecole);
    echo json_encode([
        'status' => $ok ? 'success' : 'error',
        'message' => $ok ? 'Fiche supprimée' : 'Aucune fiche à supprimer',
    ]);
}

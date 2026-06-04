<?php
session_start();
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";

spl_autoload_register(function ($class) {
    include "../_class/" . $class . ".php";
});

extract($_GET);

define('ONESIGNAL_APP_ID', 'baad455f-ef73-44dd-9a8d-d0015d7dc292');
define('ONESIGNAL_REST_API_KEY', 'os_v2_app_xkwukx7poncn3gun2aav27ocskkfmryclqcu22n42muiek4hn2z47bd5mhn4jh63ziuwtdvzqvygpmpoz2fhtwrvttjnkb2j62saq5i');

function send_notifications()
{
    header('Content-Type: application/json; charset=utf-8');
    global $db;

    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    $target = isset($_POST['target']) ? $_POST['target'] : 'all';
    $user_ids = isset($_POST['user_ids']) ? $_POST['user_ids'] : '';
    $id_ecole = isset($_POST['id_ecole']) ? $_POST['id_ecole'] : '';

    if (empty($title) || empty($message)) {
        echo json_encode(["status" => "error", "message" => "Le titre et le message sont obligatoires"]);
        return;
    }

    $content = ["fr" => $message, "en" => $message];
    $headings = ["fr" => $title, "en" => $title];

    $fields = [
        'app_id' => ONESIGNAL_APP_ID,
        'contents' => $content,
        'headings' => $headings,
    ];

    if ($target === 'all') {
        // Recuperer tous les id_user des parents rattaches a cette ecole
        $stmt = $db->prepare("
            SELECT DISTINCT u.id_user
            FROM users u
            INNER JOIN tb_lkmdigital e ON u.telephone = e.telephone AND e.id_ecole = :id_ecole
        ");
        $stmt->execute(['id_ecole' => $id_ecole]);
        $all_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (empty($all_ids)) {
            echo json_encode(["status" => "error", "message" => "Aucun parent rattache a cette ecole"]);
            return;
        }

        $fields['include_aliases'] = ['external_id' => array_values($all_ids)];
        $fields['target_channel'] = 'push';
        $user_ids = implode(',', $all_ids);

    } elseif ($target === 'specific' && !empty($user_ids)) {
        $ids = array_map('trim', explode(',', $user_ids));
        $ids = array_filter($ids);
        if (empty($ids)) {
            echo json_encode(["status" => "error", "message" => "Veuillez saisir au moins un utilisateur"]);
            return;
        }
        $fields['include_aliases'] = ['external_id' => array_values($ids)];
        $fields['target_channel'] = 'push';
    }

    // Convertir les external_id en strings (requis par OneSignal v2)
    if (isset($fields['include_aliases']['external_id'])) {
        $fields['include_aliases']['external_id'] = array_map('strval', $fields['include_aliases']['external_id']);
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.onesignal.com/notifications?c=push");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Key ' . ONESIGNAL_REST_API_KEY
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $result = json_decode($response, true);

    // Debug: log la requête et la réponse OneSignal
    error_log('=== ONESIGNAL DEBUG ===');
    error_log('URL: https://api.onesignal.com/notifications?c=push');
    error_log('HTTP Code: ' . $httpCode);
    error_log('Payload: ' . json_encode($fields));
    error_log('Response: ' . $response);
    error_log('=== END DEBUG ===');

    // Enregistrer en base de donnees
    $notif = new notifications;
    $notif->title = $title;
    $notif->message = $message;
    $notif->target = $target;
    $notif->user_ids = $user_ids;
    $notif->sent_by = isset($_SESSION['IdSuper_user']) ? $_SESSION['IdSuper_user'] : 0;
    $notif->id_ecole = $id_ecole;
    $notif->date_envoi = date('Y-m-d H:i:s');

    if ($httpCode >= 200 && $httpCode < 300 && isset($result['id'])) {
        $recipients = isset($result['recipients']) ? $result['recipients'] : 0;
        $notif->recipients = $recipients;
        $notif->onesignal_id = $result['id'];
        $notif->statut = 'sent';
        $notif->add();

        echo json_encode([
            "status" => "success",
            "message" => "Notification envoyee avec succes a $recipients destinataire(s)"
        ]);
    } else {
        $errorMsg = isset($result['errors']) ? implode(', ', (array)$result['errors']) : 'Erreur inconnue';
        $notif->recipients = 0;
        $notif->onesignal_id = '';
        $notif->statut = 'failed';
        $notif->add();

        echo json_encode([
            "status" => "error",
            "message" => "Echec de l'envoi: " . $errorMsg
        ]);
    }
}

function delete_notifications()
{
    header('Content-Type: application/json; charset=utf-8');
    $id = isset($_POST['id']) ? $_POST['id'] : null;

    if (empty($id)) {
        echo json_encode(["status" => "error", "message" => "ID manquant"]);
        return;
    }

    if (notifications::delete($id)) {
        echo json_encode(["status" => "success", "message" => "Notification supprimee avec succes"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Echec de la suppression"]);
    }
}

if (function_exists($function)) {

    $function();
} else {

    routes::index();
}

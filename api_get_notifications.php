<?php
/**
 * Endpoint API pour l'app mobile
 * A deployer sur : ecolepay.ci/api/v2/notifications/get_notifications.php
 *
 * Retourne la liste des notifications envoyees
 * Parametres GET optionnels :
 *   - user_id : pour filtrer les notifications envoyees a un utilisateur specifique
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// Connexion a la base de donnees
try {
    $db = new PDO(
        "mysql:host=localhost;dbname=u698699576_ecole;charset=utf8mb4",
        "u698699576_ecole",
        "Lkmdigital@1234#"
    );
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Erreur de connexion"]);
    exit;
}

$user_id = isset($_GET['user_id']) ? trim($_GET['user_id']) : null;

try {
    // Recuperer les notifications envoyees avec succes
    // - target = 'all' : visible par tous
    // - target = 'specific' : visible uniquement si user_id est dans user_ids
    if ($user_id) {
        $query = $db->prepare("
            SELECT id, title, message, target, user_ids, date_envoi
            FROM notifications
            WHERE statut = 'sent'
            AND (
                target = 'all'
                OR (target = 'specific' AND FIND_IN_SET(:user_id, user_ids))
            )
            ORDER BY date_envoi DESC
            LIMIT 50
        ");
        $query->execute(['user_id' => $user_id]);
    } else {
        $query = $db->prepare("
            SELECT id, title, message, target, date_envoi
            FROM notifications
            WHERE statut = 'sent' AND target = 'all'
            ORDER BY date_envoi DESC
            LIMIT 50
        ");
        $query->execute();
    }

    $notifications = $query->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "data" => $notifications
    ]);

} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Erreur lors de la recuperation"]);
}

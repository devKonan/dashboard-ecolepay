<?php

class notifications extends spacework
{

    public $fields = ['title', 'message', 'target', 'user_ids', 'recipients', 'onesignal_id', 'statut', 'sent_by', 'id_ecole', 'date_envoi'];

    public function __construct()
    {
        parent::__construct();
    }

    public static function ListeNotifications()
    {
        global $db;
        $query = $db->prepare("SELECT * FROM notifications ORDER BY date_envoi DESC");
        $query->execute();
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function ListeNotificationsEcole($id_ecole)
    {
        global $db;
        $query = $db->prepare("SELECT * FROM notifications WHERE id_ecole = :id_ecole ORDER BY date_envoi DESC");
        $query->execute(['id_ecole' => $id_ecole]);
        return $query->FetchAll(PDO::FETCH_OBJ);
    }

    public static function ParentsEcole($id_ecole)
    {
        global $db;
        $query = $db->prepare("
            SELECT DISTINCT u.id_user, u.nom, u.prenom, u.telephone
            FROM users u
            INNER JOIN tb_lkmdigital e ON u.telephone = e.telephone AND e.id_ecole = :id_ecole
            ORDER BY u.nom ASC
        ");
        $query->execute(['id_ecole' => $id_ecole]);
        return $query->FetchAll(PDO::FETCH_OBJ);
    }
}

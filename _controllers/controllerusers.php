<?php
#Genéré par GeneratorClassV4.0.0 le 20-12-2022 à 18:12:45

session_start();
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";

header("Access-Control-Allow-Credentials: true");


spl_autoload_register(function ($class) {
    include "../_class/" . $class . ".php";
});

extract($_GET);

function add_users()
{

    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $users = new users;

        $users->id_user = $_POST["id_user"];
        $users->nom = $_POST["nom"];
        $users->prenom = $_POST["prenom"];
        $users->email = $_POST["email"];
        $users->telephone = $_POST["telephone"];
        $users->password = md5($_POST["password"]);
        $users->date_ajout = $_POST["date_ajout"];


        if ($users->add()) {

            echo json_encode(["message" => "Ajout effectué avec succès", "status" => "success"]);
        } else {

            echo json_encode(["message" => "Echec de l'ajout veuillez réessayer", "status" => "error"]);
        }
    } else {
        echo json_encode(
            ["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]
        );
    }
}

function update_users()
{

    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $users = users::find($_POST["id"]);

        $users->id_user = $_POST["id_user"];
        $users->nom = $_POST["nom"];
        $users->prenom = $_POST["prenom"];
        $users->email = $_POST["email"];
        $users->telephone = $_POST["telephone"];
        $users->password = md5($_POST["password"]);
        $users->date_ajout = $_POST["date_ajout"];


        if ($users->update()) {

            echo json_encode(["message" => "Modification effectuée avec succès", "status" => "success"]);
        } else {

            echo json_encode(["message" => "Echec de la modification veuillez réessayer", "status" => "error"]);
        }
    } else {
        echo json_encode(
            ["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]
        );
    }
}

function delete_users()
{

    $id = $_GET["id"];

    if (!isset($id))
        routes::index();

    if (users::delete($id)) {

        echo json_encode(["message" => "Suppression effectuée avec succès", "status" => "success"]);
    } else {

        echo json_encode(["message" => "Echec de la suppression veuillez réessayer", "status" => "error"]);
    }
}

function reset_password_users()
{
    $id = $_POST["id"];

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "ID manquant"]);
        exit;
    }

    // Connexion à la base de données
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=u698699576_ecole", "u698699576_ecole", "Lkmdigital@1234#");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Erreur de connexion à la base de données: " . $e->getMessage()]);
        exit;
    }

    // Récupération de l'utilisateur par ID
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = :id_user");
    $stmt->bindParam(':id_user', $id);
    $stmt->execute();
    $users = $stmt->fetch(PDO::FETCH_OBJ);

    if (!$users) {
        echo json_encode(["status" => "error", "message" => "Utilisateur introuvable"]);
        exit;
    }

    // Réinitialiser le mot de passe à "123456" par défaut
    $default_password = "123456";
    $hashed_password = md5($default_password); // Utiliser password_hash pour plus de sécurité

    // Mise à jour du mot de passe dans la base de données
    $update_stmt = $pdo->prepare("UPDATE users SET password = :password WHERE id_user = :id_user");
    $update_stmt->bindParam(':password', $hashed_password);
    $update_stmt->bindParam(':id_user', $id);

    if ($update_stmt->execute()) {
        echo json_encode(["message" => "Mot de passe réinitialisé avec succès. Le nouveau mot de passe est : " . $default_password, "status" => "success"]);
    } else {
        echo json_encode(["message" => "Échec de la réinitialisation du mot de passe", "status" => "error"]);
    }
}




if (function_exists($function)) {

    $function();
} else {

    routes::index();
}
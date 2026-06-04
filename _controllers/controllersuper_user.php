<?php
#Genéré par GeneratorClassV4.0.0 le 18-03-2021 à 13:13:33

session_start();
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";

spl_autoload_register(function ($class) {
    include "../_class/" . $class . ".php";
});

extract($_GET);

function add_super_user()
{

    $requireds = ['first_name', 'email', 'role', 'login', 'password', 'id_ecole'];

    if (count(required($_POST, $requireds)) == 0) {

        $super_user = new super_user;
        $super_user->first_name = $_POST["first_name"];
        $super_user->avatar = 'https://icon-library.com/images/default-user-icon/default-user-icon-4.jpg';
        $super_user->email = $_POST["email"];
        $super_user->login = $_POST["login"];
        $super_user->role = $_POST["role"];
        $super_user->id_ecole = $_POST["id_ecole"];
        $super_user->password = hash('ripemd160', $_POST["password"]);
        $super_user->date_add = date('Y/m/d H:i:s');
        $super_user->active = 1;
        $super_user->status = 1;


        if ($super_user->add()) {

            echo json_encode(["message" => "Ajout éffectué avec succès", "status" => "success", "alert" => alert('success', 'Votre le compte admin <b>OuiPay</b> a été créer avec succès')]);
        } else {

            echo json_encode(["message" => "Echec de l'ajout veuillez réessayer", "status" => "error", "alert" => alert('danger', 'Echec veuillez réessayer')]);
        }
    } else {
        echo json_encode(
            ["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]
        );
    }
}

function update_super_user()
{

    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $super_user = super_user::find($_SESSION["IdSuper_user"]);

        $super_user->first_name = $_POST["first_name"];
        $super_user->last_name = $_POST["last_name"];
        $super_user->email = $_POST["email"];
        $super_user->login = $_POST["login"];

        if (hash('ripemd160', $_POST["password"]) == $super_user->password && trim($_POST["confirm_password"]) != '') {

            $super_user->password = hash('ripemd160', $_POST["confirm_password"]);
        } elseif (hash('ripemd160', $_POST["password"]) != $super_user->password && trim($_POST["confirm_password"]) != '') {

            echo json_encode(["message" => "Echec de la modification du compte le <b>mot de passe</b> correspond pas a l'<b>ancien</b>", "status" => "error", "alert" => alert('danger', 'Echec de la modification du compte le <b>mot de passe</b> correspond pas a l\'<b>ancien</b>')]);
            die();
        }

        // $super_user->avatar=$_POST["avatar"];
        $avatar = upload_file('avatar');
        $super_user->avatar = $avatar != false ? $avatar : $super_user->avatar;
        // var_dump($avatar);



        if ($super_user->update()) {

            echo json_encode(["message" => "Mofdification éffectué avec succès", "status" => "success", "alert" => alert('success', 'Votre compte admin <b>OuiPay</b> a été créer modifier avec succès')]);
        } else {

            echo json_encode(["message" => "Echec de la mofdification veuillez réessayer", "status" => "error", "alert" => alert('success', 'Echec de la modification')]);
        }
    } else {
        echo json_encode(
            ["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]
        );
    }
}

function delete_super_user()
{

    $id = $_POST["id"];

    if (!isset($id))
        routes::index();

    if (super_user::delete($id)) {

        echo json_encode(["message" => "Suppresion éffectué avec succès", "status" => "success"]);
    } else {

        echo json_encode(["message" => "Echec de la suppression", "status" => "error"]);
    }
}

function connexion_super_user()
{

    $requireds = ['login', 'password'];

    if (count(required($_POST, $requireds)) == 0 && token_true('_super_login')) {

        $_id = super_user::connexion($_POST['login'], $_POST['password']);

        if ($_id) {

            $user = super_user::find($_id);

            if ($user->active == 0) {
                echo json_encode(["message" => "Votre compte a été désactivé", "status" => "error", "alert" => alert('danger', 'Votre compte a été désactivé')]);
            } else {

                $_SESSION['IdSuper_user'] = $_id;


                $connect = new PDO("mysql:host=localhost;dbname=u698699576_ecole", "u698699576_ecole", "Lkmdigital@1234#");
                $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);




                // Récupération des informations de connexion
                $user_id = intval($_SESSION['IdSuper_user']);
                $login_time = date("Y-m-d H:i:s");

                // Préparation de la requête d'insertion
                $sql = "INSERT INTO login_history (user_id, login_time) VALUES (:user_id, :login_time)";
                $stmt = $connect->prepare($sql);

                // Liaison des variables à la requête
                $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
                $stmt->bindValue(':login_time', $login_time);

                // Exécution de la requête
                $stmt->execute();

                echo json_encode(["message" => "Connexion effectuée avec succès", "status" => "success", "alert" => alert('success', 'Connexion effectuée avec succès')]);
            }
        } else {

            echo json_encode(["message" => "Echec de la connexion <br> Verifiez vos coordonnées", "status" => "error", "alert" => alert('danger', 'Echec de la connexion <br> Verifiez vos coordonnées')]);
        }
    } else {
        echo json_encode(["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds), "alert" => alert('danger', 'Veuillez saisir tous les champs obligatoires')]);
    }
}

function deconnexion_super_user()
{


    if (super_user::deconnexion()) {

        header('location:login');
    }
}

if (function_exists($function)) {

    $function();
} else {

    routes::index();
}
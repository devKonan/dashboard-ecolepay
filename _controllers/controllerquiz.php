<?php
#Genéré par GeneratorClassV4.0.0 le 12-11-2024 à 17:17:10

session_start();
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";

spl_autoload_register(function ($class) {
    include "../_class/" . $class . ".php";
});

extract($_GET);


function get_quiz()
{
    // Récupérer et décoder le corps de la requête JSON
    $input = file_get_contents('php://input');
    $requestData = json_decode($input, true);

    // Vérifier que les paramètres 'classe' et 'type' sont présents
    $classe = $requestData['classe'] ?? null;
    $type = $requestData['type'] ?? null;

    if (!isset($classe) || !isset($type)) {
        echo json_encode(["message" => "Paramètres 'classe' et 'type' requis", "status" => "error"]);
        return;
    }

    // Connexion à la base de données
    $db = new PDO("mysql:host=localhost;dbname=u698699576_ecolepay", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    try {
        // Préparer la requête SQL
        $query = $db->prepare("SELECT * FROM quiz WHERE id_ecole = :id_ecole AND classe = :classe AND type = :type AND status = 0");
        $query->bindParam(':id_ecole', $id_ecole);
        $query->bindParam(':classe', $classe);
        $query->bindParam(':type', $type);

        // Exécuter la requête
        $query->execute();
        $quizzes = $query->fetchAll(PDO::FETCH_ASSOC);

        if ($quizzes) {
            echo json_encode(["message" => "Quiz récupérés avec succès", "status" => "success", "data" => $quizzes]);
        } else {
            echo json_encode(["message" => "Aucun quiz trouvé pour la classe et le type spécifiés", "status" => "error"]);
        }
    } catch (Exception $e) {
        echo json_encode(["message" => "Erreur lors de la récupération des données : " . $e->getMessage(), "status" => "error"]);
    }
}



function add_quiz()
{

    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $quiz = new quiz;
        $quiz->id_ecole = $_POST["id_ecole"];
        $quiz->type = $_POST["type"];
        $quiz->classe = $_POST["classe"];
        //$quiz->file=$_POST["file"];
        $quiz->status = 0;
        $quiz->date = date('Y-m-d H:i:s');

        $fichier = upload_file('fichier');
        $_POST['fichier'] = $fichier != false ? $fichier : "https://placeholder.com/500x350";
        $quiz->file = $_POST['fichier'];


        if ($quiz->add()) {

            echo json_encode(["message" => "Ajout éffectué avec succès", "status" => "success"]);
        } else {

            echo json_encode(["message" => "Echec de l'ajout veuillez réessayer", "status" => "error"]);
        }
    } else {
        echo json_encode(
            ["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]
        );
    }
}


function update_quiz()
{

    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $quiz = quiz::find($_POST["id"]);

        $quiz->type = $_POST["type"];
        $quiz->classe = $_POST["classe"];
        $quiz->file = $_POST["file"];
        $quiz->status = $_POST["status"];
        $quiz->date = $_POST["date"];


        if ($quiz->update()) {

            echo json_encode(["message" => "Mofdification éffectué avec succès", "status" => "success"]);
        } else {

            echo json_encode(["message" => "Echec de la mofdification veuillez réessayer", "status" => "error"]);
        }
    } else {
        echo json_encode(
            ["message" => "Veuillez saisir tous les champs obligatoires", "status" => "error", "fields" => required($_POST, $requireds)]
        );
    }
}

function delete_quiz()
{

    $id = $_GET["id"];

    if (!isset($id))
        routes::index();

    if (quiz::delete($id)) {

        echo json_encode(["message" => "Suppresion éffectué avec succès", "status" => "success"]);
    } else {

        echo json_encode(["message" => "Echec de la suppression", "status" => "error"]);
    }
}

if (function_exists($function)) {

    $function();
} else {

    routes::index();
}

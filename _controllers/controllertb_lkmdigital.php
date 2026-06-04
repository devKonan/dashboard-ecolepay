<?php
#Genéré par GeneratorClassV4.0.0 le 27-03-2023 à 00:05:50

session_start();
include "../_class/config.php";
include "../_constantes/constantes.php";
include "../_functions/functions.php";

// Charger l'autoloader Composer pour PhpSpreadsheet
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

spl_autoload_register(function ($class) {
    include "../_class/" . $class . ".php";
});

extract($_GET);

// Import PhpSpreadsheet classes
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;

function add_tb_lkmdigital()
{

    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $tb_lkmdigital = new tb_lkmdigital;

        $date_naissance_raw = $_POST["date_naissance"] ?? '';
        if (!empty($date_naissance_raw)) {
            $date = date_create($date_naissance_raw);
            $born = $date ? date_format($date, "d-m-Y") : null;
        } else {
            $born = null;
        }

        $tb_lkmdigital->id_ecole = $_POST["id_ecole"];
        $tb_lkmdigital->matricule = isset($_POST["matricule"]) ? trim($_POST["matricule"]) : '';
        $tb_lkmdigital->code_famille = trim($_POST["code_famille"] ?? '') !== '' ? trim($_POST["code_famille"]) : null;
        $tb_lkmdigital->nom = $_POST["nom"];
        $tb_lkmdigital->prenom = $_POST["prenom"];
        $tb_lkmdigital->date_naissance = $born;
        $tb_lkmdigital->lieu_naissance = $_POST["lieu_naissance"] ?? null;
        $tb_lkmdigital->classe = $_POST["classe"];
        $tb_lkmdigital->telephone = $_POST["telephone"];
        $tb_lkmdigital->telephone2 = trim($_POST["telephone2"] ?? '') !== '' ? trim($_POST["telephone2"]) : null;
        $tb_lkmdigital->affectation = isset($_POST["affectation"]) ? $_POST["affectation"] : 'non_affecte';


        if ($tb_lkmdigital->add()) {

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

function update_tb_lkmdigital()
{

    $requireds = [];

    if (count(required($_POST, $requireds)) == 0) {

        $tb_lkmdigital = tb_lkmdigital::find($_POST["id"]);

        $date_naissance_raw = $_POST["date_naissance"] ?? '';
        if (!empty($date_naissance_raw)) {
            $date = date_create($date_naissance_raw);
            $born = $date ? date_format($date, "d-m-Y") : null;
        } else {
            $born = null;
        }

        $tb_lkmdigital->id_ecole = $_POST["id_ecole"];
        $tb_lkmdigital->matricule = isset($_POST["matricule"]) ? trim($_POST["matricule"]) : '';
        $tb_lkmdigital->code_famille = trim($_POST["code_famille"] ?? '') !== '' ? trim($_POST["code_famille"]) : null;
        $tb_lkmdigital->nom = $_POST["nom"];
        $tb_lkmdigital->prenom = $_POST["prenom"];
        $tb_lkmdigital->date_naissance = $born;
        $tb_lkmdigital->lieu_naissance = $_POST["lieu_naissance"] ?? null;
        $tb_lkmdigital->classe = $_POST["classe"];
        $tb_lkmdigital->telephone = $_POST["telephone"];
        $tb_lkmdigital->telephone2 = trim($_POST["telephone2"] ?? '') !== '' ? trim($_POST["telephone2"]) : null;
        $tb_lkmdigital->affectation = isset($_POST["affectation"]) ? $_POST["affectation"] : 'non_affecte';


        if ($tb_lkmdigital->update()) {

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

function delete_tb_lkmdigital()
{

    $id = $_POST["id"];

    if (!isset($id))
        routes::index();

    if (tb_lkmdigital::delete($id)) {

        echo json_encode(["message" => "Suppresion effectuée", "status" => "success"]);
    } else {

        echo json_encode(["message" => "Echec de la suppression", "status" => "error"]);
    }
}

/**
 * Fonction pour télécharger le modèle CSV/Excel
 */
function download_template_tb_lkmdigital()
{
    $format = isset($_GET['format']) ? $_GET['format'] : 'csv';

    // Colonnes attendues dans le modèle (dans l'ordre exact de l'export)
    $headers = ['matricule', 'code_famille', 'nom', 'prenom', 'date_naissance', 'lieu_naissance', 'classe', 'telephone', 'telephone2', 'affectation'];

    if ($format === 'csv') {
        // Générer le fichier CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="modele_import_eleves.csv"');

        $output = fopen('php://output', 'w');

        // Ajouter BOM pour Excel UTF-8
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Écrire l'en-tête
        fputcsv($output, $headers, ',');

        // Écrire une ligne d'exemple
        $example = [
            'MAT001',
            'FAM001',
            'KOUAME',
            'Jean',
            '15-05-2010',
            'Abidjan',
            '6ème',
            '+2250701234567',
            '',
            'non_affecte'
        ];
        fputcsv($output, $example, ',');

        fclose($output);
        exit;
    } elseif ($format === 'xlsx' || $format === 'xls') {
        // Générer le fichier Excel si PhpSpreadsheet est disponible
        if (class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            try {
                $spreadsheet = new Spreadsheet();
                $sheet = $spreadsheet->getActiveSheet();

                // Définir l'en-tête
                $col = 1;
                foreach ($headers as $header) {
                    $sheet->setCellValueByColumnAndRow($col, 1, $header);
                    $col++;
                }

                // Ajouter une ligne d'exemple
                $example = [
                    'MAT001',
                    'FAM001',
                    'KOUAME',
                    'Jean',
                    '15-05-2010',
                    'Abidjan',
                    '6ème',
                    '+2250701234567',
                    '',
                    'non_affecte'
                ];
                $col = 1;
                foreach ($example as $value) {
                    $sheet->setCellValueByColumnAndRow($col, 2, $value);
                    $col++;
                }

                // Style de l'en-tête
                $sheet->getStyle('A1:J1')->getFont()->setBold(true);
                $sheet->getStyle('A1:J1')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FF4472C4');
                $sheet->getStyle('A1:J1')->getFont()->getColor()->setARGB('FFFFFFFF');

                // Auto-width des colonnes
                foreach (range('A', 'J') as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }

                // Générer le fichier
                $writer = new Xlsx($spreadsheet);

                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment; filename="modele_import_eleves.xlsx"');
                header('Cache-Control: max-age=0');

                $writer->save('php://output');
                exit;
            } catch (Exception $e) {
                // Si erreur, rediriger vers CSV
                header('Location: download_template_tb_lkmdigital?format=csv');
                exit;
            }
        } else {
            // Si PhpSpreadsheet n'est pas disponible, rediriger vers CSV
            header('Location: download_template_tb_lkmdigital?format=csv');
            exit;
        }
    }
}

/**
 * Fonction pour exporter les élèves existants au format CSV
 * Compatible avec l'import - peut être réimporté sans modification
 */
function export_eleves_csv()
{
    global $super_user;

    // Vérifier l'authentification
    if (!isset($_SESSION['IdSuper_user']) || empty($_SESSION['IdSuper_user'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'error', 'message' => 'Non autorisé']);
        return;
    }

    $id_ecole = (int) $super_user->id_ecole;

    // Récupérer les élèves de l'école
    $eleves = tb_lkmdigital::ListeEleves($id_ecole);

    if (empty($eleves)) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'error', 'message' => 'Aucun élève à exporter']);
        return;
    }

    // Colonnes dans l'ordre du modèle d'import (pour compatibilité bidirectionnelle)
    $headers = ['matricule', 'code_famille', 'nom', 'prenom', 'date_naissance', 'lieu_naissance', 'classe', 'telephone', 'telephone2', 'affectation'];

    // Générer le fichier CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="eleves_export_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');

    // Ajouter BOM pour Excel UTF-8
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    // Écrire l'en-tête
    fputcsv($output, $headers, ',');

    // Écrire les données des élèves
    foreach ($eleves as $eleve) {
        $row = [
            $eleve->matricule ?? '',
            $eleve->code_famille ?? '',
            $eleve->nom ?? '',
            $eleve->prenom ?? '',
            $eleve->date_naissance ?? '',
            $eleve->lieu_naissance ?? '',
            $eleve->classe ?? '',
            $eleve->telephone ?? '',
            $eleve->telephone2 ?? '',
            $eleve->affectation ?? 'non_affecte'
        ];
        fputcsv($output, $row, ',');
    }

    fclose($output);
    exit;
}

/**
 * Fonction pour importer les données en masse
 */
function bulk_import_tb_lkmdigital()
{
    // Définir les en-têtes JSON
    header('Content-Type: application/json; charset=utf-8');

    // Vérifier si un fichier a été uploadé
    if (!isset($_FILES['import_file']) || $_FILES['import_file']['error'] !== UPLOAD_ERR_OK) {
        $error_msg = "Aucun fichier n'a été sélectionné";
        if (isset($_FILES['import_file']['error'])) {
            switch ($_FILES['import_file']['error']) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    $error_msg = "Le fichier dépasse la taille maximale autorisée";
                    break;
                case UPLOAD_ERR_PARTIAL:
                    $error_msg = "Le fichier n'a été que partiellement téléchargé";
                    break;
                case UPLOAD_ERR_NO_FILE:
                    $error_msg = "Aucun fichier n'a été sélectionné";
                    break;
                default:
                    $error_msg = "Erreur lors de l'upload (code: " . $_FILES['import_file']['error'] . ")";
            }
        }
        echo json_encode([
            "message" => $error_msg,
            "status" => "error"
        ]);
        return;
    }

    $file = $_FILES['import_file'];

    // Récupérer l'id_ecole depuis POST ou depuis la session si disponible
    if (isset($_POST['id_ecole']) && !empty($_POST['id_ecole'])) {
        $id_ecole = intval($_POST['id_ecole']);
    } elseif (isset($_SESSION['IdSuper_user']) && !empty($_SESSION['IdSuper_user'])) {
        // Récupérer depuis la session si disponible
        global $super_user;
        if (isset($super_user) && isset($super_user->id_ecole)) {
            $id_ecole = intval($super_user->id_ecole);
        } else {
            $super_user_obj = super_user::find($_SESSION['IdSuper_user']);
            if ($super_user_obj && isset($super_user_obj->id_ecole)) {
                $id_ecole = intval($super_user_obj->id_ecole);
            } else {
                $id_ecole = 0;
            }
        }
    } else {
        $id_ecole = 0;
    }

    if ($id_ecole <= 0) {
        echo json_encode([
            "message" => "ID école manquant. Veuillez vous reconnecter.",
            "status" => "error"
        ]);
        return;
    }

    // Vérifier le type de fichier
    $allowed_extensions = ['csv', 'xlsx', 'xls'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed_extensions)) {
        echo json_encode([
            "message" => "Format de fichier non supporté. Utilisez CSV ou Excel (.xlsx, .xls)",
            "status" => "error"
        ]);
        return;
    }

    // Vérifier la taille (max 10MB)
    if ($file['size'] > 10 * 1024 * 1024) {
        echo json_encode([
            "message" => "Le fichier est trop volumineux (maximum 10MB)",
            "status" => "error"
        ]);
        return;
    }

    // Lire le fichier
    $temp_file = $file['tmp_name'];

    // Vérifier que le fichier temporaire existe
    if (!file_exists($temp_file) || !is_readable($temp_file)) {
        echo json_encode([
            "message" => "Erreur : Le fichier uploadé n'est pas accessible",
            "status" => "error"
        ]);
        return;
    }

    $data = read_import_file($temp_file);

    if ($data === false || empty($data)) {
        // Message d'erreur plus détaillé
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $error_msg = "Impossible de lire le fichier. ";

        if ($extension === 'csv') {
            $error_msg .= "Vérifiez que le fichier CSV est bien formaté avec des colonnes séparées par des virgules et un en-tête sur la première ligne.";
        } elseif (in_array($extension, ['xlsx', 'xls'])) {
            $error_msg .= "Vérifiez que le fichier Excel est valide. Assurez-vous que PhpSpreadsheet est installé.";
        } else {
            $error_msg .= "Format de fichier non reconnu.";
        }

        echo json_encode([
            "message" => $error_msg,
            "status" => "error",
            "debug" => [
                "file_name" => $file['name'],
                "file_size" => $file['size'],
                "extension" => $extension,
                "temp_file_exists" => file_exists($temp_file)
            ]
        ]);
        return;
    }

    // Toutes les colonnes possibles avec mapping des variations possibles
    $column_mappings = [
        'matricule' => ['matricule', 'matricules', 'mat', 'id', 'identifiant', 'code', 'numero', 'numéro', 'n°'],
        'code_famille' => ['code_famille', 'codefamille', 'code famille', 'famille', 'family_code', 'family', 'code_parent', 'codefam'],
        'nom' => ['nom', 'noms', 'lastname', 'last_name', 'family_name', 'surname', 'nom_famille', 'nom famille', 'nom de famille'],
        'prenom' => ['prenom', 'prénom', 'prenoms', 'prénoms', 'firstname', 'first_name', 'given_name', 'prenom_eleve', 'prenom eleve'],
        'date_naissance' => ['date_naissance', 'datenaissance', 'date naissance', 'naissance', 'date_de_naissance', 'date de naissance', 'birthdate', 'birth_date', 'date_of_birth', 'dob', 'date naiss'],
        'lieu_naissance' => ['lieu_naissance', 'lieunaissance', 'lieu naissance', 'lieu_de_naissance', 'lieu de naissance', 'birthplace', 'birth_place', 'place_of_birth', 'lieu naiss'],
        'classe' => ['classe', 'classes', 'class', 'niveau', 'grade', 'level', 'classe_eleve', 'classe eleve'],
        'telephone' => ['telephone', 'téléphone', 'tel', 'portable', 'mobile', 'phone', 'contact', 'numero', 'numéro', 'tel_parent', 'tel parent', 'contact_parent'],
        'telephone2' => ['telephone2', 'telephone_2', 'téléphone2', 'téléphone_2', 'tel2', 'tel_2', 'portable2', 'mobile2', 'phone2', 'contact2', 'second_telephone', 'second telephone', 'tel_secondaire'],
        'affectation' => ['affectation', 'affecte', 'affecté', 'affectation_eleve', 'statut', 'status', 'type', 'inscription_type', 'affecte_non_affecte']
    ];

    $all_columns = array_keys($column_mappings);
    $required_columns = ['nom', 'prenom', 'classe', 'telephone'];

    // Vérifier que toutes les colonnes requises sont présentes
    if (empty($data)) {
        echo json_encode([
            "message" => "Le fichier est vide ou ne contient pas de données",
            "status" => "error"
        ]);
        return;
    }

    $first_row = $data[0];
    $columns_present = array_keys($first_row);

    // Fonction pour normaliser un nom de colonne
    function normalizeColumnName($name) {
        $name = strtolower(trim($name));
        $name = str_replace([' ', '_', '-', '.', '/', '\\', '(', ')', '[', ']', '{', '}', '"', "'"], '', $name);
        $name = str_replace(['é', 'è', 'ê', 'ë'], 'e', $name);
        $name = str_replace(['à', 'â', 'ä'], 'a', $name);
        $name = str_replace(['ô', 'ö'], 'o', $name);
        $name = str_replace(['ù', 'û', 'ü'], 'u', $name);
        $name = str_replace(['ç'], 'c', $name);
        $name = str_replace(['ñ'], 'n', $name);
        $name = str_replace(['°'], '', $name);
        return $name;
    }

    // Construire un mapping inverse complet
    $reverse_mapping = [];
    foreach ($column_mappings as $standard => $variations) {
        foreach ($variations as $variation) {
            $reverse_mapping[normalizeColumnName($variation)] = $standard;
        }
    }

    // Mapper les colonnes présentes vers les noms standard
    $column_map = [];
    $unmatched_columns = [];
    foreach ($columns_present as $col) {
        $normalized = normalizeColumnName($col);
        if (isset($reverse_mapping[$normalized])) {
            $column_map[$col] = $reverse_mapping[$normalized];
        } else {
            $unmatched_columns[] = $col;
        }
    }

    // Vérifier les colonnes requises
    $missing_columns = [];
    foreach ($required_columns as $required_col) {
        if (!in_array($required_col, $column_map)) {
            $missing_columns[] = $required_col;
        }
    }

    if (!empty($missing_columns)) {
        echo json_encode([
            "message" => "Colonnes obligatoires manquantes : " . implode(', ', $missing_columns) .
                ". Colonnes trouvées : " . implode(', ', $columns_present) .
                ". Colonnes reconnues : " . implode(', ', array_unique($column_map)),
            "status" => "error"
        ]);
        return;
    }

    // Traiter chaque ligne
    $created_count = 0;
    $updated_count = 0;
    $unchanged_count = 0;
    $error_count = 0;
    $errors = [];
    $details = [];

    global $db;

    // Démarrer une transaction
    $db->beginTransaction();

    try {
        foreach ($data as $index => $row) {
            $row_num = $index + 2; // +2 car index commence à 0 et on a l'en-tête

            // Mapper les valeurs selon column_map
            $row_mapped = [];
            foreach ($row as $key => $value) {
                if (isset($column_map[$key])) {
                    $row_mapped[$column_map[$key]] = trim($value ?? '');
                }
            }

            // Extraction des valeurs avec valeurs vides par défaut pour colonnes manquantes
            $nom = $row_mapped['nom'] ?? '';
            $prenom = $row_mapped['prenom'] ?? '';
            $date_naissance = $row_mapped['date_naissance'] ?? '';
            $lieu_naissance = $row_mapped['lieu_naissance'] ?? '';
            $classe = $row_mapped['classe'] ?? '';
            $telephone = $row_mapped['telephone'] ?? '';
            $telephone2 = $row_mapped['telephone2'] ?? '';
            $matricule = $row_mapped['matricule'] ?? '';
            $code_famille = $row_mapped['code_famille'] ?? '';
            $affectation = $row_mapped['affectation'] ?? 'non_affecte';

            // Vérifier les champs obligatoires (seulement nom, prenom, classe, telephone)
            if (empty($nom) || empty($prenom) || empty($classe) || empty($telephone)) {
                $errors[] = "Ligne $row_num : Champs obligatoires manquants (nom, prénom, classe, téléphone)";
                $error_count++;
                $details[] = ['ligne' => $row_num, 'action' => 'erreur', 'raison' => 'Champs obligatoires manquants'];
                continue;
            }

            // Format de la date si fournie (optionnel)
            $date_formatted = '';
            if (!empty($date_naissance)) {
                $date_obj = false;
                $date_formats = ['d-m-Y', 'Y-m-d', 'd/m/Y', 'Y/m/d', 'd.m.Y'];

                foreach ($date_formats as $format) {
                    $date_obj = date_create_from_format($format, $date_naissance);
                    if ($date_obj !== false) {
                        break;
                    }
                }

                if ($date_obj === false) {
                    $date_obj = date_create($date_naissance);
                }

                if (!$date_obj) {
                    $errors[] = "Ligne $row_num : Format de date invalide : $date_naissance";
                    $error_count++;
                    $details[] = ['ligne' => $row_num, 'action' => 'erreur', 'raison' => 'Format de date invalide'];
                    continue;
                }
                $date_formatted = date_format($date_obj, "d-m-Y");
            }

            // Chercher si l'élève existe déjà
            $existing = tb_lkmdigital::findByMatriculeOrName($id_ecole, $matricule, $nom, $prenom, $date_formatted);

            if ($existing) {
                // Comparer les champs pour voir s'il y a des changements
                $changes = [];
                $updates = [];

                // Préparer les données à comparer/mettre à jour
                $fields_to_check = [
                    'matricule' => $matricule,
                    'code_famille' => $code_famille,
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'date_naissance' => $date_formatted,
                    'lieu_naissance' => $lieu_naissance,
                    'classe' => $classe,
                    'telephone' => $telephone,
                    'telephone2' => $telephone2,
                    'affectation' => $affectation
                ];

                foreach ($fields_to_check as $field => $new_value) {
                    $old_value = $existing->$field ?? '';
                    if ($field === 'telephone2' && ($old_value === null || $old_value === 'NULL')) {
                        $old_value = '';
                    }
                    if ($field === 'code_famille' && ($old_value === null || $old_value === 'NULL')) {
                        $old_value = '';
                    }
                    if ((string)$old_value !== (string)$new_value) {
                        $changes[] = "$field: '$old_value' → '$new_value'";
                        $updates[$field] = $new_value;
                    }
                }

                if (empty($updates)) {
                    // Aucun changement
                    $unchanged_count++;
                    $details[] = [
                        'ligne' => $row_num,
                        'action' => 'inchangé',
                        'eleve' => $nom . ' ' . $prenom,
                        'classe' => $classe
                    ];
                } else {
                    // Mettre à jour l'élève
                    if (tb_lkmdigital::updateStudent($existing->id, $updates)) {
                        $updated_count++;
                        $details[] = [
                            'ligne' => $row_num,
                            'action' => 'modifié',
                            'eleve' => $nom . ' ' . $prenom,
                            'classe' => $classe,
                            'changements' => $changes
                        ];
                    } else {
                        $errors[] = "Ligne $row_num : Erreur lors de la mise à jour de $nom $prenom";
                        $error_count++;
                        $details[] = ['ligne' => $row_num, 'action' => 'erreur', 'raison' => 'Échec mise à jour'];
                    }
                }
            } else {
                // Créer un nouvel élève
                $tb_lkmdigital = new tb_lkmdigital;
                $tb_lkmdigital->id_ecole = $id_ecole;
                $tb_lkmdigital->matricule = !empty($matricule) ? $matricule : '';
                $tb_lkmdigital->code_famille = !empty($code_famille) ? $code_famille : null;
                $tb_lkmdigital->nom = $nom;
                $tb_lkmdigital->prenom = $prenom;
                $tb_lkmdigital->date_naissance = $date_formatted;
                $tb_lkmdigital->lieu_naissance = $lieu_naissance;
                $tb_lkmdigital->classe = $classe;
                $tb_lkmdigital->telephone = $telephone;
                $tb_lkmdigital->telephone2 = !empty($telephone2) ? $telephone2 : null;
                $tb_lkmdigital->affectation = $affectation;

                if ($tb_lkmdigital->add()) {
                    $created_count++;
                    $details[] = [
                        'ligne' => $row_num,
                        'action' => 'créé',
                        'eleve' => $nom . ' ' . $prenom,
                        'classe' => $classe
                    ];
                } else {
                    $errors[] = "Ligne $row_num : Erreur lors de l'insertion de $nom $prenom";
                    $error_count++;
                    $details[] = ['ligne' => $row_num, 'action' => 'erreur', 'raison' => 'Échec insertion'];
                }
            }
        }

        // Valider la transaction
        $db->commit();

        // Construire le message de rapport
        $parts = [];
        if ($created_count > 0) $parts[] = "$created_count créé(s)";
        if ($updated_count > 0) $parts[] = "$updated_count modifié(s)";
        if ($unchanged_count > 0) $parts[] = "$unchanged_count inchangé(s)";
        if ($error_count > 0) $parts[] = "$error_count erreur(s)";

        if (empty($parts)) {
            $message = "Aucune donnée traitée";
            $status = "warning";
        } elseif ($error_count === 0) {
            $message = "✓ Import terminé : " . implode(', ', $parts);
            $status = "success";
        } else {
            $message = "⚠ Import terminé avec des erreurs : " . implode(', ', $parts);
            if (!empty($errors)) {
                $message .= " | " . implode('; ', array_slice($errors, 0, 3));
            }
            $status = $created_count > 0 || $updated_count > 0 ? "warning" : "error";
        }

        echo json_encode([
            "message" => $message,
            "status" => $status,
            "created" => $created_count,
            "updated" => $updated_count,
            "unchanged" => $unchanged_count,
            "errors" => $error_count,
            "details" => $details,
            "id_ecole" => $id_ecole
        ]);
    } catch (Exception $e) {
        // Annuler la transaction en cas d'erreur
        $db->rollBack();

        echo json_encode([
            "message" => "Erreur lors de l'import : " . $e->getMessage(),
            "status" => "error",
            "details" => $details
        ]);
    }
}

function promouvoir_tb_lkmdigital()
{
    $requireds = ['id_eleve', 'id_ecole', 'nouvelle_classe'];

    if (count(required($_POST, $requireds)) == 0) {
        $id_eleve = $_POST['id_eleve'];
        $id_ecole = $_POST['id_ecole'];
        $nouvelle_classe = $_POST['nouvelle_classe'];

        // Récupérer l'élève
        $eleve = tb_lkmdigital::find($id_eleve);

        if (!$eleve) {
            echo json_encode([
                "message" => "Élève non trouvé",
                "status" => "error"
            ]);
            return;
        }

        // Vérifier que la nouvelle classe est différente de l'actuelle
        if ($eleve->classe === $nouvelle_classe) {
            echo json_encode([
                "message" => "L'élève est déjà dans cette classe",
                "status" => "error"
            ]);
            return;
        }

        // Sauvegarder l'ancienne classe pour l'historique
        $ancienne_classe = $eleve->classe;

        // Mettre à jour la classe
        $eleve->classe = $nouvelle_classe;

        if ($eleve->update()) {
            echo json_encode([
                "message" => "L'élève a été promu avec succès de {$ancienne_classe} en {$nouvelle_classe}",
                "status" => "success",
                "ancienne_classe" => $ancienne_classe,
                "nouvelle_classe" => $nouvelle_classe
            ]);
        } else {
            echo json_encode([
                "message" => "Échec de la promotion",
                "status" => "error"
            ]);
        }
    } else {
        echo json_encode([
            "message" => "Veuillez saisir tous les champs obligatoires",
            "status" => "error",
            "fields" => required($_POST, $requireds)
        ]);
    }
}

function promotion_globale_tb_lkmdigital()
{
    $requireds = ['id_ecole', 'eleves_ids'];

    if (count(required($_POST, $requireds)) == 0) {
        $id_ecole = $_POST['id_ecole'];
        $eleves_ids_str = $_POST['eleves_ids'];
        $classe_source = $_POST['classe_source'] ?? '';
        $classe_destination = $_POST['classe_destination'] ?? '';

        // Parser les IDs des élèves (séparés par des virgules)
        $eleve_ids = array_filter(explode(',', $eleves_ids_str));

        // Définir les classes de sortie (fin de cycle)
        $classes_sortie = ['CM2', '3ème', 'Tle', 'Terminale', 'TL'];
        $is_sortie = in_array($classe_source, $classes_sortie);

        $promo_success = 0;
        $promo_error = 0;
        $sortie_success = 0;
        $sortie_error = 0;
        $details = [];

        foreach ($eleve_ids as $eleve_id) {
            $eleve = tb_lkmdigital::find($eleve_id);

            if (!$eleve) {
                $details[] = [
                    'eleve_id' => $eleve_id,
                    'status' => 'error',
                    'message' => 'Élève non trouvé'
                ];
                $is_sortie ? $sortie_error++ : $promo_error++;
                continue;
            }

            // ===== SORTIE / SUPPRESSION (dernière classe) =====
            if ($is_sortie) {
                if ($eleve->delete()) {
                    $sortie_success++;
                    $details[] = [
                        'eleve_id' => $eleve_id,
                        'nom' => $eleve->nom . ' ' . $eleve->prenom,
                        'action' => 'sortie',
                        'classe' => $eleve->classe,
                        'status' => 'success',
                        'message' => 'Élève supprimé du système'
                    ];
                } else {
                    $sortie_error++;
                    $details[] = [
                        'eleve_id' => $eleve_id,
                        'nom' => $eleve->nom . ' ' . $eleve->prenom,
                        'action' => 'sortie',
                        'status' => 'error',
                        'message' => 'Échec de la suppression'
                    ];
                }
            }
            // ===== PROMOTION =====
            else {
                if (empty($classe_destination)) {
                    $promo_error++;
                    $details[] = [
                        'eleve_id' => $eleve_id,
                        'nom' => $eleve->nom . ' ' . $eleve->prenom,
                        'action' => 'promotion',
                        'status' => 'error',
                        'message' => 'Nouvelle classe non spécifiée'
                    ];
                    continue;
                }

                if ($eleve->classe === $classe_destination) {
                    $promo_error++;
                    $details[] = [
                        'eleve_id' => $eleve_id,
                        'nom' => $eleve->nom . ' ' . $eleve->prenom,
                        'action' => 'promotion',
                        'status' => 'error',
                        'message' => 'Classe identique à l\'actuelle'
                    ];
                    continue;
                }

                $ancienne_classe = $eleve->classe;
                $eleve->classe = $classe_destination;

                if ($eleve->update()) {
                    $promo_success++;
                    $details[] = [
                        'eleve_id' => $eleve_id,
                        'nom' => $eleve->nom . ' ' . $eleve->prenom,
                        'action' => 'promotion',
                        'status' => 'success',
                        'ancienne_classe' => $ancienne_classe,
                        'nouvelle_classe' => $classe_destination
                    ];
                } else {
                    $promo_error++;
                    $details[] = [
                        'eleve_id' => $eleve_id,
                        'nom' => $eleve->nom . ' ' . $eleve->prenom,
                        'action' => 'promotion',
                        'status' => 'error',
                        'message' => 'Échec de la mise à jour'
                    ];
                }
            }
        }

        $total_success = $promo_success + $sortie_success;
        $total_error = $promo_error + $sortie_error;

        if ($total_success > 0) {
            $message = "Opération terminée : ";
            if ($promo_success > 0) {
                $message .= "{$promo_success} promotion(s), ";
            }
            if ($sortie_success > 0) {
                $message .= "{$sortie_success} sortie(s), ";
            }
            $message = rtrim($message, ', ') . " effectuée(s) avec succès";

            if ($total_error > 0) {
                $message .= " ({$total_error} erreur(s))";
            }

            echo json_encode([
                "message" => $message,
                "status" => "success",
                "details" => [
                    'promo_success' => $promo_success,
                    'promo_error' => $promo_error,
                    'sortie_success' => $sortie_success,
                    'sortie_error' => $sortie_error,
                    'items' => $details
                ]
            ]);
        } else {
            echo json_encode([
                "message" => "Aucune opération effectuée. {$total_error} erreur(s).",
                "status" => "error",
                "details" => [
                    'promo_success' => $promo_success,
                    'promo_error' => $promo_error,
                    'sortie_success' => $sortie_success,
                    'sortie_error' => $sortie_error,
                    'items' => $details
                ]
            ]);
        }
    } else {
        echo json_encode([
            "message" => "Veuillez saisir tous les champs obligatoires",
            "status" => "error",
            "fields" => required($_POST, $requireds)
        ]);
    }
}

if (function_exists($function)) {

    $function();
} else {

    routes::index();
}

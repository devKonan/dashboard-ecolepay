<?php
session_start();
require_once("../_functions/functions.php");
require_once("../_functions/academic_year_helper.php");
require_once("../_class/payer.php");
require_once("../_class/tb_lkmdigital.php");
include __DIR__ . '/../_class/config.php';
include __DIR__ . '/../_constantes/constantes.php';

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

if ($function === 'save_payer_manuel') {
    save_payer_manuel($id_ecole, $id_super);
} elseif ($function === 'delete_payer_manuel') {
    delete_payer_manuel($id_ecole);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Fonction inconnue']);
}

function save_payer_manuel($id_ecole, $id_super)
{
    global $db;

    $id_eleve       = (int) ($_POST['id_eleve'] ?? 0);
    $mode           = strtoupper(trim($_POST['mode_paiement'] ?? ''));
    $date_paiement  = trim($_POST['date_paiement'] ?? '');
    // Calcul automatique de l'année scolaire basé sur la date de paiement
    $annee_scolaire = getAnneeScolaire($date_paiement);
    $numero_cheque  = trim($_POST['numero_cheque'] ?? '');
    $banque         = trim($_POST['banque'] ?? '');
    $commentaire    = trim($_POST['commentaire'] ?? '');
    $services_in    = $_POST['services'] ?? [];

    if ($id_eleve <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Élève requis']); return;
    }
    if (!in_array($mode, ['ESPECES', 'CHEQUE', 'VIREMENT'], true)) {
        echo json_encode(['status' => 'error', 'message' => 'Mode de paiement invalide']); return;
    }
    if (empty($date_paiement)) {
        echo json_encode(['status' => 'error', 'message' => 'Date de paiement requise']); return;
    }
    if (empty($annee_scolaire)) {
        echo json_encode(['status' => 'error', 'message' => 'Année scolaire requise']); return;
    }
    if ($mode === 'CHEQUE' && $numero_cheque === '') {
        echo json_encode(['status' => 'error', 'message' => 'Numéro de chèque requis']); return;
    }
    if (($mode === 'CHEQUE' || $mode === 'VIREMENT') && $banque === '') {
        echo json_encode(['status' => 'error', 'message' => 'Banque requise']); return;
    }

    // Vérifier que l'élève appartient bien à l'école du super_user
    $q = $db->prepare("SELECT id, nom, prenom, classe, matricule FROM tb_lkmdigital WHERE id = :id AND id_ecole = :id_ecole LIMIT 1");
    $q->execute(['id' => $id_eleve, 'id_ecole' => $id_ecole]);
    $eleve = $q->fetch(PDO::FETCH_OBJ);
    if (!$eleve) {
        echo json_encode(['status' => 'error', 'message' => 'Élève introuvable dans votre école']); return;
    }

    // Construire la liste des services payés (name + amount > 0)
    $services_payes = [];
    $montant_total = 0;
    if (is_array($services_in)) {
        foreach ($services_in as $name => $amount) {
            $montant = (int) $amount;
            if ($montant > 0) {
                $services_payes[] = ['name' => $name, 'amount' => $montant];
                $montant_total += $montant;
            }
        }
    }

    if ($montant_total <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Sélectionnez au moins un service avec un montant > 0']); return;
    }

    $student_payload = [[
        'id_eleve' => (int) $eleve->id,
        'nom'      => $eleve->nom,
        'prenom'   => $eleve->prenom,
        'classe'   => $eleve->classe,
        'services' => $services_payes,
    ]];

    $reference = 'MANUEL_' . time() . '_' . CodeActivation(4);
    $date_transaction = date('Y-m-d H:i:s', strtotime($date_paiement));

    $sql = "INSERT INTO payer
        (id_ecole, id_user, id_eleve, mode_paiement, montant_initial, montant, reference,
         date_transaction, statut, type, abonnement, annee_scolaire, services, all_students,
         is_manuel, numero_cheque, banque, commentaire, enregistre_par)
        VALUES
        (:id_ecole, NULL, :id_eleve, :mode, :montant_initial, :montant, :reference,
         :date_transaction, 1, 'MULTI_PAIEMENT', 0, :annee_scolaire, :services, :all_students,
         1, :numero_cheque, :banque, :commentaire, :enregistre_par)";
    $ins = $db->prepare($sql);
    $ok = $ins->execute([
        'id_ecole'         => $id_ecole,
        'id_eleve'         => $id_eleve,
        'mode'             => $mode,
        'montant_initial'  => $montant_total,
        'montant'          => $montant_total,
        'reference'        => $reference,
        'date_transaction' => $date_transaction,
        'annee_scolaire'   => $annee_scolaire,
        'services'         => json_encode($services_payes, JSON_UNESCAPED_UNICODE),
        'all_students'     => json_encode($student_payload, JSON_UNESCAPED_UNICODE),
        'numero_cheque'    => $mode === 'CHEQUE' ? $numero_cheque : null,
        'banque'           => in_array($mode, ['CHEQUE', 'VIREMENT']) ? $banque : null,
        'commentaire'      => $commentaire !== '' ? $commentaire : null,
        'enregistre_par'   => $id_super,
    ]);

    if ($ok) {
        $id_paiement = $db->lastInsertId();

        // Marquer les tranches en attente comme payées pour chaque service payé
        foreach ($services_payes as $service) {
            $type_normalise = tb_eleve_tarifs::normalizeType($service['name']);

            // Récupérer le tarif élève correspondant
            $qTarif = $db->prepare("SELECT id FROM tb_eleve_tarifs WHERE id_eleve = :id_eleve AND id_ecole = :id_ecole AND type = :type AND annee_scolaire = :annee_scolaire LIMIT 1");
            $qTarif->execute([
                'id_eleve'       => $id_eleve,
                'id_ecole'       => $id_ecole,
                'type'           => $type_normalise,
                'annee_scolaire' => $annee_scolaire,
            ]);
            $tarif = $qTarif->fetch(PDO::FETCH_OBJ);
            if (!$tarif) continue;

            // Marquer les tranches en attente dans l'ordre, jusqu'à épuisement du montant payé
            $reste = (int) $service['amount'];
            $qTranches = $db->prepare("SELECT id, montant FROM tb_eleve_tranches WHERE id_eleve_tarif = :id_tarif AND statut = 'en_attente' ORDER BY numero_tranche ASC");
            $qTranches->execute(['id_tarif' => $tarif->id]);
            $tranches = $qTranches->fetchAll(PDO::FETCH_OBJ);

            foreach ($tranches as $tranche) {
                if ($reste <= 0) break;
                $reste -= (int) $tranche->montant;
                $db->prepare("UPDATE tb_eleve_tranches SET statut = 'payee', id_paiement = :id_paiement WHERE id = :id")
                   ->execute(['id_paiement' => $id_paiement, 'id' => $tranche->id]);
            }
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Paiement manuel enregistré',
            'id' => $id_paiement,
            'reference' => $reference,
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => "Échec de l'enregistrement"]);
    }
}

function delete_payer_manuel($id_ecole)
{
    global $db;
    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'ID requis']); return;
    }

    // Ne supprimer que si c'est bien un paiement manuel de l'école du super_user
    $q = $db->prepare("DELETE FROM payer WHERE id = :id AND id_ecole = :id_ecole AND is_manuel = 1");
    $ok = $q->execute(['id' => $id, 'id_ecole' => $id_ecole]);

    echo json_encode([
        'status' => ($ok && $q->rowCount() > 0) ? 'success' : 'error',
        'message' => ($ok && $q->rowCount() > 0) ? 'Paiement supprimé' : 'Suppression impossible',
    ]);
}

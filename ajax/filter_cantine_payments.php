<?php
/**
 * Filtre AJAX pour les paiements cantine : payer (Wave/Orange/MTN) + wallet_transactions (débit wallet)
 */
require_once '../_class/config.php';
require_once '../_class/payer.php';
require_once '../_class/wallet_transactions.php';

session_start();
if (!isset($_SESSION['IdSuper_user'])) {
    die(json_encode(['success' => false, 'message' => 'Non autorisé']));
}

$id_ecole = isset($_GET['id_ecole']) ? intval($_GET['id_ecole']) : 0;
$date_debut = isset($_GET['date_debut']) ? $_GET['date_debut'] : null;
$date_fin = isset($_GET['date_fin']) ? $_GET['date_fin'] : null;
$recherche = isset($_GET['recherche']) ? trim($_GET['recherche']) : null;
$id_plat = isset($_GET['id_plat']) ? intval($_GET['id_plat']) : null;
$source = isset($_GET['source']) ? $_GET['source'] : 'all'; // all, payer, wallet

if ($id_ecole <= 0) {
    echo json_encode(['success' => false, 'message' => 'École invalide']);
    exit;
}

try {
    $payments_payer = [];
    $payments_wallet = [];
    $montant_jour_payer = 0;
    $montant_jour_wallet = 0;
    $montant_total_payer = 0;
    $montant_total_wallet = 0;
    $aujourd_hui = date('Y-m-d');

    // 1. Paiements depuis table payer (Wave, Orange, MTN)
    if ($source === 'all' || $source === 'payer') {
        $payments_payer = payer::paymentsFiltered($id_ecole, $date_debut, $date_fin);
        $payments_payer = array_filter($payments_payer, function($p) {
            return strtolower($p->type) === 'cantine' || strtolower($p->type) === 'cantines';
        });
        $payments_payer = array_values($payments_payer);

        // Filtre recherche
        if ($recherche) {
            $payments_payer = array_filter($payments_payer, function($p) use ($recherche) {
                $search = strtolower($recherche);
                return (isset($p->nom_parent) && stripos($p->nom_parent, $search) !== false) ||
                       (isset($p->eleve) && stripos($p->eleve, $search) !== false) ||
                       (isset($p->nom_eleve) && stripos($p->nom_eleve, $search) !== false) ||
                       (isset($p->reference) && stripos($p->reference, $search) !== false);
            });
            $payments_payer = array_values($payments_payer);
        }

        $montant_total_payer = array_sum(array_map(function($p) { return $p->montant_initial ?? 0; }, $payments_payer));
        foreach ($payments_payer as $p) {
            $dt = isset($p->date_transaction) ? substr($p->date_transaction, 0, 10) : '';
            if ($dt === $aujourd_hui) $montant_jour_payer += intval($p->montant_initial ?? 0);
        }
    }

    // 2. Paiements depuis wallet_transactions
    if ($source === 'all' || $source === 'wallet') {
        $payments_wallet = wallet_transactions::paiementsCantineWallet($id_ecole, $date_debut, $date_fin, $recherche, $id_plat);
        $montant_total_wallet = array_sum(array_map(function($p) { return $p->montant ?? 0; }, $payments_wallet));
        $montant_jour_wallet = wallet_transactions::montantCantineWalletDuJour($id_ecole);
    }

    // Fusionner pour l'affichage
    $all_payments = [];
    foreach ($payments_payer as $p) {
        $all_payments[] = [
            'source' => 'payer',
            'id' => $p->id,
            'montant' => $p->montant_initial ?? 0,
            'eleve_nom' => $p->eleve ?? $p->nom_eleve ?? '-',
            'parent_nom' => $p->nom_parent ?? '-',
            'classe' => $p->classe ?? '-',
            'mode_paiement' => $p->mode_paiement ?? 'Mobile',
            'reference' => $p->reference ?? '-',
            'date' => $p->date_transaction ?? '',
            'plats' => null,
        ];
    }
    foreach ($payments_wallet as $p) {
        $details = json_decode($p->details ?? '{}', true);
        $plats = isset($details['plats']) ? $details['plats'] : [];
        $all_payments[] = [
            'source' => 'wallet',
            'id' => $p->id_transaction ?? $p->id,
            'montant' => $p->montant ?? 0,
            'eleve_nom' => trim(($p->eleve_prenom ?? '') . ' ' . ($p->eleve_nom ?? '')),
            'parent_nom' => trim(($p->parent_prenom ?? '') . ' ' . ($p->parent_nom ?? '')),
            'classe' => $p->eleve_classe ?? '-',
            'mode_paiement' => 'Wallet parent',
            'reference' => 'TX-' . ($p->id_transaction ?? $p->id),
            'date' => $p->created_at ?? '',
            'plats' => $plats,
        ];
    }

    // Trier par date décroissante
    usort($all_payments, function($a, $b) {
        return strcmp($b['date'], $a['date']);
    });

    $montant_jour_total = $montant_jour_payer + $montant_jour_wallet;
    echo json_encode([
        'success' => true,
        'payments' => $all_payments,
        'totals' => [
            'montant_jour' => $montant_jour_total,
            'montant_total_periode' => $montant_total_payer + $montant_total_wallet,
            'montant_payer' => $montant_total_payer,
            'montant_wallet' => $montant_total_wallet,
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

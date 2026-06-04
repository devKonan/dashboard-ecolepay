<?php
require_once '../_config/config.php';
require_once '../_class/payer.php';

// Vérifier si l'utilisateur est connecté
session_start();
if (!isset($_SESSION['user'])) {
    die(json_encode(['success' => false, 'message' => 'Non autorisé']));
}

// Récupérer les paramètres
$id_ecole = isset($_GET['id_ecole']) ? intval($_GET['id_ecole']) : 0;
$date_debut = isset($_GET['date_debut']) ? $_GET['date_debut'] : null;
$date_fin = isset($_GET['date_fin']) ? $_GET['date_fin'] : null;

try {
    // Récupérer les paiements filtrés
    $payments = payer::paymentsFiltered($id_ecole, $date_debut, $date_fin);
    
    // Calculer les totaux par type
    $totals = [
        'scolarite' => 0,
        'transport' => 0,
        'cantine' => 0,
        'extra' => 0
    ];
    
    foreach ($payments as $payment) {
        switch (strtolower($payment->type)) {
            case 'scolarité':
                $totals['scolarite'] += $payment->montant_initial;
                break;
            case 'transport':
                $totals['transport'] += $payment->montant_initial;
                break;
            case 'cantine':
                $totals['cantine'] += $payment->montant_initial;
                break;
            case 'extra scolaire':
                $totals['extra'] += $payment->montant_initial;
                break;
        }
    }
    
    // Retourner les résultats
    echo json_encode([
        'success' => true,
        'payments' => $payments,
        'totals' => $totals
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la récupération des données: ' . $e->getMessage()
    ]);
} 
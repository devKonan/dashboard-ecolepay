<?php
global $super_user;
/*ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);*/

// Définir l'encodage correct pour les caractères accentués
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');

/**
 * Fonction pour décoder les données étudiants avec gestion robuste du JSON
 */
function decodeStudentsData($all_students)
{
    // Nettoyer et décoder les données JSON
    $all_students_clean = trim($all_students, '"');
    $all_students_clean = stripslashes($all_students_clean);

    // Tentative de décodage JSON
    $students = json_decode($all_students_clean, true);

    // Si le premier décodage échoue, essayer un double décodage
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($students)) {
        $students = json_decode($all_students_clean, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($students)) {
            return [];
        }
    }

    return $students;
}

/**
 * Fonction pour nettoyer les noms avec gestion des caractères spéciaux et unicode
 */
function cleanName($name)
{
    if (empty($name)) return '';

    // Remplacements des séquences unicode les plus courantes
    $replacements = [
        'u00e9' => 'é',
        'u00e8' => 'è',
        'u00ea' => 'ê',
        'u00eb' => 'ë',
        'u00e0' => 'à',
        'u00e1' => 'á',
        'u00e2' => 'â',
        'u00e4' => 'ä',
        'u00e7' => 'ç',
        'u00ee' => 'î',
        'u00ef' => 'ï',
        'u00ec' => 'ì',
        'u00ed' => 'í',
        'u00f4' => 'ô',
        'u00f6' => 'ö',
        'u00f2' => 'ò',
        'u00f3' => 'ó',
        'u00f9' => 'ù',
        'u00fa' => 'ú',
        'u00fb' => 'û',
        'u00fc' => 'ü',
        'u00ff' => 'ÿ',
        'u00fd' => 'ý',
        'u00c9' => 'É',
        'u00c8' => 'È',
        'u00ca' => 'Ê',
        'u00cb' => 'Ë',
        'u00c0' => 'À',
        'u00c1' => 'Á',
        'u00c2' => 'Â',
        'u00c4' => 'Ä',
        'u00c7' => 'Ç',
        'u00ce' => 'Î',
        'u00cf' => 'Ï',
        'u00cc' => 'Ì',
        'u00cd' => 'Í',
        'u00d4' => 'Ô',
        'u00d6' => 'Ö',
        'u00d2' => 'Ò',
        'u00d3' => 'Ó',
        'u00d9' => 'Ù',
        'u00da' => 'Ú',
        'u00db' => 'Û',
        'u00dc' => 'Ü',
        'u00dd' => 'Ý',
        'u017d' => 'ž',  // Pour les cas comme "5u017dme3"
        'u017e' => 'ž',
        'u0161' => 'š',
        'u0160' => 'Š',
        'u010d' => 'č',
        'u010c' => 'Č',
    ];

    // Appliquer tous les remplacements
    $name = str_replace(array_keys($replacements), array_values($replacements), $name);

    // Gestion des séquences de type "1u00e8re" -> "1ère"
    $name = preg_replace('/(\d+)u00e8re/', '$1ère', $name);
    $name = preg_replace('/(\d+)u00e9me/', '$1ème', $name);

    // Nettoyer les caractères parasites
    $name = preg_replace('/[^\p{L}\p{N}\s\-\'\.]/u', '', $name);

    return trim($name);
}

/**
 * Classifie un nom de service en catégorie standardisée
 */
function classifyService($service_name_raw, $id_ecole = null)
{
    $name = strtolower(trim(cleanName($service_name_raw)));
    $name_upper = strtoupper(trim(cleanName($service_name_raw)));

    if ($id_ecole == 73) {
        if (strpos($name_upper, 'CAREER GUIDANCE') !== false || strpos($name, 'career guidance') !== false || strpos($name, 'orientation') !== false) {
            return 'career_guidance';
        } elseif (strpos($name_upper, 'IBSA ONLINE') !== false || strpos($name, 'ibsa online') !== false || strpos($name, 'ibsa') !== false) {
            return 'ibsa_online';
        } elseif (strpos($name_upper, 'ICIP') !== false || strpos($name, 'icip') !== false) {
            return 'icip';
        }
        return 'autre_paiements';
    }

    if (strpos($name, 'frais d\'inscription') !== false || strpos($name, 'inscription') !== false) {
        return 'inscriptions';
    } elseif (strpos($name, 'scolarité') !== false || strpos($name, 'scolarite') !== false || strpos($name, 'frais de scolarité') !== false) {
        return 'scolarite';
    } elseif (strpos($name, 'cantine') !== false) {
        return 'cantine';
    } elseif (strpos($name, 'transport') !== false) {
        return 'transport';
    } elseif (strpos($name, 'internat') !== false) {
        return 'internat';
    } elseif (strpos($name, 'kit') !== false || strpos($name, 'fourniture') !== false) {
        return 'kits_scolaires';
    } elseif (strpos($name, 'uniforme') !== false) {
        return 'uniformes';
    }
    return 'autre_paiements';
}

/**
 * Calcule les totaux par service sans doublons
 */
function calculateServiceTotals($payments, $id_ecole = null)
{
    if ($id_ecole == 73) {
        $service_totals = ['career_guidance' => 0, 'ibsa_online' => 0, 'icip' => 0, 'autre_paiements' => 0];
    } else {
        $service_totals = ['scolarite' => 0, 'inscriptions' => 0, 'cantine' => 0, 'transport' => 0, 'internat' => 0, 'kits_scolaires' => 0, 'uniformes' => 0, 'autre_paiements' => 0];
    }

    $processed_payment_ids = [];

    foreach ($payments as $payer) {
        if (in_array($payer->id, $processed_payment_ids)) continue;
        $processed_payment_ids[] = $payer->id;

        $students = decodeStudentsData($payer->all_students);
        if (!empty($students)) {
            foreach ($students as $student) {
                if (isset($student['services']) && is_array($student['services'])) {
                    foreach ($student['services'] as $service) {
                        if (isset($service['amount']) && $service['amount'] > 0) {
                            $category = classifyService($service['name'], $id_ecole);
                            $service_totals[$category] += $service['amount'];
                        }
                    }
                }
            }
        }
    }

    return $service_totals;
}

/**
 * Vérifie si un paiement contient au moins un service de la catégorie donnée
 */
function paymentHasService($payer, $service_filter, $id_ecole = null)
{
    $students = decodeStudentsData($payer->all_students);
    if (empty($students)) return false;

    foreach ($students as $student) {
        if (isset($student['services']) && is_array($student['services'])) {
            foreach ($student['services'] as $service) {
                if (isset($service['amount']) && $service['amount'] > 0) {
                    if (classifyService($service['name'], $id_ecole) === $service_filter) {
                        return true;
                    }
                }
            }
        }
    }
    return false;
}
?>

<style>
    /* Styles pour le tableau scrollable */
    .table-wrapper {
        position: relative;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-bottom: 1rem;
    }

    .table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    /* Fixer la largeur des colonnes pour éviter le redimensionnement indésirable */
    #datatable1 th,
    #datatable1 td {
        min-width: 100px;
    }

    #datatable1 th:nth-child(1),
    #datatable1 td:nth-child(1) {
        min-width: 120px;
    }

    #datatable1 th:nth-child(4),
    #datatable1 td:nth-child(4) {
        min-width: 200px;
    }

    #datatable1 th:nth-child(7),
    #datatable1 td:nth-child(7) {
        min-width: 150px;
    }

    #datatable1 td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .widget-4 .card-profile-img,
    .camera {
        pointer-events: auto;
        cursor: pointer;
    }

    .widget-4 .card-profile-img img {
        width: 100px;
        height: 100px;
    }

    /* --- Dashboard Header --- */
    .dashboard-header {
        background: #fff;
        border-bottom: 1px solid #e9ecef;
        padding: 20px 30px 0;
    }

    .dashboard-header-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .dashboard-title {
        font-size: 22px;
        font-weight: 700;
        color: #1b2e4b;
        margin: 0;
    }

    .dashboard-school {
        font-size: 13px;
        color: #8392a5;
        font-weight: 500;
    }

    /* --- Barre de filtres unifiée --- */
    .filters-bar {
        display: flex;
        align-items: center;
        gap: 0;
        border-top: 1px solid #e9ecef;
        padding-top: 12px;
        padding-bottom: 12px;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-group-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #8392a5;
        white-space: nowrap;
        margin-right: 4px;
    }

    .filter-divider {
        width: 1px;
        height: 28px;
        background: #d0d7de;
        margin: 0 16px;
    }

    /* Inputs date */
    .filter-date-input {
        border: 1px solid #d0d7de;
        border-radius: 6px;
        padding: 5px 10px;
        font-size: 13px;
        color: #495057;
        width: 145px;
        transition: border-color 0.2s;
        background: #f8f9fa;
    }

    .filter-date-input:focus {
        border-color: #0866C6;
        outline: none;
        box-shadow: 0 0 0 2px rgba(8,102,198,0.1);
        background: #fff;
    }

    .filter-date-sep {
        color: #8392a5;
        font-size: 12px;
        font-weight: 500;
    }

    /* Select classe */
    .filter-select {
        border: 1px solid #d0d7de;
        border-radius: 6px;
        padding: 5px 28px 5px 10px;
        font-size: 13px;
        font-weight: 500;
        color: #495057;
        background: #f8f9fa url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='6'%3E%3Cpath d='M0 0l4 6 4-6z' fill='%238392a5'/%3E%3C/svg%3E") no-repeat right 10px center;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        cursor: pointer;
        transition: all 0.15s ease;
        max-width: 180px;
    }

    .filter-select:focus {
        border-color: #0866C6;
        outline: none;
        box-shadow: 0 0 0 2px rgba(8,102,198,0.1);
        background-color: #fff;
    }

    .filter-select.has-value {
        border-color: #0866C6;
        background-color: #f0f7ff;
        color: #0866C6;
        font-weight: 600;
    }

    /* Bouton filtrer */
    .btn-filter-apply {
        padding: 5px 14px;
        border-radius: 6px;
        border: none;
        background: #0866C6;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
        line-height: 1.4;
    }

    .btn-filter-apply:hover {
        background: #0554a3;
    }

    /* Raccourcis date */
    .shortcut-btn {
        padding: 4px 10px;
        border-radius: 4px;
        border: 1px solid #e2e6ea;
        background: #f8f9fa;
        color: #5b6b7e;
        font-size: 11px;
        cursor: pointer;
        transition: all 0.15s;
        font-weight: 500;
    }

    .shortcut-btn:hover {
        background: #e8f0fe;
        border-color: #0866C6;
        color: #0866C6;
    }

    .shortcut-btn.reset {
        border-color: #e5a0a7;
        color: #dc3545;
        background: #fef5f5;
    }

    .shortcut-btn.reset:hover {
        background: #fde8e8;
    }

    .shortcuts-group {
        display: flex;
        gap: 4px;
        margin-left: 8px;
    }

    /* Bandeau filtre actif */
    .active-filter-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: linear-gradient(135deg, #e8f4fd, #d6eaf8);
        border-radius: 8px;
        padding: 10px 16px;
        margin: 12px 20px 0;
        font-size: 13px;
        color: #1b4f72;
    }

    .active-filter-banner strong {
        color: #0866C6;
    }

    .active-filter-banner .btn-clear {
        padding: 4px 12px;
        border-radius: 5px;
        border: 1px solid #aed6f1;
        background: #fff;
        color: #2980b9;
        font-size: 12px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.15s;
    }

    .active-filter-banner .btn-clear:hover {
        background: #d6eaf8;
    }

    @media (max-width: 992px) {
        .filters-bar {
            flex-wrap: wrap;
            gap: 10px;
        }
        .filter-divider {
            display: none;
        }
        .filter-group {
            width: 100%;
        }
        .shortcuts-group {
            margin-left: 0;
            margin-top: 4px;
        }
    }

    @media (max-width: 576px) {
        .dashboard-header {
            padding: 15px 15px 0;
        }
        .dashboard-header-top {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
        .filter-date-input {
            width: 100%;
        }
    }

    /* Couleurs personnalisées pour les services */
    .bg-service-scolarite {
        background: linear-gradient(135deg, #007bff, #0056b3) !important;
    }

    .bg-service-cantine {
        background: linear-gradient(135deg, #fd7e14, #e55a00) !important;
    }

    .bg-service-transport {
        background: linear-gradient(135deg, #28a745, #1e7e34) !important;
    }

    .bg-service-internat {
        background: linear-gradient(135deg, #6610f2, #4c0a99) !important;
    }

    .bg-service-kits {
        background: linear-gradient(135deg, #20c997, #17a085) !important;
    }

    .bg-service-uniformes {
        background: linear-gradient(135deg, #e83e8c, #c2185b) !important;
    }

    .bg-service-autre {
        background: linear-gradient(135deg, #6f42c1, #5a2d91) !important;
    }

    .bg-service-inscription {
        background: linear-gradient(135deg, #845EC2, #6B3FA0) !important;
    }

    /* Styles pour les grilles responsives - Layout 3x3 */
    .services-dashboard {
        margin-bottom: 2rem;
    }

    .services-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .services-row:last-child {
        margin-bottom: 0;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .services-row {
            grid-template-columns: 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }
    }

    @media (min-width: 769px) and (max-width: 1024px) {
        .services-row {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }
    }

    .service-card {
        border-radius: 15px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .service-card {
        cursor: pointer;
        user-select: none;
    }

    .service-card.active-filter {
        outline: 3px solid #fff;
        box-shadow: 0 0 0 5px rgba(8,102,198,0.5), 0 10px 25px rgba(0, 0, 0, 0.2);
        transform: translateY(-5px);
    }

    .service-card .filter-indicator {
        display: none;
        position: absolute;
        top: 8px;
        right: 12px;
        background: #fff;
        color: #0866C6;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        line-height: 24px;
        text-align: center;
        font-size: 12px;
        font-weight: bold;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    .service-card.active-filter .filter-indicator {
        display: block;
    }

    .service-card .pd-25 {
        position: relative;
    }
</style>

<?php
$role = admin_role($super_user->role);
$is_utilisateur = is_utilisateur($super_user->role);
if ($role || $is_utilisateur) {
    // Récupérer la liste des classes dès le début (utilisée dans la barre de filtres)
    $all_classes = classes::ListeClasses($super_user->id_ecole);
?>
    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">

        <!-- Dashboard Header unifié -->
        <div class="dashboard-header">
            <div class="dashboard-header-top">
                <h4 class="dashboard-title">Dashboard</h4>
                <span class="dashboard-school">
                    <i class="fa fa-building-o"></i>
                    <?php
                    $test = tb_ecole::find($super_user->id_ecole);
                    $ecole = tb_ecole::get("code", $super_user->first_name)[0];
                    $name = $test->nom;
                    echo $name;
                    ?>
                </span>
            </div>

            <!-- Barre de filtres compacte sur une seule ligne -->
            <div class="filters-bar">
                <!-- Groupe : Année scolaire -->
                <?php $active_annee = $_POST['annee_scolaire'] ?? ''; ?>
                <div class="filter-group">
                  
                    <select id="annee_filter" class="filter-select <?= $active_annee ? 'has-value' : '' ?>" onchange="submitAnneeFilter(this.value)">
                        <option value="">Toutes les années</option>
                        <option value="2025-2026" <?= $active_annee === '2025-2026' ? 'selected' : '' ?>>2025 - 2026</option>
                        <option value="2026-2027" <?= $active_annee === '2026-2027' ? 'selected' : '' ?>>2026 - 2027</option>
                    </select>
                </div>

                <div class="filter-divider"></div>

                <!-- Groupe : Période personnalisée -->
                <div class="filter-group">
                    
                    <input type="date" class="filter-date-input" id="date_debut">
                    <span class="filter-date-sep">au</span>
                    <input type="date" class="filter-date-input" id="date_fin">
                    <button type="button" class="btn-filter-apply" onclick="submitFilterForm()">Filtrer</button>
                </div>

                <div class="filter-divider"></div>

                <!-- Groupe : Classe -->
                <div class="filter-group">
                   
                    <select id="class_filter" class="filter-select <?= $active_class_filter ? 'has-value' : '' ?>" onchange="submitClassFilter(this.value)">
                        <option value="">Toutes les classes</option>
                        <?php foreach ($all_classes as $classe): ?>
                            <option value="<?= htmlspecialchars($classe->classe) ?>" <?= ($active_class_filter === $classe->classe) ? 'selected' : '' ?>>
                                <?= htmlspecialchars(cleanName($classe->classe)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-divider"></div>

                <!-- Groupe : Raccourci période -->
                <div class="filter-group">
                    <select id="shortcut_filter" class="filter-select" onchange="setDateRange(this.value); this.value='';">
                        <option value="">Sélectionner...</option>
                        <option value="today">Aujourd'hui</option>
                        <option value="week">Cette semaine</option>
                        <option value="month">Ce mois</option>
                    </select>
                    <div class="shortcuts-group">
                    <button type="button" class="shortcut-btn reset" onclick="resetFilters()"><i class="fa fa-refresh"></i></button>
                </div>
                </div>

               
        </div>

        <!-- Bandeau filtre actif -->
        <?php
        $has_annee_filter = isset($_POST['annee_scolaire']) && !empty($_POST['annee_scolaire']);
        $has_date_filter = isset($_POST['date1']) && isset($_POST['date2']) && !$has_annee_filter;
        ?>
        <?php if ($has_annee_filter || $has_date_filter): ?>
            <div class="active-filter-banner">
                <span>
                    <i class="fa fa-filter"></i>
                    <?php if ($has_annee_filter): ?>
                        Année scolaire <strong><?= htmlspecialchars($_POST['annee_scolaire']) ?></strong> &mdash;
                    <?php else: ?>
                        Du <strong><?= date('d/m/Y', strtotime($_POST['date1'])) ?></strong>
                        au <strong><?= date('d/m/Y', strtotime($_POST['date2'])) ?></strong> &mdash;
                    <?php endif; ?>
                    <?php
                    $total_collecte = 0;
                    if ($has_annee_filter) {
                        $payments_check = payer::paymentsByAnneeScolaire($super_user->id_ecole, $_POST['annee_scolaire']);
                    } else {
                        $payments_check = payer::paymentsFiltered($super_user->id_ecole, $_POST['date1'], $_POST['date2']);
                    }
                    foreach ($payments_check as $p) {
                        if ($p->statut == 1) {
                            $total_collecte += $p->montant_initial;
                        }
                    }
                    ?>
                    Total collecté : <strong><?= number_format($total_collecte, 0, ",", " ") ?> FCFA</strong>
                </span>
                <button type="button" class="btn-clear" onclick="resetFilters()"><i class="fa fa-times"></i> Effacer</button>
            </div>
        <?php endif; ?>

        <div class="br-pagebody mg-t-5 pd-x-20">
            <!-- Services Dashboard avec les 7 services standardisés -->
            <br>
            <?php
            // Récupérer les paiements selon le filtrage
            if ($has_annee_filter) {
                $payments = payer::paymentsByAnneeScolaire($super_user->id_ecole, $_POST['annee_scolaire']);
            } elseif (isset($_POST['date1']) && isset($_POST['date2'])) {
                $payments = payer::paymentsFiltered($super_user->id_ecole, $_POST['date1'], $_POST['date2']);
            } else {
                $payments = payer::payments($super_user->id_ecole);
            }

            // Calculer les totaux pour tous les services (avec l'ID de l'école)
            $service_totals = calculateServiceTotals($payments, $super_user->id_ecole);

            // Calculer le total général
            $total_general = array_sum($service_totals);

            // Filtres actifs (POST)
            $active_service_filter = isset($_POST['service_filter']) ? $_POST['service_filter'] : null;
            $active_class_filter = isset($_POST['class_filter']) ? $_POST['class_filter'] : null;

            // Appliquer les filtres sur les paiements
            $filtered_payments = $payments;

            // Filtre par service
            if ($active_service_filter) {
                $tmp = [];
                foreach ($filtered_payments as $payer) {
                    if (paymentHasService($payer, $active_service_filter, $super_user->id_ecole)) {
                        $tmp[] = $payer;
                    }
                }
                $filtered_payments = $tmp;
            }

            // Filtre par classe
            if ($active_class_filter) {
                $tmp = [];
                foreach ($filtered_payments as $payer) {
                    $students = decodeStudentsData($payer->all_students);
                    if (!empty($students)) {
                        foreach ($students as $student) {
                            if (isset($student['classe']) && strtolower(trim(cleanName($student['classe']))) === strtolower(trim($active_class_filter))) {
                                $tmp[] = $payer;
                                break;
                            }
                        }
                    }
                }
                $filtered_payments = $tmp;
            }
            ?>

            <?php if ($active_service_filter || $active_class_filter): ?>
                <?php
                $filter_labels = [
                    'inscriptions' => 'Inscriptions', 'scolarite' => 'Scolarité', 'cantine' => 'Cantine',
                    'transport' => 'Transport', 'internat' => 'Internat', 'kits_scolaires' => 'Kits Scolaires',
                    'uniformes' => 'Uniformes', 'autre_paiements' => 'Autres paiements',
                    'career_guidance' => 'Career Guidance', 'ibsa_online' => 'IBSA Online', 'icip' => 'ICIP'
                ];
                $parts = [];
                if ($active_service_filter) $parts[] = 'Service : <strong>' . ($filter_labels[$active_service_filter] ?? htmlspecialchars($active_service_filter)) . '</strong>';
                if ($active_class_filter) $parts[] = 'Classe : <strong>' . htmlspecialchars(cleanName($active_class_filter)) . '</strong>';
                ?>
                <div class="active-filter-banner mg-b-10">
                    <span>
                        <i class="fa fa-filter"></i>
                        <?= implode(' &mdash; ', $parts) ?>
                        &mdash; <?= count($filtered_payments) ?> paiement(s)
                    </span>
                    <button type="button" class="btn-clear" onclick="submitFilters({service_filter: '', class_filter: ''})"><i class="fa fa-times"></i> Retirer les filtres</button>
                </div>
            <?php endif; ?>

            <?php if ($role): ?>
            <div class="services-dashboard">
                <?php if ($super_user->id_ecole == 73): ?>
                    <!-- Services spécifiques pour l'école ID 73 -->
                    <div class="services-row-top">
                        <!-- CAREER GUIDANCE -->
                        <div class="bg-teal rounded overflow-hidden">
                            <div class="pd-25 d-flex align-items-center">
                                <i class="fa fa-briefcase tx-60 lh-0 tx-white op-7"></i>
                                <div class="mg-l-20">
                                    <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">CAREER
                                        GUIDANCE</p>
                                    <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                        <?= number_format($service_totals['career_guidance'], 0, ",", " ") ?>
                                        <sup><small>FCFA</small></sup>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- IBSA ONLINE -->
                        <div class="bg-primary rounded overflow-hidden">
                            <div class="pd-25 d-flex align-items-center">
                                <i class="fa fa-laptop tx-60 lh-0 tx-white op-7"></i>
                                <div class="mg-l-20">
                                    <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">IBSA ONLINE
                                    </p>
                                    <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                        <?= number_format($service_totals['ibsa_online'], 0, ",", " ") ?>
                                        <sup><small>FCFA</small></sup>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- ICIP -->
                        <div class="bg-danger rounded overflow-hidden">
                            <div class="pd-25 d-flex align-items-center">
                                <i class="fa fa-certificate tx-60 lh-0 tx-white op-7"></i>
                                <div class="mg-l-20">
                                    <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">ICIP</p>
                                    <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                        <?= number_format($service_totals['icip'], 0, ",", " ") ?>
                                        <sup><small>FCFA</small></sup>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Total Général -->
                        <div class="bg-secondary rounded overflow-hidden">
                            <div class="pd-25 d-flex align-items-center">
                                <i class="fa fa-calculator tx-60 lh-0 tx-white op-7"></i>
                                <div class="mg-l-20">
                                    <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL
                                        GÉNÉRAL</p>
                                    <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                        <?= number_format($total_general, 0, ",", " ") ?>
                                        <sup><small>FCFA</small></sup>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Services standards pour les autres écoles - Layout 3x3 -->

                    <?php
                    // Définir les services avec leurs propriétés
                    $services_config = [
                        ['key' => 'inscriptions',     'label' => 'INSCRIPTIONS',     'icon' => 'fa-pencil-square-o', 'bg' => 'bg-service-inscription'],
                        ['key' => 'scolarite',        'label' => 'SCOLARIT&Eacute;', 'icon' => 'fa-graduation-cap',  'bg' => 'bg-teal'],
                        ['key' => 'cantine',          'label' => 'CANTINE',          'icon' => 'fa-cutlery',         'bg' => 'bg-primary'],
                        ['key' => 'transport',        'label' => 'TRANSPORT',        'icon' => 'fa-bus',             'bg' => 'bg-danger'],
                        ['key' => 'internat',         'label' => 'INTERNAT',         'icon' => 'fa-bed',             'bg' => 'bg-warning'],
                        ['key' => 'kits_scolaires',   'label' => 'KITS SCOLAIRES',   'icon' => 'fa-book',            'bg' => 'bg-info'],
                        ['key' => 'uniformes',        'label' => 'UNIFORMES',        'icon' => 'fa-tshirt',          'bg' => 'bg-success'],
                        ['key' => 'autre_paiements',  'label' => 'AUTRES',           'icon' => 'fa-credit-card',     'bg' => 'bg-dark'],
                        ['key' => '_total',            'label' => 'TOTAL G&Eacute;N&Eacute;RAL', 'icon' => 'fa-calculator', 'bg' => 'bg-secondary'],
                    ];
                    $service_totals['_total'] = $total_general;

                    $chunks = array_chunk($services_config, 3);
                    foreach ($chunks as $row): ?>
                        <div class="services-row">
                            <?php foreach ($row as $svc):
                                $is_total = ($svc['key'] === '_total');
                                $is_active = $is_total ? !$active_service_filter : ($active_service_filter === $svc['key']);
                                $filter_value = $is_total ? '' : $svc['key'];
                            ?>
                                <div class="service-card <?= $svc['bg'] ?> <?= $is_active ? 'active-filter' : '' ?>" onclick="submitServiceFilter('<?= $filter_value ?>')">
                                    <div class="pd-25 d-flex align-items-center">
                                        <?php if ($is_active): ?>
                                            <span class="filter-indicator"><i class="fa fa-check"></i></span>
                                        <?php endif; ?>
                                        <i class="fa <?= $svc['icon'] ?> tx-60 lh-0 tx-white op-7"></i>
                                        <div class="mg-l-20">
                                            <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10"><?= $svc['label'] ?></p>
                                            <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                                <?= number_format($service_totals[$svc['key']], 0, ",", " ") ?>
                                                <sup><small>FCFA</small></sup>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Tableau des transactions détaillées -->
            <div class="row row-sm mg-t-20">
                <div class="col-12">
                    <div class="card pd-0 bd-0 shadow-base">
                        <div class="pd-x-20 pd-t-30 pd-b-15">
                            <div class="section-alert"></div>
                            <div class="table-wrapper">
                                <table id="datatable1" class="table display table-responsive nowrap">
                                    <thead>
                                        <tr>
                                            <th class="wd-15p">ÉLÈVE(S)</th>
                                            <th class="wd-5p">CLASSE</th>
                                            <th class="wd-25p">SERVICES</th>
                                            <th class="wd-10p">TOTAL</th>
                                            <th class="wd-10p">MODE</th>
                                            <th class="wd-15p">RÉFÉRENCE</th>
                                            <th class="wd-10p">STATUT</th>
                                            <th class="wd-15p">DATE</th>
                                            <th class="wd-15p">PAYEUR</th>
                                            <th class="wd-15p">TÉLÉPHONE</th>
                                            <th class="wd-15p">MATRICULE</th>
                                            <th class="wd-15p">SECOND NUMÉRO</th>
                                            <th class="wd-15p">CODE FAMILLE</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($filtered_payments as $payer): ?>
                                            <?php $students = decodeStudentsData($payer->all_students); ?>
                                            <tr>
                                                <td>
                                                    <?php
                                                    if (!empty($students)) {
                                                        foreach ($students as $student) {
                                                            $nom = cleanName($student['nom'] ?? '');
                                                            $prenom = cleanName($student['prenom'] ?? '');
                                                            echo "$nom $prenom<br>";
                                                        }
                                                    } else {
                                                        echo '<span class="text-muted">Données manquantes</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    if (!empty($students)) {
                                                        foreach ($students as $student) {
                                                            echo cleanName($student['classe']) . "<br>";
                                                        }
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    if (!empty($students)) {
                                                        foreach ($students as $student) {
                                                            if (isset($student['services']) && is_array($student['services'])) {
                                                                foreach ($student['services'] as $service) {
                                                                    if (isset($service['amount']) && $service['amount'] > 0) {
                                                                        // Si un filtre service est actif, n'afficher que ce service
                                                                        if ($active_service_filter && classifyService($service['name'], $super_user->id_ecole) !== $active_service_filter) {
                                                                            continue;
                                                                        }
                                                                        $service_name = cleanName($service['name'] ?? '');
                                                                        echo '&nbsp;&nbsp;<strong>' . htmlspecialchars($service_name) . ' :</strong> ' . number_format($service['amount'], 0, ',', ' ') . ' FCFA<br>';
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </td>
                                                <td><?= number_format($payer->montant_initial ?? 0, 0, ',', ' ') ?> FCFA</td>
                                                <td><?= htmlspecialchars($payer->mode_paiement ?? '') ?></td>
                                                <td><?= htmlspecialchars($payer->reference ?? '') ?></td>
                                                <td>
                                                    <?php if (($payer->statut ?? 0) == 1): ?>
                                                        <span class="badge badge-success">Payé</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-danger">En attente</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= date('d/m/Y H:i', strtotime($payer->date_transaction ?? 'now')) ?></td>
                                                <td>
                                                    <?php
                                                    try {
                                                        if (!empty($payer->id_user)) {
                                                            $user = users::get('id_user', $payer->id_user);
                                                            if ($user && isset($user[0])) {
                                                                echo htmlspecialchars($user[0]->nom . ' ' . $user[0]->prenom);
                                                            } else {
                                                                echo '<span class="text-muted">Non disponible</span>';
                                                            }
                                                        } else {
                                                            echo '<span class="text-muted">Non disponible</span>';
                                                        }
                                                    } catch (Exception $e) {
                                                        echo '<span class="text-muted">Non disponible</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    try {
                                                        if (!empty($payer->id_user)) {
                                                            $user = users::get('id_user', $payer->id_user);
                                                            if ($user && isset($user[0])) {
                                                                echo htmlspecialchars($user[0]->telephone ?? '');
                                                            } else {
                                                                echo '<span class="text-muted">Non disponible</span>';
                                                            }
                                                        } else {
                                                            echo '<span class="text-muted">Non disponible</span>';
                                                        }
                                                    } catch (Exception $e) {
                                                        echo '<span class="text-muted">Non disponible</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td><?= htmlspecialchars($payer->matricule_eleve ?? '') ?></td>
                                                <td><?= htmlspecialchars($payer->second_numero ?? '') ?></td>
                                                <td><?= htmlspecialchars($payer->code_famille ?? '') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div><!-- table-wrapper -->
                        </div>
                    </div><!-- card -->
                </div><!-- col-12 -->
            </div><!-- row -->
        </div><!-- br-pagebody -->
    </div><!-- br-mainpanel -->
    <!-- ########## END: MAIN PANEL ########## -->

<?php
} else {
?>
    <!-- Version simplifiée pour les utilisateurs non-admin -->
    <div class="br-mainpanel">
        <div class="row">
            <div class="pd-30">
                <h5 class="tx-gray-800 mg-b-5">Dashboard -
                    <?php
                    $ecoleName = ecoles::find($super_user->id_ecole);
                    echo $ecoleName->libelle;
                    ?>
                </h5>
                <p class="mg-b-0">Bienvenue sur votre espace <?= NOM_SITE ?></p>
            </div>

            <!-- Formulaire de filtrage par date -->
            <div class="pd-30">
                <form method="post" action="">
                    <input type="date" name="date1">
                    <input type="date" name="date2">
                    <input type="submit" value="Calculer">
                </form>
            </div>

            <!-- Affichage des totaux simplifiés -->
            <?php
            if (isset($_POST['date1']) && isset($_POST['date2'])) {
                $date1 = $_POST['date1'];
                $date2 = $_POST['date2'];
            ?>
                <div class="pd-30">
                    <?php foreach (payer::accueilScolariteInter($super_user->id_ecole, $date1, $date2) as $var): ?>
                        <h4 class="tx-gray-800 mg-b-5">Total de la période du
                            <?= dateFrNoTime($date1) . ' Au ' . dateFrNoTime($date2) ?>: </h4>
                    <?php endforeach ?>
                </div>

                <!-- Cards de totaux avec services standardisés -->
                <div class="br-pagebody mg-t-5 pd-x-20">
                    <div class="row row-sm">
                        <div class="col-sm-6 col-xl-3">
                            <div class="bg-service-scolarite rounded overflow-hidden">
                                <div class="pd-25 d-flex align-items-center">
                                    <i class="fa fa-graduation-cap tx-60 lh-0 tx-white op-7"></i>
                                    <div class="mg-l-20">
                                        <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">
                                            Scolarité</p>
                                        <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                            <?php foreach (payer::AccueilFraisEcolageInter($super_user->id_ecole, $date1, $date2) as $var): ?>
                                                <?= number_format(isset($var['sum']) && $var['sum'] !== null ? $var['sum'] : 0, 0, ",", " ") . ' ' ?>
                                            <?php endforeach ?>
                                            <sup><small>FCFA</small></sup>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-3">
                            <div class="bg-service-autre rounded overflow-hidden">
                                <div class="pd-25 d-flex align-items-center">
                                    <i class="fa fa-credit-card tx-60 lh-0 tx-white op-7"></i>
                                    <div class="mg-l-20">
                                        <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Extra
                                            Scolaire</p>
                                        <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                            <?php foreach (payer::AccueilFraisXtraInter($super_user->id_ecole, $date1, $date2) as $var): ?>
                                                <?= number_format(isset($var['sum']) && $var['sum'] !== null ? $var['sum'] : 0, 0, ",", " ") . ' ' ?>
                                            <?php endforeach ?>
                                            <sup><small>FCFA</small></sup>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-3">
                            <div class="bg-primary rounded overflow-hidden">
                                <div class="pd-25 d-flex align-items-center">
                                    <i class="fa fa-list tx-60 lh-0 tx-white op-7"></i>
                                    <div class="mg-l-20">
                                        <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL
                                        </p>
                                        <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                            <?php
                                            $ecole = ecoles::find($super_user->id_ecole);
                                            foreach (payer::TotalInter($ecole->id, $date1, $date2) as $var): ?>
                                                <?= number_format(isset($var['sum']) && $var['sum'] !== null ? $var['sum'] : 0, 0, ",", " ") . ' ' ?>
                                            <?php endforeach ?>
                                            <sup><small>FCFA</small></sup>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            } else {
                // Affichage par défaut sans filtrage
            ?>
                <div class="br-pagebody mg-t-5 pd-x-20">
                    <div class="row row-sm">
                        <div class="col-sm-6 col-xl-3">
                            <div class="bg-service-scolarite rounded overflow-hidden">
                                <div class="pd-25 d-flex align-items-center">
                                    <i class="fa fa-graduation-cap tx-60 lh-0 tx-white op-7"></i>
                                    <div class="mg-l-20">
                                        <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">
                                            Scolarité</p>
                                        <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                            <?php foreach (payer::AccueilFraisEcolage($super_user->id_ecole) as $var): ?>
                                                <?= number_format(isset($var['sum']) && $var['sum'] !== null ? $var['sum'] : 0, 0, ",", " ") . ' ' ?>
                                            <?php endforeach ?>
                                            <sup><small>FCFA</small></sup>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-3">
                            <div class="bg-service-autre rounded overflow-hidden">
                                <div class="pd-25 d-flex align-items-center">
                                    <i class="fa fa-credit-card tx-60 lh-0 tx-white op-7"></i>
                                    <div class="mg-l-20">
                                        <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Extra
                                            Scolaire</p>
                                        <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                            <?php foreach (payer::AccueilFraisXtra($super_user->id_ecole) as $var): ?>
                                                <?= number_format(isset($var['sum']) && $var['sum'] !== null ? $var['sum'] : 0, 0, ",", " ") . ' ' ?>
                                            <?php endforeach ?>
                                            <sup><small>FCFA</small></sup>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-3">
                            <div class="bg-primary rounded overflow-hidden">
                                <div class="pd-25 d-flex align-items-center">
                                    <i class="fa fa-list tx-60 lh-0 tx-white op-7"></i>
                                    <div class="mg-l-20">
                                        <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL
                                        </p>
                                        <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                            <?php
                                            $ecole = ecoles::find($super_user->id_ecole);
                                            foreach (payer::Total($ecole->id) as $var): ?>
                                                <?= number_format(isset($var['sum']) && $var['sum'] !== null ? $var['sum'] : 0, 0, ",", " ") . ' ' ?>
                                            <?php endforeach ?>
                                            <sup><small>FCFA</small></sup>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>

            <!-- Tableau des transactions simplifiées -->
            <div class="br-pagebody mg-t-5 pd-x-20">
                <div class="row row-sm mg-t-20">
                    <div class="col-12">
                        <div class="card pd-0 bd-0 shadow-base">
                            <div class="pd-x-20 pd-t-30 pd-b-15">
                                <div class="section-alert"></div>
                                <div class="table-wrapper">
                                    <table id="datatable1" class="table display table-responsive nowrap bg-secondary">
                                        <?php
                                        if (isset($_POST['date1']) && isset($_POST['date2'])) {
                                            $date1 = $_POST['date1'];
                                            $date2 = $_POST['date2'];
                                        ?>
                                            <thead>
                                                <tr>
                                                    <th class="wd-10p">Service</th>
                                                    <th class="wd-10p">Montant</th>
                                                    <th class="wd-10p">Moyen de paiement</th>
                                                    <th class="wd-10p">Nom de l'élève</th>
                                                    <th class="wd-10p">Classe</th>
                                                    <th class="wd-10p">Référence</th>
                                                    <th class="wd-10p">Profil parent d'élève</th>
                                                    <th class="wd-10p">Date de transaction</th>
                                                </tr>
                                            </thead>
                                            <tbody id="body-dashboard">
                                                <?php
                                                $ecole = ecoles::find($super_user->id_ecole);
                                                foreach (payer::accueilScolariteInter2($ecole->id, $date1, $date2) as $payer): ?>
                                                    <tr>
                                                        <th class="wd-10p"><?= htmlspecialchars(cleanName($payer->type ?? '')) ?>
                                                        </th>
                                                        <th class="wd-10p">
                                                            <?= number_format(isset($payer->montant_initial) && $payer->montant_initial !== null ? $payer->montant_initial : 0, 0, ",", " ") . ' CFA' ?>
                                                        </th>
                                                        <th class="wd-10p"><?= htmlspecialchars($payer->mode_paiement ?? '') ?></th>
                                                        <th class="wd-10p"><?= htmlspecialchars(cleanName($payer->eleve ?? '')) ?>
                                                        </th>
                                                        <th class="wd-10p"><?= htmlspecialchars(cleanName($payer->classe ?? '')) ?>
                                                        </th>
                                                        <th class="wd-10p"><?= htmlspecialchars($payer->reference ?? '') ?></th>
                                                        <th class="wd-10p">
                                                            <?= !empty($payer->nom_parent) ? htmlspecialchars(cleanName($payer->nom_parent)) : '<span class="text-muted">Non disponible</span>' ?>
                                                        </th>
                                                        <th class="wd-10p"><?= dateFr($payer->date_transaction ?? 'now') ?></th>
                                                    </tr>
                                                <?php endforeach ?>
                                            </tbody>
                                        <?php
                                        } else {
                                        ?>
                                            <thead>
                                                <tr>
                                                    <th class="wd-10p">Service</th>
                                                    <th class="wd-10p">Montant</th>
                                                    <th class="wd-10p">Moyen de paiement</th>
                                                    <th class="wd-10p">Nom de l'élève</th>
                                                    <th class="wd-10p">Prénom de l'élève</th>
                                                    <th class="wd-10p">Classe</th>
                                                    <th class="wd-10p">Référence</th>
                                                    <th class="wd-10p">Profil parent d'élève</th>
                                                    <th class="wd-10p">Date de transaction</th>
                                                </tr>
                                            </thead>
                                            <tbody id="body-dashboard">
                                                <?php
                                                $ecole = ecoles::find($super_user->id_ecole);
                                                foreach (payer::payments($ecole->id) as $payer): ?>
                                                    <tr>
                                                        <th class="wd-10p"><?= htmlspecialchars(cleanName($payer->type ?? '')) ?>
                                                        </th>
                                                        <th class="wd-10p">
                                                            <?= number_format(isset($payer->montant_initial) && $payer->montant_initial !== null ? $payer->montant_initial : 0, 0, ",", " ") . ' CFA' ?>
                                                        </th>
                                                        <th class="wd-10p"><?= htmlspecialchars($payer->mode_paiement ?? '') ?></th>
                                                        <th class="wd-10p">
                                                            <?= htmlspecialchars(cleanName($payer->nom_eleve ?? '')) ?></th>
                                                        <th class="wd-10p">
                                                            <?= htmlspecialchars(cleanName($payer->prenom_eleve ?? '')) ?></th>
                                                        <th class="wd-10p"><?= htmlspecialchars(cleanName($payer->classe ?? '')) ?>
                                                        </th>
                                                        <th class="wd-10p"><?= htmlspecialchars($payer->reference ?? '') ?></th>
                                                        <th class="wd-10p">
                                                            <?= !empty($payer->nom_parent) ? htmlspecialchars(cleanName($payer->nom_parent)) : '<span class="text-muted">Non disponible</span>' ?>
                                                        </th>
                                                        <th class="wd-10p"><?= dateFr($payer->date_transaction ?? 'now') ?></th>
                                                    </tr>
                                                <?php endforeach ?>
                                            </tbody>
                                        <?php
                                        }
                                        ?>
                                    </table>
                                </div><!-- table-wrapper -->
                            </div>
                        </div><!-- card -->
                    </div><!-- col-12 -->
                </div><!-- row -->
            </div><!-- br-pagebody -->
        </div><!-- br-mainpanel -->
    <?php
}
    ?>

    <script>
        function setDateRange(period) {
            if (!period) return;

            const today = new Date();
            const dateDebut = document.getElementById('date_debut');
            const dateFin = document.getElementById('date_fin');

            switch (period) {
                case 'today':
                    dateDebut.value = today.toISOString().split('T')[0];
                    dateFin.value = today.toISOString().split('T')[0];
                    break;
                case 'week':
                    const firstDay = new Date(today.setDate(today.getDate() - today.getDay()));
                    dateDebut.value = firstDay.toISOString().split('T')[0];
                    dateFin.value = new Date().toISOString().split('T')[0];
                    break;
                case 'month':
                    const firstDayMonth = new Date(today.getFullYear(), today.getMonth(), 1);
                    dateDebut.value = firstDayMonth.toISOString().split('T')[0];
                    dateFin.value = new Date().toISOString().split('T')[0];
                    break;
            }

            submitFilterForm();
        }

        function resetFilters() {
            window.location.href = window.location.pathname;
        }

        function submitFilterForm() {
            var dateDebut = document.getElementById('date_debut').value;
            var dateFin = document.getElementById('date_fin').value;

            if (!dateDebut || !dateFin) {
                alert('Veuillez sélectionner une date de début et une date de fin');
                return;
            }

            submitFilters({date1: dateDebut, date2: dateFin});
        }

        /**
         * Crée et soumet un formulaire POST avec tous les filtres actifs.
         * On passe un objet overrides pour modifier/ajouter/supprimer des filtres.
         * Ex: submitFilters({service_filter: 'cantine'}) conserve les autres filtres et change le service.
         * Ex: submitFilters({service_filter: ''}) retire le filtre service.
         */
        function submitFilters(overrides) {
            // État actuel des filtres
            var filters = {
                annee_scolaire: '<?= htmlspecialchars($_POST['annee_scolaire'] ?? '') ?>',
                date1: '<?= htmlspecialchars($_POST['date1'] ?? '') ?>',
                date2: '<?= htmlspecialchars($_POST['date2'] ?? '') ?>',
                service_filter: '<?= htmlspecialchars($active_service_filter ?? '') ?>',
                class_filter: '<?= htmlspecialchars($active_class_filter ?? '') ?>'
            };

            // Appliquer les overrides
            for (var key in overrides) {
                filters[key] = overrides[key];
            }

            // Si aucun filtre, simple GET
            if (!filters.annee_scolaire && !filters.date1 && !filters.service_filter && !filters.class_filter) {
                window.location.href = window.location.pathname;
                return;
            }

            var form = document.createElement('form');
            form.method = 'POST';
            form.style.display = 'none';

            for (var key in filters) {
                if (filters[key]) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = filters[key];
                    form.appendChild(input);
                }
            }

            document.body.appendChild(form);
            form.submit();
        }

        function submitAnneeFilter(annee) {
            submitFilters({annee_scolaire: annee});
        }

        function submitServiceFilter(serviceKey) {
            var currentFilter = '<?= htmlspecialchars($active_service_filter ?? '') ?>';
            // Toggle : re-clic = reset
            if (serviceKey === currentFilter || serviceKey === '') {
                submitFilters({service_filter: ''});
            } else {
                submitFilters({service_filter: serviceKey});
            }
        }

        function submitClassFilter(classValue) {
            submitFilters({class_filter: classValue});
        }

        document.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($_POST['date1']) && isset($_POST['date2'])): ?>
                document.getElementById('date_debut').value = '<?= htmlspecialchars($_POST['date1']) ?>';
                document.getElementById('date_fin').value = '<?= htmlspecialchars($_POST['date2']) ?>';
            <?php endif; ?>
        });
    </script>
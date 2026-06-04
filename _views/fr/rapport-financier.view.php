<?php
global $super_user, $db;
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');

if (!function_exists('decodeStudentsData')) {
    function decodeStudentsData($all_students) {
        $clean = trim($all_students, '"');
        $clean = stripslashes($clean);
        $students = json_decode($clean, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($students)) return [];
        return $students;
    }
}

if (!function_exists('cleanName')) {
    function cleanName($name) {
        if (empty($name)) return '';
        $r = ['u00e9'=>'é','u00e8'=>'è','u00ea'=>'ê','u00e0'=>'à','u00e2'=>'â','u00e7'=>'ç','u00ee'=>'î','u00f4'=>'ô','u00f9'=>'ù','u00fb'=>'û','u00c9'=>'É','u00c8'=>'È','u00c0'=>'À','u00c7'=>'Ç'];
        $name = str_replace(array_keys($r), array_values($r), $name);
        return trim($name);
    }
}

if (!function_exists('classifyService')) {
    function classifyService($name_raw) {
        $name = strtolower(trim($name_raw));
        if (strpos($name, 'inscription') !== false) return 'inscriptions';
        if (strpos($name, 'scolarit') !== false)    return 'scolarite';
        if (strpos($name, 'cantine') !== false)      return 'cantine';
        if (strpos($name, 'transport') !== false)    return 'transport';
        if (strpos($name, 'internat') !== false)     return 'internat';
        if (strpos($name, 'kit') !== false || strpos($name, 'fourniture') !== false) return 'kits_scolaires';
        if (strpos($name, 'uniforme') !== false)     return 'uniformes';
        return 'autre_paiements';
    }
}

// Année scolaire courante : commence le 1er mai
if (!function_exists('getCurrentAnneeScolaire')) {
    function getCurrentAnneeScolaire($date = null) {
        $ts    = $date ? strtotime($date) : time();
        $month = (int) date('m', $ts);
        $year  = (int) date('Y', $ts);
        return $month >= 5 ? "$year-" . ($year + 1) : ($year - 1) . "-$year";
    }
}

if (!function_exists('fmtMontant')) {
    function fmtMontant($v) { return number_format((int)$v, 0, ',', ' '); }
}

// ---- Filtres ----
$annee_filter = $_POST['annee_scolaire'] ?? '';
$date1        = $_POST['date1'] ?? '';
$date2        = $_POST['date2'] ?? '';
$search_eleve = trim($_POST['search_eleve'] ?? '');

if (empty($annee_filter) && empty($date1) && empty($date2)) {
    $annee_filter = getCurrentAnneeScolaire();
}

// ---- Catégories ----
$categories = [
    'inscriptions'    => ['label' => 'Inscriptions',   'color' => '#845EC2', 'icon' => 'fa-pencil-square-o'],
    'scolarite'       => ['label' => 'Scolarité',       'color' => '#009B77', 'icon' => 'fa-graduation-cap'],
    'cantine'         => ['label' => 'Cantine',         'color' => '#fd7e14', 'icon' => 'fa-cutlery'],
    'transport'       => ['label' => 'Transport',       'color' => '#28a745', 'icon' => 'fa-bus'],
    'internat'        => ['label' => 'Internat',        'color' => '#6610f2', 'icon' => 'fa-bed'],
    'kits_scolaires'  => ['label' => 'Kits scolaires', 'color' => '#20c997', 'icon' => 'fa-book'],
    'uniformes'       => ['label' => 'Uniformes',       'color' => '#e83e8c', 'icon' => 'fa-tshirt'],
    'autre_paiements' => ['label' => 'Autres',          'color' => '#6c757d', 'icon' => 'fa-credit-card'],
];

$cat_keys = array_keys($categories);
$empty_cat = array_fill_keys($cat_keys, 0);

// ---- Pré-charger affectation de chaque élève ----
$q_aff = $db->prepare("SELECT id, affectation FROM tb_lkmdigital WHERE id_ecole = :id_ecole");
$q_aff->execute(['id_ecole' => $super_user->id_ecole]);
$student_aff = []; // id_eleve => 'affecte' | 'non_affecte'
foreach ($q_aff->fetchAll(PDO::FETCH_OBJ) as $s) {
    $student_aff[(int)$s->id] = ($s->affectation === 'non_affecte') ? 'non_affecte' : 'affecte';
}

// ---- Récupérer les paiements ----
if (!empty($annee_filter)) {
    $payments = payer::paymentsByAnneeScolaire($super_user->id_ecole, $annee_filter);
} elseif (!empty($date1) && !empty($date2)) {
    $payments = payer::paymentsFiltered($super_user->id_ecole, $date1, $date2);
} else {
    $payments = payer::payments($super_user->id_ecole);
}

// ---- Traitement des paiements ----
$totaux_cat = $empty_cat; // global
$totaux_cat_grp = [
    'affecte'     => $empty_cat,
    'non_affecte' => $empty_cat,
];
$totaux_mensuel = [];
$recap_eleves   = [];
$processed      = [];

foreach ($payments as $p) {
    if ($p->statut != 1) continue;
    if (in_array($p->id, $processed)) continue;
    $processed[] = $p->id;

    $mois = substr($p->date_transaction, 0, 7);
    $totaux_mensuel[$mois] = ($totaux_mensuel[$mois] ?? 0) + (int)$p->montant_initial;

    $students = decodeStudentsData($p->all_students);
    if (!empty($students)) {
        foreach ($students as $st) {
            $id_e    = (int)($st['id_eleve'] ?? 0);
            $nom     = cleanName($st['nom']    ?? '');
            $prenom  = cleanName($st['prenom'] ?? '');
            $classe  = cleanName($st['classe'] ?? '');
            $aff_key = $student_aff[$id_e] ?? 'affecte';

            if (!isset($recap_eleves[$id_e])) {
                $recap_eleves[$id_e] = [
                    'nom'        => $nom,
                    'prenom'     => $prenom,
                    'classe'     => $classe,
                    'affectation'=> $aff_key,
                    'total'      => 0,
                    'services'   => $empty_cat,
                ];
            }

            if (isset($st['services']) && is_array($st['services'])) {
                foreach ($st['services'] as $svc) {
                    $cat     = classifyService($svc['name'] ?? '');
                    $montant = (int)($svc['amount'] ?? 0);
                    $totaux_cat[$cat]                    += $montant;
                    $totaux_cat_grp[$aff_key][$cat]      += $montant;
                    $recap_eleves[$id_e]['total']         += $montant;
                    $recap_eleves[$id_e]['services'][$cat]+= $montant;
                }
            }
        }
    }
}

ksort($totaux_mensuel);

$recap_filtered = $recap_eleves;
if (!empty($search_eleve)) {
    $s = strtolower($search_eleve);
    $recap_filtered = array_filter($recap_eleves, function($e) use ($s) {
        return strpos(strtolower($e['nom'] . ' ' . $e['prenom'] . ' ' . $e['classe']), $s) !== false;
    });
}
usort($recap_filtered, fn($a, $b) => $b['total'] - $a['total']);

$total_general = array_sum($totaux_cat);

// ---- Montants prévus par catégorie et par affectation ----
// Règle : montant prévu = somme des tranches de l'échéancier (tb_tarifs_tranches) × nombre d'élèves
// Pour chaque classe + type de service + affectation : total des tranches × nb élèves
$annee_tarifs = !empty($annee_filter) ? $annee_filter : getCurrentAnneeScolaire();

$tarif_type_to_cat = [
    'Scolarite'        => 'scolarite',
    'Inscription'      => 'inscriptions',
    'Cantine'          => 'cantine',
    'Transport'        => 'transport',
    'Internat'         => 'internat',
    'Kits Scolaires'   => 'kits_scolaires',
    'Uniformes'        => 'uniformes',
    'Autres paiements' => 'autre_paiements',
];

$prevus_grp = [
    'affecte'     => $empty_cat,
    'non_affecte' => $empty_cat,
];

try {
    // Étape 1 : Récupérer les tarifs depuis tb_tarifs (gestion des tarifs)
    // Note : tb_tarifs stocke les montants par classe/type/affectation, pas par tranche
    $q_tarifs = $db->prepare(
        "SELECT classe, type, affectation, montant
         FROM tb_tarifs
         WHERE id_ecole = :id_ecole"
    );
    $q_tarifs->execute(['id_ecole' => $super_user->id_ecole]);
    $tarifs_par_classe = [];
    foreach ($q_tarifs->fetchAll(PDO::FETCH_OBJ) as $row) {
        // Clé : classe|type|affectation (affecte ou non_affecte)
        $aff_key = ($row->affectation === 'non_affecte') ? 'non_affecte' : 'affecte';
        $key = $row->classe . '|' . $row->type . '|' . $aff_key;
        $tarifs_par_classe[$key] = (int)$row->montant;
    }

    // Étape 2 : Compter les élèves par (classe, affectation)
    $q_eleves = $db->prepare(
        "SELECT classe,
            CASE WHEN affectation = 'non_affecte' THEN 'non_affecte' ELSE 'affecte' END as aff,
            COUNT(*) as nb_eleves
         FROM tb_lkmdigital
         WHERE id_ecole = :id_ecole
         GROUP BY classe,
            CASE WHEN affectation = 'non_affecte' THEN 'non_affecte' ELSE 'affecte' END"
    );
    $q_eleves->execute(['id_ecole' => $super_user->id_ecole]);
    $eleves_par_classe_aff = [];
    foreach ($q_eleves->fetchAll(PDO::FETCH_OBJ) as $row) {
        $key = $row->classe . '|' . $row->aff;
        $eleves_par_classe_aff[$key] = (int)$row->nb_eleves;
    }

    // Mapping flexible : type dans la base → catégorie rapport
    $type_mapping = [
        // Scolarité
        'Scolarite'        => 'scolarite',
        'Scolarité'        => 'scolarite',
        'Frais scolaires'  => 'scolarite',
        'Frais Scolaires'  => 'scolarite',
        // Inscription
        'Inscription'      => 'inscriptions',
        'Inscriptions'     => 'inscriptions',
        // Cantine
        'Cantine'          => 'cantine',
        // Transport
        'Transport'        => 'transport',
        // Internat
        'Internat'         => 'internat',
        // Kits
        'Kits Scolaires'   => 'kits_scolaires',
        'Kit Scolaire'     => 'kits_scolaires',
        'Kits'             => 'kits_scolaires',
        // Uniformes
        'Uniformes'        => 'uniformes',
        'Uniforme'         => 'uniformes',
        // Autres
        'Autres paiements' => 'autre_paiements',
        'Autres Paiements' => 'autre_paiements',
        'Extra Scolaire'   => 'autre_paiements',
    ];

    // Étape 3 : Calculer le total prévu pour chaque catégorie
    foreach ($tarifs_par_classe as $key => $montant_tarif) {
        list($classe, $type, $aff) = explode('|', $key);

        // Trouver la catégorie correspondante
        $cat_key = $type_mapping[$type] ?? null;
        if (!$cat_key) continue; // Type non reconnu

        // Nombre d'élèves pour cette classe et cette affectation
        $eleve_key = $classe . '|' . $aff;
        $nb_eleves = $eleves_par_classe_aff[$eleve_key] ?? 0;

        if ($nb_eleves > 0) {
            $prevus_grp[$aff][$cat_key] += $montant_tarif * $nb_eleves;
        }
    }

} catch (Exception $e) {
    error_log('Erreur calcul montants prévus: ' . $e->getMessage());
}

// Total prévu (somme des deux groupes)
$montants_prevus = $empty_cat;
foreach ($cat_keys as $k) {
    $montants_prevus[$k] = $prevus_grp['affecte'][$k] + $prevus_grp['non_affecte'][$k];
}

// ---- Construire les données JSON pour les 3 groupes de donuts ----
if (!function_exists('buildDonutsDataset')) {
    function buildDonutsDataset($categories, $prevus, $payes) {
        $out = [];
        foreach ($categories as $key => $cat) {
            $prevu = (int)($prevus[$key] ?? 0);
            $paye  = (int)($payes[$key]  ?? 0);
            $reste = max(0, $prevu - $paye);
            $out[$key] = [
                'color' => $cat['color'],
                'prevu' => $prevu,
                'paye'  => $paye,
                'reste' => $reste,
            ];
        }
        return $out;
    }
}

$chart_donuts_json = json_encode([
    'total'       => buildDonutsDataset($categories, $montants_prevus,          $totaux_cat),
    'affecte'     => buildDonutsDataset($categories, $prevus_grp['affecte'],     $totaux_cat_grp['affecte']),
    'non_affecte' => buildDonutsDataset($categories, $prevus_grp['non_affecte'], $totaux_cat_grp['non_affecte']),
]);

// Données graphiques globaux
$chart_cat_labels     = json_encode(array_values(array_map(fn($c) => $c['label'], $categories)));
$chart_cat_data       = json_encode(array_values($totaux_cat));
$chart_cat_colors     = json_encode(array_values(array_map(fn($c) => $c['color'], $categories)));
$chart_mensuel_labels = json_encode(array_keys($totaux_mensuel));
$chart_mensuel_data   = json_encode(array_values($totaux_mensuel));

// Totaux par groupe pour le tableau
$total_prevu_grp = [
    'affecte'     => array_sum($prevus_grp['affecte']),
    'non_affecte' => array_sum($prevus_grp['non_affecte']),
];
$total_paye_grp = [
    'affecte'     => array_sum($totaux_cat_grp['affecte']),
    'non_affecte' => array_sum($totaux_cat_grp['non_affecte']),
];
?>

<style>
.rf-header { background:#fff; border-bottom:1px solid #e9ecef; padding:20px 30px 16px; }
.rf-title { font-size:22px; font-weight:700; color:#1b2e4b; margin:0; }
.rf-filters { display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-top:14px; }
.rf-select, .rf-input {
    border:1px solid #d0d7de; border-radius:6px; padding:6px 12px;
    font-size:13px; color:#495057; background:#f8f9fa;
}
.rf-select:focus, .rf-input:focus { border-color:#0866C6; outline:none; background:#fff; }
.btn-rf { padding:6px 16px; border-radius:6px; border:none; background:#0866C6; color:#fff; font-size:13px; font-weight:600; cursor:pointer; }
.btn-rf:hover { background:#0554a3; }
.btn-rf-reset { background:#f8f9fa; color:#6c757d; border:1px solid #d0d7de; }
.btn-rf-reset:hover { background:#e2e6ea; color:#495057; }

/* KPI */
.kpi-grid { display:grid; grid-template-columns:repeat(4, 1fr); gap:16px; margin-bottom:24px; }
.kpi-card { background:#fff; border-radius:12px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.07); display:flex; align-items:center; gap:14px; }
.kpi-icon { width:48px; height:48px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; color:#fff; flex-shrink:0; }
.kpi-label { font-size:11px; font-weight:600; text-transform:uppercase; color:#8392a5; letter-spacing:.4px; }
.kpi-value { font-size:18px; font-weight:700; color:#1b2e4b; white-space:nowrap; }

/* Section head */
.section-head { font-size:14px; font-weight:700; color:#1b2e4b; margin-bottom:14px; display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
.section-badge-year { font-size:11px; font-weight:500; color:#fff; background:#0866C6; border-radius:20px; padding:2px 10px; }

/* Tabs affectation */
.aff-tabs { display:inline-flex; background:#f0f2f5; border-radius:8px; padding:3px; gap:2px; margin-bottom:0; margin-left:auto; }
.aff-tab {
    padding:6px 18px; border-radius:6px; border:none; background:transparent;
    font-size:13px; font-weight:500; color:#6c757d; cursor:pointer; transition:all .2s;
}
.aff-tab:hover { background:#e2e6ea; color:#495057; }
.aff-tab.active { background:#fff; color:#0866C6; font-weight:700; box-shadow:0 1px 4px rgba(0,0,0,0.12); }
.aff-tab.active.affecte  { color:#0866C6; }
.aff-tab.active.non_affecte { color:#fd7e14; }

/* Donuts grid */
.donuts-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:28px; }
.donut-card { background:#fff; border-radius:12px; padding:16px 14px 14px; box-shadow:0 2px 8px rgba(0,0,0,0.07); display:flex; flex-direction:column; align-items:center; transition:box-shadow .2s; }
.donut-card:hover { box-shadow:0 4px 16px rgba(0,0,0,0.12); }
.donut-card-hdr { display:flex; align-items:center; gap:8px; margin-bottom:12px; align-self:flex-start; width:100%; }
.donut-cat-icon { width:26px; height:26px; border-radius:7px; display:inline-flex; align-items:center; justify-content:center; font-size:12px; color:#fff; flex-shrink:0; }
.donut-cat-lbl { font-size:13px; font-weight:600; color:#1b2e4b; }
.donut-wrap { position:relative; width:130px; height:130px; flex-shrink:0; margin-bottom:12px; }
.donut-wrap canvas { width:130px !important; height:130px !important; }
.donut-center { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); text-align:center; pointer-events:none; line-height:1.3; }
.donut-center-val { font-size:13px; font-weight:700; color:#1b2e4b; white-space:nowrap; }
.donut-center-lbl { font-size:10px; color:#8392a5; }
.donut-stats { width:100%; }
.dsr { display:flex; align-items:center; padding:4px 0; border-bottom:1px solid #f5f5f5; font-size:12px; }
.dsr:last-child { border-bottom:none; }
.dsr-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; margin-right:6px; }
.dsr-name { color:#6c757d; flex:1; }
.dsr-val { font-weight:600; color:#1b2e4b; }
.dsr-val.red { color:#dc3545; }
.dsr-val.green { color:#28a745; }

/* Charts */
.charts-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px; }
.chart-card { background:#fff; border-radius:12px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.07); }
.chart-card h6 { font-size:14px; font-weight:700; color:#1b2e4b; margin-bottom:16px; }

/* Tables */
.table-card { background:#fff; border-radius:12px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.07); margin-bottom:24px; }
.table-card h6 { font-size:14px; font-weight:700; color:#1b2e4b; margin-bottom:14px; display:flex; align-items:center; justify-content:space-between; }
.search-eleve { border:1px solid #d0d7de; border-radius:6px; padding:6px 12px; font-size:13px; width:260px; }
.badge-cat { display:inline-block; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:600; color:#fff; }
.progress-bar-custom { height:6px; border-radius:3px; background:#e9ecef; }
.progress-fill { height:6px; border-radius:3px; }

/* Ligne affectation dans le tableau catégorie */
.tr-aff-head td { background:#f0f4ff; font-weight:700; font-size:12px; color:#0866C6; padding:6px 10px; border-bottom:none; }
.tr-aff-head.non td { background:#fff7f0; color:#fd7e14; }
.tr-aff-data td { padding:5px 10px; font-size:12px; border-bottom:1px solid #f5f5f5; }
.tr-total-grp td { background:#fafafa; font-weight:700; font-size:12px; border-top:2px solid #e9ecef; }

@media(max-width:1200px){ .donuts-grid { grid-template-columns:repeat(3,1fr); } }
@media(max-width:992px) {
    .kpi-grid    { grid-template-columns:repeat(2,1fr); }
    .charts-grid { grid-template-columns:1fr; }
    .donuts-grid { grid-template-columns:repeat(2,1fr); }
}
@media(max-width:576px) {
    .kpi-grid    { grid-template-columns:1fr; }
    .donuts-grid { grid-template-columns:1fr; }
}
</style>

<div class="br-mainpanel">

    <div class="rf-header">
        <div style="display:flex; align-items:center; justify-content:space-between;">
            <h4 class="rf-title"><i class="fa fa-bar-chart" style="color:#0866C6; margin-right:8px;"></i> Rapport financier</h4>
            <span style="font-size:13px; color:#8392a5;"><i class="fa fa-building-o"></i>
                <?php $ecole = tb_ecole::find($super_user->id_ecole); echo htmlspecialchars($ecole->nom ?? ''); ?>
            </span>
        </div>

        <form method="post" action="rapport-financier" class="rf-filters" id="rf-form">
            <select name="annee_scolaire" class="rf-select" onchange="document.getElementById('rf-form').submit()">
                <option value="">Toutes les années</option>
                <option value="2024-2025" <?= $annee_filter === '2024-2025' ? 'selected' : '' ?>>2024 - 2025</option>
                <option value="2025-2026" <?= $annee_filter === '2025-2026' ? 'selected' : '' ?>>2025 - 2026</option>
                <option value="2026-2027" <?= $annee_filter === '2026-2027' ? 'selected' : '' ?>>2026 - 2027</option>
            </select>
            <span style="color:#8392a5; font-size:12px;">ou période</span>
            <input type="date" name="date1" class="rf-input" value="<?= htmlspecialchars($date1) ?>">
            <span style="color:#8392a5;">au</span>
            <input type="date" name="date2" class="rf-input" value="<?= htmlspecialchars($date2) ?>">
            <button type="submit" class="btn-rf">Filtrer</button>
            <button type="button" class="btn-rf btn-rf-reset" onclick="window.location='rapport-financier'"><i class="fa fa-refresh"></i></button>
            <div class="aff-tabs" id="aff-tabs">
                <button type="button" class="aff-tab affecte active" data-group="affecte">
                    <i class="fa fa-check-circle" style="margin-right:5px;"></i> Affectés
                </button>
                <button type="button" class="aff-tab non_affecte" data-group="non_affecte">
                    <i class="fa fa-minus-circle" style="margin-right:5px;"></i> Non affectés
                </button>
            </div>
        </form>
    </div>

    <div class="br-pagebody pd-x-20 mg-t-20">

        <!-- KPI Cards -->
        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-icon" style="background:linear-gradient(135deg,#0866C6,#0554a3)"><i class="fa fa-money"></i></div>
                <div>
                    <div class="kpi-label">Total collecté</div>
                    <div class="kpi-value"><?= fmtMontant($total_general) ?> FCFA</div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon" style="background:linear-gradient(135deg,#28a745,#1e7e34)"><i class="fa fa-users"></i></div>
                <div>
                    <div class="kpi-label">Élèves ayant payé</div>
                    <div class="kpi-value"><?= count($recap_eleves) ?></div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon" style="background:linear-gradient(135deg,#fd7e14,#e55a00)"><i class="fa fa-list-alt"></i></div>
                <div>
                    <div class="kpi-label">Nb paiements</div>
                    <div class="kpi-value"><?= count($processed) ?></div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon" style="background:linear-gradient(135deg,#845EC2,#6B3FA0)"><i class="fa fa-calendar"></i></div>
                <div>
                    <div class="kpi-label">Mois actifs</div>
                    <div class="kpi-value"><?= count($totaux_mensuel) ?></div>
                </div>
            </div>
        </div>

        <!-- ===== Synthèse par catégorie - Donuts avec tabs ===== -->
        <div class="section-head">
            <i class="fa fa-pie-chart" style="color:#0866C6;"></i>
            Synthèse par catégorie
            <span class="section-badge-year"><?= htmlspecialchars($annee_tarifs) ?></span>
        </div>

        <div class="donuts-grid">
        <?php foreach ($categories as $key => $cat): ?>
        <div class="donut-card">
            <div class="donut-card-hdr">
                <span class="donut-cat-icon" style="background:<?= $cat['color'] ?>">
                    <i class="fa <?= $cat['icon'] ?>"></i>
                </span>
                <span class="donut-cat-lbl"><?= $cat['label'] ?></span>
            </div>
            <div class="donut-wrap">
                <canvas id="donut_<?= $key ?>"></canvas>
                <div class="donut-center">
                    <div class="donut-center-val" id="dcval_<?= $key ?>">—</div>
                    <div class="donut-center-lbl" id="dclbl_<?= $key ?>">Montant escompté</div>
                </div>
            </div>
            <div class="donut-stats" id="dstats_<?= $key ?>">
                <!-- mis à jour par JS -->
            </div>
        </div>
        <?php endforeach; ?>
        </div>

        <!-- ===== Tableau récap par catégorie — Affectés / Non affectés ===== -->
        <div class="table-card">
            <h6><i class="fa fa-table" style="color:#0866C6; margin-right:6px;"></i> Détail par catégorie</h6>
            <div style="overflow-x:auto;">
            <table class="table" style="font-size:12.5px; min-width:680px;">
                <thead style="background:#f8f9fa;">
                    <tr>
                        <th style="min-width:130px;">Catégorie</th>
                        <th>Montant escompté</th>
                        <th>Montant encaissé</th>
                        <th>Reste à encaisser</th>
                        <th style="width:140px;">Avancement</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($categories as $key => $cat):
                    foreach (['affecte', 'non_affecte'] as $grp):
                        $prevu   = $prevus_grp[$grp][$key] ?? 0;
                        $paye    = $totaux_cat_grp[$grp][$key] ?? 0;
                        $reste   = max(0, $prevu - $paye);
                        $pct     = $prevu > 0 ? min(100, round($paye / $prevu * 100, 1)) : ($paye > 0 ? 100 : 0);
                        $is_first = ($grp === 'affecte');
                        $grp_label = $grp === 'affecte' ? 'Affectés' : 'Non affectés';
                        $grp_color = $grp === 'affecte' ? '#0866C6' : '#fd7e14';
                        $grp_bg    = $grp === 'affecte' ? '#f0f4ff' : '#fff7f0';
                ?>
                <?php if ($is_first): // Ligne titre de catégorie ?>
                <tr>
                    <td colspan="6" style="padding:10px 8px 4px; background:#fff;">
                        <span class="badge-cat" style="background:<?= $cat['color'] ?>"><i class="fa <?= $cat['icon'] ?>"></i></span>
                        <strong style="margin-left:8px; color:#1b2e4b; font-size:13px;"><?= $cat['label'] ?></strong>
                    </td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td style="padding:5px 8px 5px 24px; background:<?= $grp_bg ?>;">
                        <span style="font-size:11px; font-weight:600; color:<?= $grp_color ?>;">
                            <i class="fa <?= $grp === 'affecte' ? 'fa-check-circle' : 'fa-minus-circle' ?>" style="margin-right:4px;"></i>
                            <?= $grp_label ?>
                        </span>
                    </td>
                    <td style="background:<?= $grp_bg ?>; color:#6c757d;"><?= fmtMontant($prevu) ?> F</td>
                    <td style="background:<?= $grp_bg ?>; font-weight:600; color:<?= $cat['color'] ?>;"><?= fmtMontant($paye) ?> F</td>
                    <td style="background:<?= $grp_bg ?>; font-weight:600; color:<?= $reste > 0 ? '#dc3545' : '#28a745' ?>;"><?= fmtMontant($reste) ?> F</td>
                    <td style="background:<?= $grp_bg ?>;">
                        <div class="progress-bar-custom">
                            <div class="progress-fill" style="width:<?= $pct ?>%; background:<?= $cat['color'] ?>;"></div>
                        </div>
                    </td>
                    <td style="background:<?= $grp_bg ?>; color:#8392a5;"><?= $pct ?>%</td>
                </tr>
                <?php endforeach; // groupe ?>
                <?php endforeach; // catégorie ?>
                </tbody>
                <tfoot>
                    <?php foreach (['affecte', 'non_affecte'] as $grp):
                        $tp = $total_prevu_grp[$grp];
                        $tpay = $total_paye_grp[$grp];
                        $tr = max(0, $tp - $tpay);
                        $tpct = $tp > 0 ? round($tpay/$tp*100,1) : ($tpay > 0 ? 100 : 0);
                        $grp_label = $grp === 'affecte' ? 'Affectés' : 'Non affectés';
                        $grp_color = $grp === 'affecte' ? '#0866C6' : '#fd7e14';
                    ?>
                    <tr style="font-weight:700; font-size:12px; background:#f0f2f5;">
                        <td style="color:<?= $grp_color ?>;">TOTAL <?= strtoupper($grp_label) ?></td>
                        <td style="color:#6c757d;"><?= fmtMontant($tp) ?> FCFA</td>
                        <td><?= fmtMontant($tpay) ?> FCFA</td>
                        <td style="color:<?= $tr > 0 ? '#dc3545' : '#28a745' ?>;"><?= fmtMontant($tr) ?> FCFA</td>
                        <td></td>
                        <td><?= $tpct ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                    <tr style="font-weight:700; font-size:13px; background:#1b2e4b; color:#fff;">
                        <td>TOTAL GÉNÉRAL</td>
                        <td><?= fmtMontant(array_sum($montants_prevus)) ?> FCFA</td>
                        <td><?= fmtMontant($total_general) ?> FCFA</td>
                        <td><?= fmtMontant(max(0, array_sum($montants_prevus) - $total_general)) ?> FCFA</td>
                        <td></td>
                        <td><?= array_sum($montants_prevus) > 0 ? round($total_general / array_sum($montants_prevus) * 100, 1) : ($total_general > 0 ? 100 : 0) ?>%</td>
                    </tr>
                </tfoot>
            </table>
            </div>
        </div>

        <!-- Graphiques globaux -->
        <div class="charts-grid">
            <div class="chart-card">
                <h6><i class="fa fa-pie-chart" style="color:#0866C6; margin-right:6px;"></i> Répartition par catégorie</h6>
                <div style="position:relative; height:200px;">
                    <canvas id="chartCategories"></canvas>
                </div>
            </div>
            <div class="chart-card">
                <h6><i class="fa fa-line-chart" style="color:#28a745; margin-right:6px;"></i> Évolution mensuelle</h6>
                <div style="position:relative; height:200px;">
                    <canvas id="chartMensuel"></canvas>
                </div>
            </div>
        </div>

        <!-- Tableau par élève -->
        <div class="table-card">
            <h6>
                <span><i class="fa fa-user" style="color:#0866C6; margin-right:6px;"></i> Rapport par élève</span>
                <form method="post" action="rapport-financier" style="display:inline;" id="rf-eleve-form">
                    <?php if (!empty($annee_filter)): ?>
                        <input type="hidden" name="annee_scolaire" value="<?= htmlspecialchars($annee_filter) ?>">
                    <?php endif; ?>
                    <?php if (!empty($date1)): ?>
                        <input type="hidden" name="date1" value="<?= htmlspecialchars($date1) ?>">
                        <input type="hidden" name="date2" value="<?= htmlspecialchars($date2) ?>">
                    <?php endif; ?>
                    <input type="text" name="search_eleve" class="search-eleve" placeholder="Rechercher nom, prénom, classe..." value="<?= htmlspecialchars($search_eleve) ?>" onkeyup="if(event.key==='Enter') document.getElementById('rf-eleve-form').submit()">
                </form>
            </h6>
            <div style="overflow-x:auto;">
            <table class="table table-hover" style="font-size:13px;">
                <thead style="background:#f8f9fa;">
                    <tr>
                        <th>#</th>
                        <th>Élève</th>
                        <th>Classe</th>
                        <th>Affectation</th>
                        <?php foreach ($categories as $cat): ?>
                            <th style="font-size:11px; white-space:nowrap;"><?= $cat['label'] ?></th>
                        <?php endforeach; ?>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($recap_filtered)): ?>
                    <tr><td colspan="<?= 5 + count($categories) ?>" class="text-center text-muted">Aucun résultat</td></tr>
                <?php else: ?>
                <?php $i = 1; foreach ($recap_filtered as $eleve): ?>
                <tr>
                    <td style="color:#8392a5;"><?= $i++ ?></td>
                    <td><strong><?= htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']) ?></strong></td>
                    <td><span style="font-size:11px; background:#e9ecef; padding:2px 7px; border-radius:10px;"><?= htmlspecialchars($eleve['classe']) ?></span></td>
                    <td>
                        <?php $aff = $eleve['affectation'] ?? 'affecte'; ?>
                        <span style="font-size:11px; font-weight:600; color:<?= $aff === 'non_affecte' ? '#fd7e14' : '#0866C6' ?>;">
                            <i class="fa <?= $aff === 'non_affecte' ? 'fa-minus-circle' : 'fa-check-circle' ?>"></i>
                            <?= $aff === 'non_affecte' ? 'Non aff.' : 'Affecté' ?>
                        </span>
                    </td>
                    <?php foreach ($categories as $key => $cat): ?>
                        <td><?php $v = $eleve['services'][$key] ?? 0; echo $v > 0 ? '<span style="color:' . $cat['color'] . '; font-weight:600;">' . fmtMontant($v) . '</span>' : '<span style="color:#ced4da;">—</span>'; ?></td>
                    <?php endforeach; ?>
                    <td><strong><?= fmtMontant($eleve['total']) ?> FCFA</strong></td>
                </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
            </div>
        </div>

    </div><!-- br-pagebody -->
</div><!-- br-mainpanel -->

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {

    var ALL_DATA    = <?= $chart_donuts_json ?>;
    var catLabels   = <?= $chart_cat_labels ?>;
    var catData     = <?= $chart_cat_data ?>;
    var catColors   = <?= $chart_cat_colors ?>;
    var moisLabels  = <?= $chart_mensuel_labels ?>;
    var moisData    = <?= $chart_mensuel_data ?>;

    var donutCharts = {};
    var activeGroup = 'affecte';

    // ---- Helper : format court ----
    function fmtShort(v) {
        v = Math.round(v);
        if (v >= 1000000) return (v / 1000000).toFixed(1).replace('.', ',') + 'M';
        if (v >= 1000)    return Math.round(v / 1000) + 'k';
        return v.toLocaleString('fr-FR');
    }

    function fmtFull(v) {
        return Math.round(v).toLocaleString('fr-FR') + ' F';
    }

    // ---- Construire le HTML des stats sous chaque donut ----
    function buildStats(d) {
        var prevu = d.prevu, paye = d.paye, reste = d.reste;
        var resteClass = reste > 0 ? 'red' : 'green';
        return '<div class="dsr">'
            + '<span class="dsr-dot" style="background:#b8c0cc; border:1.5px solid #dee2e6;"></span>'
            + '<span class="dsr-name">Montant escompté</span>'
            + '<span class="dsr-val">' + fmtFull(prevu) + '</span></div>'
            + '<div class="dsr">'
            + '<span class="dsr-dot" style="background:' + d.color + ';"></span>'
            + '<span class="dsr-name">Montant encaissé</span>'
            + '<span class="dsr-val" style="color:' + d.color + ';">' + fmtFull(paye) + '</span></div>'
            + '<div class="dsr">'
            + '<span class="dsr-dot" style="background:' + (reste > 0 ? '#dc3545' : '#28a745') + ';"></span>'
            + '<span class="dsr-name">Reste à encaisser</span>'
            + '<span class="dsr-val ' + resteClass + '">' + fmtFull(reste) + '</span></div>';
    }

    // ---- Init ou mettre à jour un donut ----
    function renderDonut(key, d) {
        var paye  = d.paye,  reste = d.reste, prevu = d.prevu;
        var hasAny = (paye > 0 || reste > 0 || prevu > 0);

        var chartData, chartColors, chartBorder;
        if (!hasAny) {
            chartData = [1]; chartColors = ['#f0f0f0']; chartBorder = ['#f0f0f0'];
        } else if (prevu === 0) {
            chartData = [paye > 0 ? paye : 1]; chartColors = [d.color]; chartBorder = ['#fff'];
        } else {
            chartData = [paye, reste]; chartColors = [d.color, '#e9ecef']; chartBorder = ['#fff', '#fff'];
        }

        // Centre
        var cval = document.getElementById('dcval_' + key);
        var clbl = document.getElementById('dclbl_' + key);
        if (cval) cval.textContent = hasAny ? fmtShort(prevu > 0 ? prevu : paye) : '—';
        if (clbl) clbl.textContent = prevu > 0 ? 'Montant escompté' : (paye > 0 ? 'Montant encaissé' : '');

        // Stats
        var stats = document.getElementById('dstats_' + key);
        if (stats) stats.innerHTML = buildStats(d);

        // Chart
        var canvas = document.getElementById('donut_' + key);
        if (!canvas) return;

        if (donutCharts[key]) {
            var ds = donutCharts[key].data.datasets[0];
            ds.data            = chartData;
            ds.backgroundColor = chartColors;
            ds.borderColor     = chartBorder;
            donutCharts[key].update('active');
        } else {
            donutCharts[key] = new Chart(canvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Montant encaissé', 'Reste à encaisser'],
                    datasets: [{
                        data: chartData,
                        backgroundColor: chartColors,
                        borderColor: chartBorder,
                        borderWidth: 2,
                        hoverOffset: hasAny ? 5 : 0
                    }]
                },
                options: {
                    responsive: false,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: hasAny,
                            callbacks: {
                                label: function (ctx) {
                                    if (!hasAny) return '';
                                    return ' ' + ctx.label + ' : ' + ctx.raw.toLocaleString('fr-FR') + ' FCFA';
                                }
                            }
                        }
                    },
                    cutout: '68%',
                    animation: { duration: 600, easing: 'easeInOutQuart' }
                }
            });
        }
    }

    // ---- Rendre tous les donuts pour un groupe ----
    function renderGroup(group) {
        var data = ALL_DATA[group];
        Object.keys(data).forEach(function (key) {
            renderDonut(key, data[key]);
        });
    }

    // ---- Tabs ----
    document.querySelectorAll('.aff-tab').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.aff-tab').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            activeGroup = btn.getAttribute('data-group');
            renderGroup(activeGroup);
        });
    });

    // Init avec le groupe "affecte"
    renderGroup('affecte');

    // ---- Donut global répartition ----
    var filteredLabels = [], filteredData = [], filteredColors = [];
    for (var i = 0; i < catData.length; i++) {
        if (catData[i] > 0) {
            filteredLabels.push(catLabels[i]);
            filteredData.push(catData[i]);
            filteredColors.push(catColors[i]);
        }
    }
    var ctxCat = document.getElementById('chartCategories').getContext('2d');
    if (filteredData.length === 0) {
        ctxCat.canvas.parentNode.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#adb5bd;font-size:13px;"><i class="fa fa-bar-chart" style="margin-right:6px;"></i> Aucune donnée</div>';
    } else {
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: filteredLabels,
                datasets: [{ data: filteredData, backgroundColor: filteredColors, borderWidth: 2, borderColor: '#fff', hoverOffset: 6 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right', labels: { font: { size: 11 }, padding: 10, boxWidth: 12 } },
                    tooltip: { callbacks: { label: function (ctx) { return ' ' + ctx.label + ' : ' + ctx.raw.toLocaleString('fr-FR') + ' FCFA'; } } }
                },
                cutout: '60%'
            }
        });
    }

    // ---- Bar mensuel ----
    new Chart(document.getElementById('chartMensuel').getContext('2d'), {
        type: 'bar',
        data: {
            labels: moisLabels,
            datasets: [{
                label: 'Collecté (FCFA)', data: moisData,
                backgroundColor: 'rgba(8,102,198,0.15)', borderColor: '#0866C6',
                borderWidth: 2, borderRadius: 6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: function (ctx) { return ' ' + ctx.raw.toLocaleString('fr-FR') + ' FCFA'; } } }
            },
            scales: {
                y: { beginAtZero: true, ticks: { callback: function (v) { return v.toLocaleString('fr-FR'); }, font: { size: 11 } }, grid: { color: '#f0f0f0' } },
                x: { ticks: { font: { size: 11 } }, grid: { display: false } }
            }
        }
    });

})();
</script>

<?php
global $super_user, $db;
$id_ecole = (int) $super_user->id_ecole;

$service_config = [
    'Inscription'      => ['icon' => 'fa-pencil-square-o', 'bg' => 'bg-service-inscription'],
    'Scolarite'        => ['icon' => 'fa-graduation-cap',  'bg' => 'bg-teal'],
    'Cantine'          => ['icon' => 'fa-cutlery',         'bg' => 'bg-primary'],
    'Transport'        => ['icon' => 'fa-bus',             'bg' => 'bg-danger'],
    'Internat'         => ['icon' => 'fa-bed',             'bg' => 'bg-warning'],
    'Kits Scolaires'   => ['icon' => 'fa-book',            'bg' => 'bg-info'],
    'Uniformes'        => ['icon' => 'fa-user',            'bg' => 'bg-success'],
    'Autres paiements' => ['icon' => 'fa-credit-card',     'bg' => 'bg-dark'],
];

$eleves = tb_lkmdigital::ListeEleves($id_ecole);
$all_classes = classes::ListeClasses($id_ecole);

$currentYear = (int) date('Y');
$currentMonth = (int) date('m');
$anneeDefault = $currentMonth >= 9
    ? $currentYear . '-' . ($currentYear + 1)
    : ($currentYear - 1) . '-' . $currentYear;

// --- Lecture des filtres POST ---
$active_date1 = $_POST['date1'] ?? '';
$active_date2 = $_POST['date2'] ?? '';
$active_class_filter = $_POST['class_filter'] ?? '';

$has_date_filter = ($active_date1 !== '' && $active_date2 !== '');

// --- Construction de la requête ---
$sql = "SELECT p.* FROM payer p WHERE p.id_ecole = :id_ecole AND p.is_manuel = 1";
$params = ['id_ecole' => $id_ecole];

if ($has_date_filter) {
    $sql .= " AND p.date_transaction BETWEEN :d1 AND :d2";
    $params['d1'] = $active_date1 . ' 00:00:00';
    $params['d2'] = $active_date2 . ' 23:59:59';
}

$sql .= " ORDER BY p.date_transaction DESC, p.id DESC";

$q = $db->prepare($sql);
$q->execute($params);
$paiements = $q->fetchAll(PDO::FETCH_OBJ);

function decodeStudentsManuel($raw) {
    $raw = trim((string) $raw, '"');
    $raw = stripslashes($raw);
    $out = json_decode($raw, true);
    return is_array($out) ? $out : [];
}

$paiements_filtres = [];
foreach ($paiements as $p) {
    $students = decodeStudentsManuel($p->all_students);
    $classe_paiement = !empty($students[0]['classe']) ? $students[0]['classe'] : '';
    if ($active_class_filter !== '' && strtolower(trim($classe_paiement)) !== strtolower(trim($active_class_filter))) {
        continue;
    }
    $p->_students = $students;
    $p->_classe_paiement = $classe_paiement;
    $paiements_filtres[] = $p;
}

// --- Agrégations ---
$total_encaisse = 0;
$nb_paiements = count($paiements_filtres);
$par_mode = ['ESPECES' => 0, 'CHEQUE' => 0, 'VIREMENT' => 0];
$par_mode_count = ['ESPECES' => 0, 'CHEQUE' => 0, 'VIREMENT' => 0];
$par_service = array_fill_keys(array_keys($service_config), 0);
$par_classe = [];
$eleves_uniques = [];

foreach ($paiements_filtres as $p) {
    $total_encaisse += (int) $p->montant;
    $mode = $p->mode_paiement;
    if (isset($par_mode[$mode])) {
        $par_mode[$mode] += (int) $p->montant;
        $par_mode_count[$mode]++;
    }
    if (!empty($p->_students[0]['services'])) {
        foreach ($p->_students[0]['services'] as $s) {
            $name = $s['name'] ?? '—';
            if (isset($par_service[$name])) {
                $par_service[$name] += (int) ($s['amount'] ?? 0);
            }
        }
    }
    $cls = $p->_classe_paiement ?: '—';
    if (!isset($par_classe[$cls])) $par_classe[$cls] = ['total' => 0, 'count' => 0];
    $par_classe[$cls]['total'] += (int) $p->montant;
    $par_classe[$cls]['count']++;
    $eleves_uniques[(int) $p->id_eleve] = true;
}

uasort($par_classe, fn($a, $b) => $b['total'] <=> $a['total']);

$montant_moyen = $nb_paiements > 0 ? (int) round($total_encaisse / $nb_paiements) : 0;
$nb_eleves = count($eleves_uniques);
$fmt = fn($n) => number_format((int) $n, 0, ',', ' ');
?>

<style>
    .dashboard-header { background: #fff; border-bottom: 1px solid #e9ecef; padding: 20px 30px 0; }
    .dashboard-header-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
    .dashboard-title { font-size: 22px; font-weight: 700; color: #1b2e4b; margin: 0; }
    .manual-badge { background: #fff3cd; color: #856404; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; margin-left: 10px; }

    .filters-bar { display: flex; align-items: center; gap: 0; border-top: 1px solid #e9ecef; padding-top: 12px; padding-bottom: 12px; flex-wrap: wrap; }
    .filter-group { display: flex; align-items: center; gap: 8px; }
    .filter-group-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px; color: #8392a5; white-space: nowrap; margin-right: 4px; }
    .filter-divider { width: 1px; height: 28px; background: #d0d7de; margin: 0 16px; }
    .filter-date-input { border: 1px solid #d0d7de; border-radius: 6px; padding: 5px 10px; font-size: 13px; color: #495057; width: 145px; background: #f8f9fa; }
    .filter-date-input:focus { border-color: #0866C6; outline: none; background: #fff; }
    .filter-date-sep { color: #8392a5; font-size: 12px; font-weight: 500; }
    .filter-select {
        border: 1px solid #d0d7de; border-radius: 6px; padding: 5px 28px 5px 10px; font-size: 13px;
        font-weight: 500; color: #495057; background: #f8f9fa url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='6'%3E%3Cpath d='M0 0l4 6 4-6z' fill='%238392a5'/%3E%3C/svg%3E") no-repeat right 10px center;
        -webkit-appearance: none; appearance: none; cursor: pointer; max-width: 200px;
    }
    .filter-select.has-value { border-color: #0866C6; background-color: #f0f7ff; color: #0866C6; font-weight: 600; }
    .btn-filter-apply { padding: 5px 14px; border-radius: 6px; border: none; background: #0866C6; color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; }
    .shortcut-btn { padding: 4px 10px; border-radius: 4px; border: 1px solid #e2e6ea; background: #f8f9fa; color: #5b6b7e; font-size: 11px; cursor: pointer; font-weight: 500; }
    .shortcut-btn.reset { border-color: #e5a0a7; color: #dc3545; background: #fef5f5; }
    .shortcuts-group { display: flex; gap: 4px; margin-left: 8px; }

    .active-filter-banner {
        display: flex; align-items: center; justify-content: space-between;
        background: linear-gradient(135deg, #e8f4fd, #d6eaf8);
        border-radius: 8px; padding: 10px 16px; margin: 12px 20px 0;
        font-size: 13px; color: #1b4f72;
    }
    .active-filter-banner strong { color: #0866C6; }
    .active-filter-banner .btn-clear {
        padding: 4px 12px; border-radius: 5px; border: 1px solid #aed6f1;
        background: #fff; color: #2980b9; font-size: 12px; cursor: pointer; font-weight: 500;
    }

    /* Grille services (mêmes classes que accueil.view.php) */
    .services-dashboard { margin-bottom: 2rem; }
    .services-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 1.5rem; }
    .services-row:last-child { margin-bottom: 0; }
    @media (max-width: 768px) { .services-row { grid-template-columns: 1fr; gap: 1rem; } }
    @media (min-width: 769px) and (max-width: 1024px) { .services-row { grid-template-columns: repeat(2, 1fr); gap: 1rem; } }

    .service-card { border-radius: 15px; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .service-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15); }

    .bg-service-inscription { background: linear-gradient(135deg, #845EC2, #6B3FA0) !important; }

    .pill-mode { padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; display: inline-block; }
    .pill-ESPECES  { background: #d1f2eb; color: #148060; }
    .pill-CHEQUE   { background: #d6eaf8; color: #1a5490; }
    .pill-VIREMENT { background: #e8daef; color: #6c3483; }

    .service-check { display: flex; align-items: center; gap: 8px; padding: 8px 10px; border: 1px solid #e2e6ea; border-radius: 6px; margin-bottom: 6px; }
    .conditional-field { display: none; }

    /* Modale élargie pour le formulaire de saisie */
    #modalNouveauPaiement .modal-dialog { max-width: 880px; }

    /* Select2 harmonisé avec form-control */
    #modalNouveauPaiement .select2-container--default .select2-selection--single {
        height: calc(1.5em + 0.75rem + 2px);
        border: 1px solid #ced4da;
        border-radius: 4px;
    }
    #modalNouveauPaiement .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: calc(1.5em + 0.75rem);
        padding-left: 12px;
        color: #495057;
    }
    #modalNouveauPaiement .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: calc(1.5em + 0.75rem + 2px);
    }

    @media (max-width: 992px) { .filter-divider { display: none; } .filter-group { width: 100%; } }
</style>

<!-- ########## START: MAIN PANEL ########## -->
<div class="br-mainpanel">

    <!-- Dashboard Header unifié -->
    <div class="dashboard-header">
        <div class="dashboard-header-top">
            <div>
                <h4 class="dashboard-title">Paiements manuels <span class="manual-badge">Espèces / Chèque / Virement</span></h4>
                <p class="mg-b-0 tx-gray-600 tx-12 mg-t-4">Impactent les soldes mobile — <strong>exclus des statistiques de l'accueil</strong>.</p>
            </div>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalNouveauPaiement">
                <i class="fa fa-plus mg-r-5"></i> Nouveau paiement manuel
            </button>
        </div>

        <!-- Barre filtres -->
        <div class="filters-bar">
            <div class="filter-group">
                <span class="filter-group-label"><i class="fa fa-sliders"></i> Période</span>
                <input type="date" class="filter-date-input" id="date_debut" value="<?= htmlspecialchars($active_date1) ?>">
                <span class="filter-date-sep">au</span>
                <input type="date" class="filter-date-input" id="date_fin" value="<?= htmlspecialchars($active_date2) ?>">
                <button type="button" class="btn-filter-apply" onclick="submitFilterForm()">Filtrer</button>
            </div>

            <div class="filter-divider"></div>

            <div class="filter-group">
                <span class="filter-group-label"><i class="fa fa-users"></i> Classe</span>
                <select class="filter-select <?= $active_class_filter ? 'has-value' : '' ?>" onchange="submitFilters({class_filter: this.value})">
                    <option value="">Toutes les classes</option>
                    <?php foreach ($all_classes as $c): ?>
                        <option value="<?= htmlspecialchars($c->classe) ?>" <?= $active_class_filter === $c->classe ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c->classe) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="filter-divider"></div>

            <div class="filter-group">
                <span class="filter-group-label"><i class="fa fa-bolt"></i> Raccourci</span>
                <select class="filter-select" onchange="setDateRange(this.value); this.value='';">
                    <option value="">Sélectionner...</option>
                    <option value="today">Aujourd'hui</option>
                    <option value="week">Cette semaine</option>
                    <option value="month">Ce mois</option>
                </select>
            </div>

            <div class="shortcuts-group">
                <button type="button" class="shortcut-btn reset" onclick="resetFilters()"><i class="fa fa-refresh"></i></button>
            </div>
        </div>
    </div>

    <!-- Bandeau filtre actif -->
    <?php if ($has_date_filter || $active_class_filter): ?>
        <div class="active-filter-banner">
            <span>
                <i class="fa fa-filter"></i>
                <?php if ($has_date_filter): ?>
                    Du <strong><?= date('d/m/Y', strtotime($active_date1)) ?></strong> au <strong><?= date('d/m/Y', strtotime($active_date2)) ?></strong>
                <?php endif ?>
                <?php if ($active_class_filter): ?>
                    <?= $has_date_filter ? ' &mdash; ' : '' ?>Classe <strong><?= htmlspecialchars($active_class_filter) ?></strong>
                <?php endif ?>
                &mdash; <strong><?= $fmt($total_encaisse) ?> FCFA</strong> sur <strong><?= $nb_paiements ?></strong> paiement<?= $nb_paiements > 1 ? 's' : '' ?>
            </span>
            <button class="btn-clear" onclick="resetFilters()"><i class="fa fa-times"></i> Retirer</button>
        </div>
    <?php endif ?>

    <div class="br-pagebody pd-x-20 pd-sm-x-30 pd-t-20">
        <div class="section-alert"></div>

        <div class="services-dashboard">

            <!-- Par mode de paiement -->
            <div class="services-row">
                <div class="service-card bg-success">
                    <div class="pd-25 d-flex align-items-center">
                        <i class="fa fa-hand-holding-usd tx-60 lh-0 tx-white op-7"><span class="sr-only">e</span></i>
                        <i class="fa fa-money tx-60 lh-0 tx-white op-7" style="display:none;"></i>
                        <div class="mg-l-20">
                            <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">ESPÈCES</p>
                            <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                <?= $fmt($par_mode['ESPECES']) ?>
                                <sup><small>FCFA</small></sup>
                            </p>
                            <p class="tx-11 tx-white-8 mg-b-0 mg-t-4"><?= $par_mode_count['ESPECES'] ?> paiement<?= $par_mode_count['ESPECES'] > 1 ? 's' : '' ?></p>
                        </div>
                    </div>
                </div>

                <div class="service-card bg-info">
                    <div class="pd-25 d-flex align-items-center">
                        <i class="fa fa-file-text-o tx-60 lh-0 tx-white op-7"></i>
                        <div class="mg-l-20">
                            <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">CHÈQUE</p>
                            <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                <?= $fmt($par_mode['CHEQUE']) ?>
                                <sup><small>FCFA</small></sup>
                            </p>
                            <p class="tx-11 tx-white-8 mg-b-0 mg-t-4"><?= $par_mode_count['CHEQUE'] ?> paiement<?= $par_mode_count['CHEQUE'] > 1 ? 's' : '' ?></p>
                        </div>
                    </div>
                </div>

                <div class="service-card bg-dark">
                    <div class="pd-25 d-flex align-items-center">
                        <i class="fa fa-exchange tx-60 lh-0 tx-white op-7"></i>
                        <div class="mg-l-20">
                            <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">VIREMENT</p>
                            <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                <?= $fmt($par_mode['VIREMENT']) ?>
                                <sup><small>FCFA</small></sup>
                            </p>
                            <p class="tx-11 tx-white-8 mg-b-0 mg-t-4"><?= $par_mode_count['VIREMENT'] ?> paiement<?= $par_mode_count['VIREMENT'] > 1 ? 's' : '' ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Par service (grille 3x3 comme accueil) -->
            <?php
            $service_rows = [
                ['Inscription', 'Scolarite', 'Cantine'],
                ['Transport', 'Internat', 'Kits Scolaires'],
                ['Uniformes', 'Autres paiements', '_total'],
            ];
            foreach ($service_rows as $row): ?>
                <div class="services-row">
                    <?php foreach ($row as $name): ?>
                        <?php if ($name === '_total'): ?>
                        <div class="service-card bg-secondary">
                            <div class="pd-25 d-flex align-items-center">
                                <i class="fa fa-calculator tx-60 lh-0 tx-white op-7"></i>
                                <div class="mg-l-20">
                                    <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL ENCAISSÉ</p>
                                    <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                        <?= $fmt($total_encaisse) ?>
                                        <sup><small>FCFA</small></sup>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <?php 
                        $cfg = $service_config[$name];
                        $amount = $par_service[$name] ?? 0;
                        ?>
                        <div class="service-card <?= $cfg['bg'] ?>">
                            <div class="pd-25 d-flex align-items-center">
                                <i class="fa <?= $cfg['icon'] ?> tx-60 lh-0 tx-white op-7"></i>
                                <div class="mg-l-20">
                                    <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10"><?= strtoupper($name) ?></p>
                                    <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                        <?= $fmt($amount) ?>
                                        <sup><small>FCFA</small></sup>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Par classe (tableau Bracket) -->
        <?php if (!empty($par_classe)): ?>
            <div class="row row-sm mg-t-20">
                <div class="col-12">
                    <div class="card pd-0 bd-0 shadow-base">
                        <div class="pd-x-20 pd-t-20 pd-b-15">
                            <h6 class="tx-gray-800 mg-b-15"><i class="fa fa-graduation-cap mg-r-5"></i> Répartition par classe</h6>
                            <div class="table-wrapper">
                                <table class="table table-striped mg-b-0">
                                    <thead>
                                        <tr class="tx-uppercase tx-11 tx-gray-600">
                                            <th>Classe</th>
                                            <th class="tx-right">Nb paiements</th>
                                            <th class="tx-right">Total encaissé</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($par_classe as $cls => $data): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($cls) ?></td>
                                                <td class="tx-right"><?= $data['count'] ?></td>
                                                <td class="tx-right tx-semibold"><?= $fmt($data['total']) ?> FCFA</td>
                                            </tr>
                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif ?>

        <!-- Historique détaillé (style Bracket) -->
        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card pd-0 bd-0 shadow-base">
                    <div class="pd-x-20 pd-t-20 pd-b-15">
                        <h6 class="tx-gray-800 mg-b-15"><i class="fa fa-history mg-r-5"></i> Historique des paiements manuels (<?= $nb_paiements ?>)</h6>
                        <?php if (empty($paiements_filtres)): ?>
                            <div class="tx-center pd-40 tx-gray-500 tx-13">
                                <i class="fa fa-inbox tx-32 mg-b-10 d-block"></i>
                                Aucun paiement manuel pour ces filtres.
                            </div>
                        <?php else: ?>
                            <div class="table-wrapper">
                                <table id="datatable1" class="table display table-responsive nowrap">
                                    <thead>
                                        <tr>
                                            <th>ÉLÈVE</th>
                                            <th>CLASSE</th>
                                            <th>SERVICES</th>
                                            <th>MONTANT</th>
                                            <th>MODE</th>
                                            <th>RÉFÉRENCE</th>
                                            <th>DATE</th>
                                            <th>ACTIONS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($paiements_filtres as $p):
                                            $student = $p->_students[0] ?? null;
                                            $services_txt = [];
                                            if (!empty($student['services'])) {
                                                foreach ($student['services'] as $s) {
                                                    $services_txt[] = htmlspecialchars($s['name']) . ' : ' . $fmt((int)$s['amount']) . ' F';
                                                }
                                            }
                                        ?>
                                            <tr>
                                                <td><?= $student ? htmlspecialchars($student['nom'] . ' ' . $student['prenom']) : '—' ?></td>
                                                <td><?= htmlspecialchars($p->_classe_paiement ?: '—') ?></td>
                                                <td class="tx-11"><?= implode('<br>', $services_txt) ?></td>
                                                <td class="tx-semibold"><?= $fmt($p->montant) ?> FCFA</td>
                                                <td>
                                                    <span class="pill-mode pill-<?= htmlspecialchars($p->mode_paiement) ?>"><?= htmlspecialchars($p->mode_paiement) ?></span>
                                                    <?php if ($p->mode_paiement === 'CHEQUE' && $p->numero_cheque): ?>
                                                        <div class="tx-11 tx-gray-500 mg-t-3">N° <?= htmlspecialchars($p->numero_cheque) ?><?= $p->banque ? ' · ' . htmlspecialchars($p->banque) : '' ?></div>
                                                    <?php elseif ($p->mode_paiement === 'VIREMENT' && $p->banque): ?>
                                                        <div class="tx-11 tx-gray-500 mg-t-3"><?= htmlspecialchars($p->banque) ?></div>
                                                    <?php endif ?>
                                                </td>
                                                <td class="tx-11 tx-gray-600"><?= htmlspecialchars($p->reference) ?></td>
                                                <td><?= date('d/m/Y', strtotime($p->date_transaction)) ?></td>
                                                <td>
                                                    <button class="btn btn-outline-danger btn-sm" onclick="deletePayerManuel(<?= (int) $p->id ?>)" title="Supprimer">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- br-pagebody -->
</div><!-- br-mainpanel -->

<!-- Modale nouveau paiement -->
<div class="modal fade" id="modalNouveauPaiement" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title"><i class="fa fa-plus-circle mg-r-5"></i> Nouveau paiement manuel</h6>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body pd-25">
                <form id="save_payer_manuel" class="save_payer_manuel" action="save_payer_manuel" method="post">
                    <?= TokenGenerate('_payer_manuel_token') ?>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="tx-13 tx-gray-700">Élève <span class="tx-danger">*</span></label>
                            <select name="id_eleve" id="select_eleve" class="form-control" required>
                                <option value="">— Rechercher un élève —</option>
                                <?php foreach ($eleves as $e): ?>
                                    <option value="<?= (int) $e->id ?>">
                                        <?= htmlspecialchars($e->nom . ' ' . $e->prenom) ?>
                                        <?= $e->classe ? ' · ' . htmlspecialchars($e->classe) : '' ?>
                                        <?= $e->matricule ? ' (' . htmlspecialchars($e->matricule) . ')' : '' ?>
                                    </option>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="tx-13 tx-gray-700">Date du paiement <span class="tx-danger">*</span></label>
                            <input type="date" name="date_paiement" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="tx-13 tx-gray-700">Année scolaire <span class="tx-danger">*</span></label>
                            <input type="text" name="annee_scolaire" class="form-control" 
                                   value="<?= getAnneeScolaire(date('Y-m-d')) ?>" readonly 
                                   style="background-color: #f8f9fa; cursor: not-allowed;">
                            <small class="text-muted">Calculée automatiquement selon la date du paiement</small>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 conditional-field" id="field_numero_cheque">
                            <label class="tx-13 tx-gray-700">Numéro de chèque <span class="tx-danger">*</span></label>
                            <input type="text" name="numero_cheque" class="form-control" placeholder="Ex : 0005478">
                        </div>
                        <div class="form-group col-md-6 conditional-field" id="field_banque">
                            <label class="tx-13 tx-gray-700">Banque <span class="tx-danger">*</span></label>
                            <input type="text" name="banque" class="form-control" placeholder="Ex : SGCI, NSIA, UBA...">
                        </div>
                    </div>

                    <label class="tx-13 tx-gray-700 mg-t-10">Services réglés <span class="tx-danger">*</span></label>
                    <div class="row">
                        <?php foreach ($service_config as $type => $cfg): ?>
                            <div class="col-md-6 mg-b-6">
                                <div class="service-check mg-b-0">
                                    <i class="fa <?= $cfg['icon'] ?> tx-primary" style="width:18px;"></i>
                                    <span style="flex:1; font-size:13px;"><?= $type ?></span>
                                    <div class="input-group input-group-sm" style="max-width: 160px;">
                                        <input type="number" name="services[<?= $type ?>]" class="form-control" min="0" step="1" placeholder="0">
                                        <div class="input-group-append"><span class="input-group-text tx-11">FCFA</span></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach ?>
                    </div>

                    <div class="form-group mg-t-10">
                        <label class="tx-13 tx-gray-700">Commentaire (optionnel)</label>
                        <textarea name="commentaire" class="form-control" rows="2" placeholder="Note libre..."></textarea>
                    </div>

                    <div class="form-layout-footer mg-t-20">
                        <button type="submit" id="save_payer_manuel" class="btn btn-primary">
                            <i class="fa fa-save mg-r-5"></i> Enregistrer le paiement
                        </button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleConditionalFields(mode) {
    const cheque = document.getElementById('field_numero_cheque');
    const banque = document.getElementById('field_banque');
    const chequeInput = cheque.querySelector('input');
    const banqueInput = banque.querySelector('input');
    cheque.style.display = (mode === 'CHEQUE') ? 'block' : 'none';
    banque.style.display = (mode === 'CHEQUE' || mode === 'VIREMENT') ? 'block' : 'none';
    chequeInput.required = (mode === 'CHEQUE');
    banqueInput.required = (mode === 'CHEQUE' || mode === 'VIREMENT');
    if (mode !== 'CHEQUE') chequeInput.value = '';
    if (mode !== 'CHEQUE' && mode !== 'VIREMENT') banqueInput.value = '';
}

function deletePayerManuel(id) {
    if (!confirm('Supprimer ce paiement manuel ? Cette action est irréversible.')) return;
    const fd = new FormData();
    fd.append('id', id);
    fetch('delete_payer_manuel', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') window.location.reload();
            else alert(res.message || 'Échec de la suppression');
        })
        .catch(() => alert('Erreur réseau'));
}

function submitFilters(overrides) {
    var filters = {
        date1: '<?= htmlspecialchars($active_date1) ?>',
        date2: '<?= htmlspecialchars($active_date2) ?>',
        class_filter: '<?= htmlspecialchars($active_class_filter) ?>'
    };
    for (var k in overrides) filters[k] = overrides[k];
    if (!filters.date1 && !filters.class_filter) {
        window.location.href = window.location.pathname;
        return;
    }
    var form = document.createElement('form');
    form.method = 'POST';
    form.style.display = 'none';
    for (var k in filters) {
        if (filters[k]) {
            var input = document.createElement('input');
            input.type = 'hidden'; input.name = k; input.value = filters[k];
            form.appendChild(input);
        }
    }
    document.body.appendChild(form);
    form.submit();
}

function submitFilterForm() {
    var d1 = document.getElementById('date_debut').value;
    var d2 = document.getElementById('date_fin').value;
    if (!d1 || !d2) { alert('Veuillez saisir les deux dates'); return; }
    submitFilters({date1: d1, date2: d2});
}

function setDateRange(period) {
    if (!period) return;
    const today = new Date();
    const d1 = document.getElementById('date_debut');
    const d2 = document.getElementById('date_fin');
    switch (period) {
        case 'today':
            d1.value = today.toISOString().split('T')[0];
            d2.value = today.toISOString().split('T')[0];
            break;
        case 'week':
            const firstDay = new Date(today.setDate(today.getDate() - today.getDay()));
            d1.value = firstDay.toISOString().split('T')[0];
            d2.value = new Date().toISOString().split('T')[0];
            break;
        case 'month':
            const firstDayMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            d1.value = firstDayMonth.toISOString().split('T')[0];
            d2.value = new Date().toISOString().split('T')[0];
            break;
    }
    submitFilterForm();
}

function resetFilters() { window.location.href = window.location.pathname; }

// Fonction pour calculer l'année scolaire automatiquement
function calculateAnneeScolaire(dateStr) {
    const date = new Date(dateStr);
    const year = date.getFullYear();
    const month = date.getMonth() + 1; // Les mois sont 0-indexés
    const day = date.getDate();
    
    // Si date >= 30 avril, année scolaire suivante
    if (month > 4 || (month === 4 && day >= 30)) {
        return year + '-' + (year + 1);
    } else {
        return (year - 1) + '-' + year;
    }
}

// Mettre à jour l'année scolaire quand la date de paiement change
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.querySelector('input[name="date_paiement"]');
    const anneeInput = document.querySelector('input[name="annee_scolaire"]');
    
    if (dateInput && anneeInput) {
        dateInput.addEventListener('change', function() {
            if (this.value) {
                anneeInput.value = calculateAnneeScolaire(this.value);
            }
        });
    }
});

// Select2 recherche élève — jQuery est chargé dans le footer, donc on attend
// DOMContentLoaded (tous les scripts synchrones du footer sont alors évalués).
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.jQuery === 'undefined') return;
    jQuery('#modalNouveauPaiement').on('shown.bs.modal', function () {
        var $sel = jQuery('#select_eleve');
        if (!$sel.hasClass('select2-hidden-accessible')) {
            $sel.select2({
                dropdownParent: jQuery('#modalNouveauPaiement'),
                placeholder: 'Rechercher un élève (nom, classe, matricule)',
                allowClear: true,
                width: '100%',
            });
        }
    });
});
</script>

<?php // End of file ?>

<?php
require_once("../_functions/functions.php");
require_once("../_functions/academic_year_helper.php");
require_once("../_class/tb_lkmdigital.php");
require_once("../_class/payer.php");
require_once("../_class/tb_eleve_tarifs.php");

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
$anneeDefault = $currentMonth >= 9 ? ($currentYear . '-' . ($currentYear + 1)) : (($currentYear - 1) . '-' . $currentYear);

// Filtrage
$active_date1 = $_GET['date1'] ?? date('Y-m-01');
$active_date2 = $_GET['date2'] ?? date('Y-m-d');
$active_class_filter = $_GET['class_filter'] ?? '';

$has_date_filter = isset($_GET['date1']) && isset($_GET['date2']);
$has_class_filter = !empty($active_class_filter);

// Construire la requête SQL avec filtres
$sql = "SELECT p.*, e.nom, e.prenom, e.classe as eleve_classe 
        FROM payer p 
        LEFT JOIN tb_lkmdigital e ON p.id_eleve = e.id 
        WHERE p.id_ecole = :id_ecole AND p.statut = 1 AND p.is_manuel = 1";
$params = ['id_ecole' => $id_ecole];

if ($has_date_filter) {
    $sql .= " AND DATE(p.date_transaction) BETWEEN :date1 AND :date2";
    $params['date1'] = $active_date1;
    $params['date2'] = $active_date2;
}

if ($has_class_filter) {
    $sql .= " AND e.classe = :class_filter";
    $params['class_filter'] = $active_class_filter;
}

$sql .= " ORDER BY p.date_transaction DESC, p.id DESC LIMIT 500";

$query = $db->prepare($sql);
$query->execute($params);
$paiements_filtres = $query->fetchAll(PDO::FETCH_OBJ);

// Calculs
$nb_paiements = count($paiements_filtres);
$total_encaisse = array_sum(array_map(fn($p) => (int) $p->montant, $paiements_filtres));
$montant_moyen = $nb_paiements > 0 ? (int) round($total_encaisse / $nb_paiements) : 0;

$par_mode = ['ESPECES' => 0, 'CHEQUE' => 0, 'VIREMENT' => 0];
$par_mode_count = ['ESPECES' => 0, 'CHEQUE' => 0, 'VIREMENT' => 0];

foreach ($paiements_filtres as $p) {
    $mode = strtoupper($p->mode_paiement ?? '');
    if (isset($par_mode[$mode])) {
        $par_mode[$mode] += (int) $p->montant;
        $par_mode_count[$mode]++;
    }
}

$fmt = fn($n) => number_format((int) $n, 0, ',', ' ');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Paiements Manuels</title>
    <style>
        .dashboard-header { background: #fff; border-bottom: 1px solid #e9ecef; padding: 20px 30px 0; }
        .dashboard-title { font-size: 22px; font-weight: 700; color: #1b2e4b; margin: 0; }
        .filters-bar { display: flex; align-items: center; gap: 10px; border-top: 1px solid #e9ecef; padding: 12px 0; }
        .filter-group { display: flex; align-items: center; gap: 8px; }
        .service-card { padding: 20px; border-radius: 8px; color: white; text-align: center; }
        .bg-teal { background: #20c997; }
        .bg-primary { background: #007bff; }
        .bg-danger { background: #dc3545; }
        .bg-warning { background: #ffc107; color: #212529; }
        .bg-info { background: #17a2b8; }
        .bg-success { background: #28a745; }
        .bg-dark { background: #343a40; }
        .bg-secondary { background: #6c757d; }
        .table-wrapper { overflow-x: auto; }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-primary { background: #007bff; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .form-control { padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: white; margin: 50px auto; padding: 20px; width: 90%; max-width: 600px; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="dashboard-header">
        <div class="dashboard-header-top">
            <h1 class="dashboard-title">Paiements Manuels</h1>
        </div>
        <div class="filters-bar">
            <div class="filter-group">
                <label>Date:</label>
                <input type="date" class="form-control" id="date_debut" value="<?= htmlspecialchars($active_date1) ?>">
                <span>au</span>
                <input type="date" class="form-control" id="date_fin" value="<?= htmlspecialchars($active_date2) ?>">
            </div>
            <div class="filter-group">
                <label>Classe:</label>
                <select class="form-control" onchange="window.location.href='?date1='+document.getElementById('date_debut').value+'&date2='+document.getElementById('date_fin').value+'&class_filter='+this.value">
                    <option value="">Toutes</option>
                    <?php foreach ($all_classes as $c): ?>
                        <option value="<?= htmlspecialchars($c->classe) ?>" <?= $active_class_filter === $c->classe ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c->classe) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>
            <button class="btn btn-primary" onclick="applyFilters()">Appliquer</button>
            <button class="btn" onclick="resetFilters()">Réinitialiser</button>
        </div>
    </div>

    <div style="padding: 20px;">
        <?php if ($has_date_filter || $active_class_filter): ?>
            <div style="background: #e8f4fd; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                <strong>Filtres actifs:</strong>
                <?php if ($has_date_filter): ?>
                    Du <?= date('d/m/Y', strtotime($active_date1)) ?> au <?= date('d/m/Y', strtotime($active_date2)) ?>
                <?php endif ?>
                <?php if ($active_class_filter): ?>
                    Classe <?= htmlspecialchars($active_class_filter) ?>
                <?php endif ?>
                — <?= $fmt($total_encaisse) ?> FCFA sur <?= $nb_paiements ?> paiement<?= $nb_paiements > 1 ? 's' : '' ?>
            </div>
        <?php endif ?>

        <!-- Statistiques -->
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
            <div class="service-card bg-teal">
                <h3>Espèces</h3>
                <p style="font-size: 24px; font-weight: bold;"><?= $fmt($par_mode['ESPECES']) ?> FCFA</p>
                <small><?= $par_mode_count['ESPECES'] ?> paiement<?= $par_mode_count['ESPECES'] > 1 ? 's' : '' ?></small>
            </div>
            <div class="service-card bg-primary">
                <h3>Chèques</h3>
                <p style="font-size: 24px; font-weight: bold;"><?= $fmt($par_mode['CHEQUE']) ?> FCFA</p>
                <small><?= $par_mode_count['CHEQUE'] ?> paiement<?= $par_mode_count['CHEQUE'] > 1 ? 's' : '' ?></small>
            </div>
            <div class="service-card bg-danger">
                <h3>Virements</h3>
                <p style="font-size: 24px; font-weight: bold;"><?= $fmt($par_mode['VIREMENT']) ?> FCFA</p>
                <small><?= $par_mode_count['VIREMENT'] ?> paiement<?= $par_mode_count['VIREMENT'] > 1 ? 's' : '' ?></small>
            </div>
        </div>

        <!-- Tableau des paiements -->
        <div class="card">
            <div style="padding: 20px;">
                <h3>Historique des paiements manuels (<?= $nb_paiements ?>)</h3>
                <?php if (empty($paiements_filtres)): ?>
                    <p style="text-align: center; padding: 40px; color: #666;">Aucun paiement trouvé pour ces filtres.</p>
                <?php else: ?>
                    <div class="table-wrapper">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #f8f9fa;">
                                    <th style="padding: 10px; text-align: left;">Élève</th>
                                    <th style="padding: 10px; text-align: left;">Classe</th>
                                    <th style="padding: 10px; text-align: left;">Montant</th>
                                    <th style="padding: 10px; text-align: left;">Mode</th>
                                    <th style="padding: 10px; text-align: left;">Date</th>
                                    <th style="padding: 10px; text-align: left;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($paiements_filtres as $p): ?>
                                    <tr style="border-bottom: 1px solid #dee2e6;">
                                        <td style="padding: 10px;"><?= htmlspecialchars($p->nom . ' ' . $p->prenom) ?></td>
                                        <td style="padding: 10px;"><?= htmlspecialchars($p->eleve_classe) ?></td>
                                        <td style="padding: 10px; font-weight: bold;"><?= $fmt($p->montant) ?> FCFA</td>
                                        <td style="padding: 10px;"><?= htmlspecialchars($p->mode_paiement) ?></td>
                                        <td style="padding: 10px;"><?= date('d/m/Y', strtotime($p->date_transaction)) ?></td>
                                        <td style="padding: 10px;">
                                            <button class="btn btn-danger" onclick="deletePayment(<?= (int) $p->id ?>)">Supprimer</button>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif ?>
            </div>
        </div>

        <!-- Bouton d'ajout -->
        <div style="margin-top: 20px;">
            <button class="btn btn-primary" onclick="showAddModal()">Ajouter un paiement manuel</button>
        </div>
    </div>

    <!-- Modal d'ajout -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <h3>Ajouter un paiement manuel</h3>
            <form id="addForm">
                <div style="margin-bottom: 15px;">
                    <label>Élève:</label>
                    <select name="id_eleve" class="form-control" required>
                        <option value="">-- Choisir un élève --</option>
                        <?php foreach ($eleves as $e): ?>
                            <option value="<?= (int) $e->id ?>">
                                <?= htmlspecialchars($e->nom . ' ' . $e->prenom) ?> 
                                <?= $e->classe ? ' · ' . htmlspecialchars($e->classe) : '' ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label>Date du paiement:</label>
                    <input type="date" name="date_paiement" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label>Année scolaire:</label>
                    <input type="text" name="annee_scolaire" class="form-control" 
                           value="<?= getAnneeScolaire(date('Y-m-d')) ?>" readonly 
                           style="background: #f8f9fa;">
                    <small>Calculée automatiquement selon la date du paiement</small>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label>Mode de paiement:</label>
                    <select name="mode_paiement" class="form-control" required>
                        <option value="ESPECES">Espèces</option>
                        <option value="CHEQUE">Chèque</option>
                        <option value="VIREMENT">Virement</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label>Montant:</label>
                    <input type="number" name="montant" class="form-control" min="0" required>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <button type="button" class="btn" onclick="hideAddModal()">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function applyFilters() {
            const date1 = document.getElementById('date_debut').value;
            const date2 = document.getElementById('date_fin').value;
            const classFilter = document.querySelector('select').value;
            
            let url = '?date1=' + date1 + '&date2=' + date2;
            if (classFilter) url += '&class_filter=' + classFilter;
            
            window.location.href = url;
        }
        
        function resetFilters() {
            window.location.href = window.location.pathname;
        }
        
        function showAddModal() {
            document.getElementById('addModal').style.display = 'block';
        }
        
        function hideAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }
        
        function deletePayment(id) {
            if (confirm('Supprimer ce paiement ?')) {
                // Implémenter la suppression
                alert('Suppression non implémentée');
            }
        }
        
        // Calcul automatique de l'année scolaire
        function calculateAnneeScolaire(dateStr) {
            const date = new Date(dateStr);
            const year = date.getFullYear();
            const month = date.getMonth() + 1;
            const day = date.getDate();
            
            if (month > 4 || (month === 4 && day >= 30)) {
                return year + '-' + (year + 1);
            } else {
                return (year - 1) + '-' + year;
            }
        }
        
        // Mettre à jour l'année scolaire quand la date change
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
            
            // Gérer le formulaire
            document.getElementById('addForm').addEventListener('submit', function(e) {
                e.preventDefault();
                // Implémenter l'ajout
                alert('Ajout non implémenté');
                hideAddModal();
            });
        });
    </script>
</body>
</html>

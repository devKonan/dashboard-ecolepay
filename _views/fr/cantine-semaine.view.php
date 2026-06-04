<?php 
global $super_user;
$plats_cantine = wallet_cantine_menu::listeComplete($super_user->id_ecole);
$montant_jour_wallet = wallet_transactions::montantCantineWalletDuJour($super_user->id_ecole);
$today = date('Y-m-d');
$paiements_du_jour = payer::accueilPaymentInter($super_user->id_ecole, $today, $today);
$montant_jour_payer = 0;
foreach ($paiements_du_jour as $p) {
    if (stripos($p->type ?? '', 'cantine') !== false) $montant_jour_payer += $p->montant_initial ?? 0;
}
$montant_jour = $montant_jour_wallet + $montant_jour_payer;
$montant_total_wallet = wallet_transactions::totalCantineWallet($super_user->id_ecole);
$ca_cantine = payer::chiffre_daffaire_cantine($super_user->id_ecole);
$montant_total_payer = !empty($ca_cantine[0]['sum']) ? intval($ca_cantine[0]['sum']) : 0;
$montant_total = $montant_total_wallet + $montant_total_payer;
?>
<!-- ########## START: MAIN PANEL ########## -->
<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white">Gestion de la cantine</h4>
        <p class="mg-b-0 text-white-8">Plats, menus de la semaine et paiements (Wave/Orange/MTN + Wallet parent)</p>
    </div>

    <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card pd-0 bd-0 shadow-base">
                    <div class="pd-x-20 pd-t-30 pd-b-15">
                        <div class="section-alert"></div>
                        
                        <!-- Tabs principaux - Paiements en premier par défaut -->
                        <ul class="nav nav-tabs mg-b-20" role="tablist" id="cantineMainTabs">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#paiements" role="tab">
                                    <i class="fa fa-money"></i> Paiements
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#plats" role="tab">
                                    <i class="fa fa-cutlery"></i> Plats & tarifs
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#menus-semaine" role="tab">
                                    <i class="fa fa-calendar"></i> Menus de la semaine
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content" id="cantineTabContent">
                            <!-- ========== ONGLET PAIEMENTS (premier par défaut) ========== -->
                            <div class="tab-pane fade show active" id="paiements" role="tabpanel">
                                <div class="row mg-b-20">
                                    <div class="col-md-3">
                                        <div class="card bg-success bd-0">
                                            <div class="card-body pd-15">
                                                <h6 class="tx-white-8 tx-11 tx-uppercase">Montant du jour</h6>
                                                <h4 class="tx-white mg-b-0" id="stat-montant-jour"><?= number_format($montant_jour, 0, ',', ' ') ?> FCFA</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-primary bd-0">
                                            <div class="card-body pd-15">
                                                <h6 class="tx-white-8 tx-11 tx-uppercase">Total cantine</h6>
                                                <h4 class="tx-white mg-b-0" id="stat-montant-total"><?= number_format($montant_total, 0, ',', ' ') ?> FCFA</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card card-body bg-light mg-b-20">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <label class="form-control-label">Date début</label>
                                            <input type="date" class="form-control" id="filter-date-debut" value="<?= date('Y-m-01') ?>">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-control-label">Date fin</label>
                                            <input type="date" class="form-control" id="filter-date-fin" value="<?= date('Y-m-d') ?>">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-control-label">Plat</label>
                                            <select class="form-control" id="filter-plat">
                                                <option value="">Tous les plats</option>
                                                <?php foreach (wallet_cantine_menu::listeByEcole($super_user->id_ecole) as $p): ?>
                                                <option value="<?= $p->id ?>"><?= htmlspecialchars($p->nom) ?></option>
                                                <?php endforeach ?>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-control-label">Source</label>
                                            <select class="form-control" id="filter-source">
                                                <option value="all">Toutes</option>
                                                <option value="wallet">Wallet parent</option>
                                                <option value="payer">Wave/Orange/MTN</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-control-label">Recherche</label>
                                            <input type="text" class="form-control" id="filter-recherche" placeholder="Élève, parent...">
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-info btn-block" id="btn-filter-cantine">
                                                <i class="fa fa-search"></i> Filtrer
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="table-paiements-cantine">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Élève</th>
                                                <th>Parent</th>
                                                <th>Classe</th>
                                                <th>Plats</th>
                                                <th>Montant</th>
                                                <th>Mode</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody-paiements-cantine">
                                            <tr><td colspan="7" class="text-center text-muted">Chargement...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- ========== ONGLET PLATS ========== -->
                            <div class="tab-pane fade" id="plats" role="tabpanel">
                                <div class="d-flex justify-content-between align-items-center mg-b-20">
                                    <h5 class="tx-gray-800 mg-b-0">Plats de cantine (pour débit wallet)</h5>
                                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#addPlatModal">
                                        <i class="fa fa-plus"></i> Ajouter un plat
                                    </button>
                                </div>
                                <p class="tx-12 text-muted mg-b-15">Ces plats sont utilisés par l'app ecolepay_business lors du scan QR pour prélever le wallet du parent.</p>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Plat</th>
                                                <th>Prix (FCFA)</th>
                                                <th>Statut</th>
                                                <th style="width:120px">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($plats_cantine)): ?>
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted py-4">
                                                        <i class="fa fa-info-circle"></i> Aucun plat défini. Cliquez sur "Ajouter un plat" pour commencer.
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach ($plats_cantine as $plat): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($plat->nom) ?></td>
                                                    <td><?= number_format($plat->prix, 0, ',', ' ') ?> FCFA</td>
                                                    <td>
                                                        <span class="badge badge-<?= $plat->actif ? 'success' : 'secondary' ?>">
                                                            <?= $plat->actif ? 'Actif' : 'Inactif' ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-primary btn-xs" onclick="editPlat(<?= $plat->id ?>, '<?= htmlspecialchars(addslashes($plat->nom)) ?>', <?= $plat->prix ?>, <?= $plat->actif ?>)">
                                                            <i class="fa fa-edit"></i>
                                                        </button>
                                                        <span onclick="deleted('<?= $plat->id ?>','delete_wallet_cantine_menu')">
                                                            <button class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <?php endforeach ?>
                                            <?php endif ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Modal Ajout plat -->
                                <div id="addPlatModal" class="modal fade">
                                    <div class="modal-dialog" role="document">
                                        <form action="add_wallet_cantine_menu" class="add_wallet_cantine_menu" method="post">
                                            <div class="modal-content">
                                                <div class="modal-header bg-success">
                                                    <h6 class="tx-14 mg-b-0 tx-uppercase tx-white tx-bold">Ajouter un plat</h6>
                                                    <button type="button" class="close tx-white" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Nom du plat <span class="tx-danger">*</span></label>
                                                        <input type="text" class="form-control" name="nom" required placeholder="Ex: Riz au gras">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Prix (FCFA) <span class="tx-danger">*</span></label>
                                                        <input type="number" class="form-control" name="prix" min="0" step="1" required placeholder="1500">
                                                    </div>
                                                    <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-success" id="add_wallet_cantine_menu">Enregistrer</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Modifier plat -->
                                <div id="editPlatModal" class="modal fade">
                                    <div class="modal-dialog" role="document">
                                        <form action="update_wallet_cantine_menu" class="update_wallet_cantine_menu" method="post">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary">
                                                    <h6 class="tx-14 mg-b-0 tx-uppercase tx-white tx-bold">Modifier le plat</h6>
                                                    <button type="button" class="close tx-white" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="id" id="edit_plat_id">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Nom du plat</label>
                                                        <input type="text" class="form-control" name="nom" id="edit_plat_nom" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Prix (FCFA)</label>
                                                        <input type="number" class="form-control" name="prix" id="edit_plat_prix" min="0" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" name="actif" id="edit_plat_actif" value="1">
                                                            <label class="custom-control-label" for="edit_plat_actif">Actif</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-primary" id="update_wallet_cantine_menu">Modifier</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- ========== ONGLET MENUS SEMAINE ========== -->
                            <div class="tab-pane fade" id="menus-semaine" role="tabpanel">
                                <ul class="nav nav-pills mg-b-15">
                                    <?php $jours_semaine = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi'];
                                    foreach ($jours_semaine as $i => $jour): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $i === 0 ? 'active' : '' ?>" data-toggle="tab" href="#<?= strtolower($jour) ?>"><?= $jour ?></a>
                                    </li>
                                    <?php endforeach ?>
                                </ul>
                                <div class="tab-content">
                                    <?php $active = true;
                                    foreach ($jours_semaine as $jour):
                                        $menus = tb_cantine_semaine::ListeMenus($super_user->id_ecole, $jour);
                                    ?>
                                    <div class="tab-pane fade <?= $active ? 'show active' : '' ?>" id="<?= strtolower($jour) ?>">
                                        <div class="d-flex justify-content-between align-items-center mg-b-10">
                                            <h6 class="mg-b-0">Menu du <?= $jour ?></h6>
                                            <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#addMenu_<?= $jour ?>">
                                                <i class="fa fa-plus"></i> Ajouter
                                            </button>
                                        </div>
                                        <table class="table table-sm table-bordered">
                                            <thead><tr><th>Menu</th><th>Date</th><th>Action</th></tr></thead>
                                            <tbody>
                                                <?php if (empty($menus)): ?>
                                                <tr><td colspan="3" class="text-center text-muted">Aucun menu</td></tr>
                                                <?php else: foreach ($menus as $menu): ?>
                                                <tr>
                                                    <td><?= nl2br(htmlspecialchars($menu->menu)) ?></td>
                                                    <td><?= date('d/m/Y H:i', strtotime($menu->date_add)) ?></td>
                                                    <td>
                                                        <button class="btn btn-primary btn-xs" onclick="editMenu(<?= $menu->id ?>)"><i class="fa fa-edit"></i></button>
                                                        <span onclick="deleted('<?= $menu->id ?>','delete_tb_cantine_semaine')">
                                                            <button class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <?php endforeach; endif ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php 
                                    $active = false;
                                    endforeach ?>
                                </div>
                                <?php foreach ($jours_semaine as $jour): ?>
                                <div id="addMenu_<?= $jour ?>" class="modal fade">
                                    <div class="modal-dialog modal-lg">
                                        <form action="add_tb_cantine_semaine" class="add_tb_cantine_semaine" method="post">
                                            <div class="modal-content">
                                                <div class="modal-header bg-success">
                                                    <h6 class="tx-14 mg-b-0 tx-white tx-bold">Menu - <?= $jour ?></h6>
                                                    <button type="button" class="close tx-white" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Menu</label>
                                                        <textarea class="form-control" name="menu" rows="5" required></textarea>
                                                    </div>
                                                    <input type="hidden" name="jour" value="<?= $jour ?>">
                                                    <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-success" id="add_tb_cantine_semaine">Enregistrer</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <?php endforeach ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Corriger l'affichage des onglets - masquer le contenu inactif (évite le cumul sous les autres onglets) */
#cantineTabContent > .tab-pane {
    display: none !important;
}
#cantineTabContent > .tab-pane.active,
#cantineTabContent > .tab-pane.show {
    display: block !important;
}
</style>

<script>
var idEcole = <?= $super_user->id_ecole ?>;

function editMenu(id) { window.location.href = 'edit-cantine-semaine-' + id; }

function editPlat(id, nom, prix, actif) {
    $('#edit_plat_id').val(id);
    $('#edit_plat_nom').val(nom);
    $('#edit_plat_prix').val(prix);
    $('#edit_plat_actif').prop('checked', actif == 1);
    $('#editPlatModal').modal('show');
}

function loadCantinePayments() {
    var params = {
        id_ecole: idEcole,
        date_debut: $('#filter-date-debut').val(),
        date_fin: $('#filter-date-fin').val(),
        recherche: $('#filter-recherche').val(),
        id_plat: $('#filter-plat').val() || '',
        source: $('#filter-source').val()
    };
    $('#tbody-paiements-cantine').html('<tr><td colspan="7" class="text-center"><i class="fa fa-spinner fa-spin"></i> Chargement...</td></tr>');
    $.get('ajax/filter_cantine_payments.php', params, function(res) {
        if (res.success) {
            var html = '';
            if (res.payments.length === 0) {
                html = '<tr><td colspan="7" class="text-center text-muted">Aucun paiement trouvé</td></tr>';
            } else {
                res.payments.forEach(function(p) {
                    var platsStr = '-';
                    if (p.plats && p.plats.length) {
                        platsStr = p.plats.map(function(x) { return (x.nom || x.name || '') + ' (' + (x.prix || x.amount || '') + ' F)'; }).join(', ');
                    }
                    html += '<tr><td>' + (p.date ? p.date.substring(0, 16).replace('T', ' ') : '-') + '</td>';
                    html += '<td>' + (p.eleve_nom || '-') + '</td><td>' + (p.parent_nom || '-') + '</td>';
                    html += '<td>' + (p.classe || '-') + '</td><td><small>' + platsStr + '</small></td>';
                    html += '<td>' + (p.montant || 0).toLocaleString('fr-FR') + ' F</td>';
                    html += '<td><span class="badge badge-' + (p.source === 'wallet' ? 'info' : 'secondary') + '">' + (p.mode_paiement || p.source) + '</span></td></tr>';
                });
            }
            $('#tbody-paiements-cantine').html(html);
            $('#stat-montant-jour').text((res.totals.montant_jour || 0).toLocaleString('fr-FR') + ' FCFA');
            $('#stat-montant-total').text((res.totals.montant_total_periode || 0).toLocaleString('fr-FR') + ' FCFA');
        } else {
            $('#tbody-paiements-cantine').html('<tr><td colspan="7" class="text-center text-danger">' + (res.message || 'Erreur') + '</td></tr>');
        }
    }, 'json').fail(function() {
        $('#tbody-paiements-cantine').html('<tr><td colspan="7" class="text-center text-danger">Erreur de chargement</td></tr>');
    });
}

$(function() {
    // Paiements est l'onglet par défaut - charger au démarrage
    loadCantinePayments();
    // Recharger si on revient sur l'onglet Paiements
    $('a[href="#paiements"]').on('shown.bs.tab', function() { loadCantinePayments(); });
    $('#btn-filter-cantine').on('click', loadCantinePayments);
});
</script>

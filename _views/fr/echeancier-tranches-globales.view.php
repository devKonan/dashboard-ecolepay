<?php
global $super_user, $db;
$id_ecole = (int) $super_user->id_ecole;

require_once(dirname(__DIR__, 2) . '/_functions/academic_year_helper.php');

$annee_scolaire = getAnneeScolaire();
$all_classes    = classes::ListeClasses($id_ecole);

$types_disponibles = [
    'Scolarite'        => 'Scolarité',
    'Inscription'      => 'Inscription',
    'Cantine'          => 'Cantine',
    'Transport'        => 'Transport',
    'Internat'         => 'Internat',
    'Kits Scolaires'   => 'Kits Scolaires',
    'Uniformes'        => 'Uniformes',
    'Autres paiements' => 'Autres paiements',
];
?>

<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white">
            <i class="fa fa-calendar-check-o mg-r-8"></i> Échéancier — Tranches Globales
        </h4>
        <p class="mg-b-0 tx-white-8 tx-13">Définissez les tranches de paiement par classe et type. Elles s'appliquent automatiquement à tous les élèves.</p>
    </div>

    <div class="br-pagebody pd-x-20 pd-t-20">
        <!-- Sélecteur classe / type / année -->
        <div class="card pd-20 mg-b-20">
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="tx-12 tx-gray-600 tx-uppercase tx-semibold">Classe</label>
                    <select id="sel_classe" class="form-control">
                        <option value="">— Sélectionner —</option>
                        <?php foreach ($all_classes as $c): ?>
                            <option value="<?= htmlspecialchars($c->classe) ?>"><?= htmlspecialchars($c->classe) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label class="tx-12 tx-gray-600 tx-uppercase tx-semibold">Type de frais</label>
                    <select id="sel_type" class="form-control">
                        <option value="">— Sélectionner —</option>
                        <?php foreach ($types_disponibles as $val => $label): ?>
                            <option value="<?= htmlspecialchars($val) ?>"><?= htmlspecialchars($label) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label class="tx-12 tx-gray-600 tx-uppercase tx-semibold">Année scolaire</label>
                    <input type="text" id="sel_annee" class="form-control" value="<?= htmlspecialchars($annee_scolaire) ?>" readonly style="background:#f8f9fa;">
                </div>
                <div class="form-group col-md-3 d-flex align-items-end">
                    <button class="btn btn-info btn-block" id="btn_charger">
                        <i class="fa fa-search mg-r-5"></i> Charger / Créer
                    </button>
                </div>
            </div>
        </div>

        <!-- Zone de saisie des tranches (cachée jusqu'au chargement) -->
        <div id="zone_tranches" style="display:none;">
            <div class="card pd-20">
                <div class="d-flex align-items-center justify-content-between mg-b-15">
                    <h5 class="mg-b-0 tx-gray-800">
                        Tranches pour <strong id="lbl_classe"></strong> — <strong id="lbl_type"></strong>
                        <span class="tx-13 tx-gray-500">(<span id="lbl_annee"></span>)</span>
                    </h5>
                    <button class="btn btn-success btn-sm" id="btn_add_tranche">
                        <i class="fa fa-plus mg-r-5"></i> Ajouter une tranche
                    </button>
                </div>

                <div class="table-wrapper">
                    <table class="table" id="table_tranches">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Libellé</th>
                                <th>Montant (FCFA)</th>
                                <th>Date d'échéance</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="tbody_tranches">
                        </tbody>
                    </table>
                </div>

                <div id="zone_total" class="tx-right tx-13 tx-gray-600 mg-b-10" style="display:none;">
                    Total : <strong id="lbl_total">0</strong> FCFA
                </div>

                <div class="d-flex gap-10 mg-t-15" style="gap:10px;">
                    <button class="btn btn-primary" id="btn_sauvegarder">
                        <i class="fa fa-save mg-r-5"></i> Sauvegarder les tranches
                    </button>
                    <button class="btn btn-warning" id="btn_appliquer_tous">
                        <i class="fa fa-users mg-r-5"></i> Sauvegarder et appliquer à tous les élèves
                    </button>
                </div>
                <div class="section-alert mg-t-10"></div>
            </div>
        </div>

    </div><!-- br-pagebody -->
</div><!-- br-mainpanel -->

<!-- Modal de confirmation appliquer à tous -->
<div class="modal fade" id="modalConfirmAppliquer" tabindex="-1" role="dialog" aria-labelledby="modalConfirmAppliquerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="modalConfirmAppliquerLabel">
                    <i class="fa fa-exclamation-triangle mg-r-8"></i> Confirmation requise
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mg-b-5">Cette action va <strong>remplacer les tranches en attente</strong> de <strong>TOUS les élèves</strong> de la classe <strong id="modal_lbl_classe"></strong> pour le type <strong id="modal_lbl_type"></strong>.</p>
                <p class="tx-danger mg-b-0"><i class="fa fa-info-circle mg-r-5"></i>Les tranches déjà payées ne seront pas touchées.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-warning" id="btn_confirm_appliquer">
                    <i class="fa fa-check mg-r-5"></i> Oui, appliquer à tous
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const ECOLE_ID   = <?= $id_ecole ?>;
const BASE_URL   = window.location.pathname.replace(/\/[^/]+$/, '/');

let trancheCount = 0;

// ─── Ligne de tranche ───────────────────────────────────────────────────────
function addTrancheLine(data = {}) {
    trancheCount++;
    const n    = trancheCount;
    const lib  = data.libelle      || '';
    const mont = data.montant      || '';
    const date = data.date_echeance || '';

    const tr = document.createElement('tr');
    tr.dataset.row = n;
    tr.innerHTML = `
        <td class="tx-bold">${n}</td>
        <td><input type="text" name="libelle[]" class="form-control form-control-sm" value="${lib}" placeholder="Ex: 1er versement"></td>
        <td><input type="number" name="montant[]" class="form-control form-control-sm tranche-montant" value="${mont}" min="0" step="1" placeholder="0"></td>
        <td><input type="date"   name="date_echeance[]" class="form-control form-control-sm" value="${date}" required></td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeTranche(this)">
                <i class="fa fa-trash"></i>
            </button>
        </td>`;
    document.getElementById('tbody_tranches').appendChild(tr);
    updateTotal();
}

function removeTranche(btn) {
    btn.closest('tr').remove();
    renumberRows();
    updateTotal();
}

function renumberRows() {
    document.querySelectorAll('#tbody_tranches tr').forEach((tr, i) => {
        tr.querySelector('td:first-child').textContent = i + 1;
    });
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('.tranche-montant').forEach(inp => {
        total += parseInt(inp.value || 0);
    });
    document.getElementById('lbl_total').textContent = total.toLocaleString('fr-FR');
    document.getElementById('zone_total').style.display = total > 0 ? 'block' : 'none';
}

document.addEventListener('input', function(e) {
    if (e.target.classList.contains('tranche-montant')) updateTotal();
});

// ─── Charger les tranches existantes ────────────────────────────────────────
function chargerTranches(classe, type, annee) {
    document.getElementById('lbl_classe').textContent = classe;
    document.getElementById('lbl_type').textContent   = type;
    document.getElementById('lbl_annee').textContent  = annee;

    fetch(`get_tarifs_tranches?classe=${encodeURIComponent(classe)}&type=${encodeURIComponent(type)}&annee_scolaire=${encodeURIComponent(annee)}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('tbody_tranches').innerHTML = '';
            trancheCount = 0;

            if (data.status === 'success' && data.tranches.length > 0) {
                data.tranches.forEach(t => addTrancheLine(t));
            } else {
                addTrancheLine();
            }
            document.getElementById('zone_tranches').style.display = 'block';
            updateTotal();
        })
        .catch(() => {
            document.getElementById('tbody_tranches').innerHTML = '';
            trancheCount = 0;
            addTrancheLine();
            document.getElementById('zone_tranches').style.display = 'block';
        });
}

document.getElementById('btn_charger').addEventListener('click', function() {
    const classe = document.getElementById('sel_classe').value;
    const type   = document.getElementById('sel_type').value;
    const annee  = document.getElementById('sel_annee').value;

    if (!classe || !type) {
        alert('Veuillez sélectionner une classe et un type de frais.');
        return;
    }
    chargerTranches(classe, type, annee);
});

document.getElementById('btn_add_tranche').addEventListener('click', () => addTrancheLine());

// ─── Sauvegarder ────────────────────────────────────────────────────────────
function doSave(appliquerTous) {
    const classe = document.getElementById('sel_classe').value;
    const type   = document.getElementById('sel_type').value;
    const annee  = document.getElementById('sel_annee').value;

    const libelles = [...document.querySelectorAll('input[name="libelle[]"]')].map(i => i.value);
    const montants = [...document.querySelectorAll('input[name="montant[]"]')].map(i => i.value);
    const dates    = [...document.querySelectorAll('input[name="date_echeance[]"]')].map(i => i.value);

    const body = new URLSearchParams();
    body.append('classe', classe);
    body.append('type', type);
    body.append('annee_scolaire', annee);
    body.append('appliquer_tous', appliquerTous ? '1' : '0');
    libelles.forEach(v  => body.append('libelle[]', v));
    montants.forEach(v  => body.append('montant[]', v));
    dates.forEach(v     => body.append('date_echeance[]', v));

    const btnSave = document.getElementById('btn_sauvegarder');
    btnSave.disabled = true;
    btnSave.innerHTML = '<i class="fa fa-spinner fa-spin mg-r-5"></i> Enregistrement...';

    fetch('save_tarifs_tranches', { method: 'POST', body })
        .then(r => r.json())
        .then(data => {
            btnSave.disabled = false;
            btnSave.innerHTML = '<i class="fa fa-save mg-r-5"></i> Sauvegarder les tranches';
            const alert_div = document.querySelector('.section-alert');
            const cls = data.status === 'success' ? 'alert-success' : 'alert-danger';
            alert_div.innerHTML = `<div class="alert ${cls}">${data.message}</div>`;
            setTimeout(() => alert_div.innerHTML = '', 5000);
            if (data.status === 'success') {
                chargerTranches(classe, type, annee);
            }
        })
        .catch(() => {
            btnSave.disabled = false;
            btnSave.innerHTML = '<i class="fa fa-save mg-r-5"></i> Sauvegarder les tranches';
        });
}

document.getElementById('btn_sauvegarder').addEventListener('click', () => doSave(false));

document.getElementById('btn_appliquer_tous').addEventListener('click', function() {
    const classe = document.getElementById('sel_classe').value;
    const type   = document.getElementById('sel_type').value;
    if (!classe || !type) {
        alert('Veuillez sélectionner une classe et un type de frais.');
        return;
    }
    document.getElementById('modal_lbl_classe').textContent = classe;
    document.getElementById('modal_lbl_type').textContent   = type;
    $('#modalConfirmAppliquer').modal('show');
});

document.getElementById('btn_confirm_appliquer').addEventListener('click', function() {
    $('#modalConfirmAppliquer').modal('hide');
    doSave(true);
});
</script>

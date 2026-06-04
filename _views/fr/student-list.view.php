<?php
global $super_user;
// Une seule requête pour récupérer tous les élèves en retard
$eleves_en_retard = tb_eleve_tranches::elevesEnRetard($super_user->id_ecole);
?>
<!-- ########## START: MAIN PANEL ########## -->
<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white">Base de données</h4>
    </div><!-- d-flex -->

    <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card pd-0 bd-0 shadow-base">
                    <div class="pd-x-20 pd-t-30 pd-b-15">
                        <div class="d-flex align-items-center justify-content-between mg-b-20">
                            <h5 class="tx-gray-800 mg-b-5">Nouvelle inscription <a href="inscription"><button
                                        class="btn btn-info btn-sm"><i class="fa fa-plus"></i></button></a></h5>
                            <div>
                                <button type="button" class="btn btn-warning mg-r-5" data-toggle="modal"
                                    data-target="#promotionGlobaleModal">
                                    <i class="fa fa-arrow-circle-up"></i> Promotion globale
                                </button>
                                <button type="button" class="btn btn-success mg-r-5" data-toggle="modal"
                                    data-target="#bulkImportModal">
                                    <i class="fa fa-upload"></i> Bulk Import
                                </button>
                                <a href="export_eleves_csv" class="btn btn-info mg-r-5">
                                    <i class="fa fa-file-export"></i> Exporter les élèves
                                </a>
                                <a href="download_template_tb_lkmdigital?format=csv" class="btn btn-primary">
                                    <i class="fa fa-download"></i> Télécharger le modèle
                                </a>
                            </div>
                        </div><!-- d-flex -->
                        <div class="section-alert"></div>
                        <div class="table-wrapper">
                            <table id="datatable1" class="table display table-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th class="wd-15p">Nom</th>
                                        <th class="wd-15p">Prénom(s)</th>
                                        <th class="wd-10p">Date de naissance</th>
                                        <th class="wd-10p">Classe</th>
                                        <th class="wd-10p">Tél. parent</th>
                                        <th class="wd-10p">Tél. parent 2</th>
                                        <th class="wd-10p">Affectation</th>
                                        <th class="wd-10p">Situation à date</th>
                                        <th class="wd-15p">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="body-dashboard">
                                    <?php foreach (tb_lkmdigital::ListeEleves($super_user->id_ecole) as $eleve):
                                        $en_retard = isset($eleves_en_retard[$eleve->id]);
                                    ?>
                                        <tr>
                                            <td><?= htmlspecialchars($eleve->nom) ?></td>
                                            <td><?= htmlspecialchars($eleve->prenom) ?></td>
                                            <td><?= htmlspecialchars($eleve->date_naissance) ?></td>
                                            <td><?= htmlspecialchars($eleve->classe) ?></td>
                                            <td><?= htmlspecialchars($eleve->telephone) ?></td>
                                            <td>
                                                <?php if (!empty($eleve->telephone2)): ?>
                                                    <?= htmlspecialchars($eleve->telephone2) ?>
                                                <?php else: ?>
                                                    <span class="tx-gray-400">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (($eleve->affectation ?? 'non_affecte') === 'affecte'): ?>
                                                    <span class="badge badge-primary" style="font-size: 12px; padding: 5px 12px;"><i class="fa fa-check"></i> Affecté</span>
                                                <?php else: ?>
                                                    <span class="badge badge-warning" style="font-size: 12px; padding: 5px 12px;"><i class="fa fa-minus-circle"></i> Non affecté</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($en_retard): ?>
                                                    <span class="badge badge-danger" style="font-size: 12px; padding: 5px 12px;"><i class="fa fa-times-circle"></i> En retard</span>
                                                <?php else: ?>
                                                    <span class="badge badge-success" style="font-size: 12px; padding: 5px 12px;"><i class="fa fa-check-circle"></i> À jour</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="edit-student-<?= $eleve->id ?>"><button type="button" class="btn btn-primary btn-sm">Modifier</button></a>
                                                &nbsp;
                                                <i onclick="deleted('<?= $eleve->id ?>','delete_tb_lkmdigital')"><button type="button" class="btn btn-danger btn-sm">Supprimer</button></i>
                                                &nbsp;
                                                <button type="button" class="btn btn-secondary btn-sm btn-qr-eleve" data-id="<?= (int)$eleve->id ?>" data-name="<?= htmlspecialchars($eleve->nom . ' ' . $eleve->prenom, ENT_QUOTES, 'UTF-8') ?>">
                                                    <i class="fa fa-qrcode"></i> QR code
                                                </button>
                                                &nbsp;
                                                <button type="button" class="btn btn-success btn-sm btn-promouvoir" data-id="<?= (int)$eleve->id ?>" data-nom="<?= htmlspecialchars($eleve->nom . ' ' . $eleve->prenom, ENT_QUOTES, 'UTF-8') ?>" data-classe="<?= htmlspecialchars($eleve->classe, ENT_QUOTES, 'UTF-8') ?>" data-toggle="modal" data-target="#promouvoirModal">
                                                    <i class="fa fa-arrow-up"></i> Promouvoir
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div><!-- table-wrapper -->
                    </div>
                </div><!-- card -->

            </div><!-- col-9 -->
        </div><!-- row -->
    </div><!-- br-pagebody -->
</div><!-- br-mainpanel -->

<!-- Modal Bulk Import -->
<div id="bulkImportModal" class="modal fade">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="tx-14 mg-b-0 tx-uppercase tx-white tx-bold">Import en masse des élèves</h6>
                <button type="button" class="close tx-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="bulkImportForm" class="bulk_import_tb_lkmdigital" action="bulk_import_tb_lkmdigital" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i>
                        <strong>Instructions :</strong> Téléchargez d'abord le modèle, remplissez-le avec les données de
                        vos élèves, puis importez-le ici.
                        <br><small>Formats acceptés : CSV ou Excel (.xlsx, .xls)</small>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label tx-bold tx-black">Fichier à importer <span
                                class="tx-danger">*</span></label>
                        <input type="file" class="form-control" name="import_file" accept=".csv,.xlsx,.xls" required>
                        <small class="form-text text-muted">Sélectionnez un fichier CSV ou Excel</small>
                    </div>
                    <div id="importPreview" class="mg-t-20" style="display:none;">
                        <h6 class="tx-bold">Aperçu des données :</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead id="previewHead"></thead>
                                <tbody id="previewBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success" id="bulk_import_tb_lkmdigital">
                        <i class="fa fa-upload"></i> Importer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal QR Code élève -->
<div id="qrCodeModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 320px;">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="tx-14 mg-b-0 tx-uppercase tx-white tx-bold">QR Code élève</h6>
                <button type="button" class="close tx-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p id="qrModalEleveName" class="tx-bold mg-b-15"></p>
                <img id="qrModalImage" src="" alt="QR Code" class="img-fluid" style="max-width: 250px;">
                <p class="tx-11 text-muted mg-t-10 mg-b-0">Scannable par l'app Ecolepay Business</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-info" id="qrDownloadBtn">
                    <i class="fa fa-download"></i> Télécharger PNG
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Promouvoir élève -->
<div id="promouvoirModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="tx-14 mg-b-0 tx-uppercase tx-white tx-bold">Promouvoir l'élève</h6>
                <button type="button" class="close tx-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="promouvoirForm" action="promouvoir_tb_lkmdigital" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id_eleve" id="promo_id_eleve">
                    <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">

                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i>
                        <strong>Élève :</strong> <span id="promo_nom_eleve"></span><br>
                        <strong>Classe actuelle :</strong> <span id="promo_classe_actuelle"></span>
                    </div>

                    <div class="form-group">
                        <label class="form-control-label tx-bold tx-black">Nouvelle classe <span class="tx-danger">*</span></label>
                        <select name="nouvelle_classe" class="form-control" required>
                            <option value="">Sélectionnez la nouvelle classe</option>
                            <?php foreach (classes::ListeClasses($super_user->id_ecole) as $classe) : ?>
                                <option value="<?= htmlspecialchars($classe->classe) ?>">
                                    <?= htmlspecialchars($classe->classe) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="form-group mg-t-15">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="confirmPromo" required>
                            <label class="custom-control-label" for="confirmPromo">
                                Je confirme la promotion de cet élève en classe supérieure
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-check"></i> Confirmer la promotion
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Promotion Globale -->
<div id="promotionGlobaleModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="max-width: 900px;">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="tx-14 mg-b-0 tx-uppercase tx-white tx-bold"><i class="fa fa-arrow-circle-up"></i> Promotion globale des élèves</h6>
                <button type="button" class="close tx-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="promotionGlobaleForm" action="promotion_globale_tb_lkmdigital" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">

                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i>
                        <strong>Instructions :</strong><br>
                        - <strong>Promotion :</strong> Les élèves passent en classe supérieure<br>
                        - <strong>Sortie :</strong> Les élèves de la dernière classe seront supprimés du système
                    </div>

                    <?php
                    $liste_classes = classes::ListeClasses($super_user->id_ecole);
                    $classes_array = array_map(function($c) { return $c->classe; }, $liste_classes);
                    sort($classes_array);

                    // Définir explicitement les classes de sortie (fin de cycle)
                    // Ces classes auront le bouton "Supprimer" au lieu de "Promouvoir"
                    $classes_sortie = ['CM2', '3ème', 'Tle', 'Terminale', 'TL'];

                    // Préparer les données des élèves pour le JS
                    $eleves_data = [];
                    foreach (tb_lkmdigital::ListeEleves($super_user->id_ecole) as $eleve):
                        $eleves_data[] = [
                            'id' => $eleve->id,
                            'nom' => $eleve->nom,
                            'prenom' => $eleve->prenom,
                            'classe' => $eleve->classe
                        ];
                    endforeach;
                    ?>

                    <div class="row mg-b-20">
                        <!-- Sélection de la classe source -->
                        <div class="col-md-6">
                            <label class="form-control-label tx-bold tx-black mg-b-5">
                                <i class="fa fa-search tx-primary"></i> Classe à promouvoir
                            </label>
                            <select id="classeSource" class="form-control" data-placeholder="Sélectionnez une classe">
                                <option value="">-- Choisir une classe --</option>
                                <?php foreach ($classes_array as $classe): ?>
                                    <option value="<?= htmlspecialchars($classe) ?>"><?= htmlspecialchars($classe) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Sélectionnez la classe dont vous voulez promouvoir les élèves</small>
                        </div>

                        <!-- Sélection de la classe destination -->
                        <div class="col-md-6" id="destContainer" style="display:none;">
                            <label class="form-control-label tx-bold tx-black mg-b-5">
                                <i class="fa fa-arrow-circle-up tx-success"></i> Nouvelle classe
                            </label>
                            <select id="classeDestination" name="classe_destination" class="form-control" required>
                                <option value="">-- Choisir la nouvelle classe --</option>
                                <?php foreach ($classes_array as $classe): ?>
                                    <option value="<?= htmlspecialchars($classe) ?>"><?= htmlspecialchars($classe) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Classe de destination pour les élèves sélectionnés</small>
                            <div id="sortieWarning" class="alert alert-warning tx-12 mg-t-10" style="display:none;">
                                <i class="fa fa-exclamation-triangle"></i> Les élèves de <strong><?= htmlspecialchars($derniere_classe) ?></strong> seront supprimés du système
                            </div>
                        </div>
                    </div>

                    <!-- Zone d'affichage des élèves trouvés -->
                    <div id="elevesContainer" style="display:none;">
                        <div class="d-flex justify-content-between align-items-center mg-b-10">
                            <h6 class="tx-bold mg-b-0">
                                <i class="fa fa-users tx-primary"></i> Élèves : <span id="countElevesTrouves" class="badge badge-primary">0</span>
                                &nbsp;<span class="tx-13 tx-normal text-muted">sélectionnés : <span id="countElevesSelectionnes" class="badge badge-success">0</span></span>
                            </h6>
                            <label style="cursor:pointer;margin-bottom:0;">
                                <input type="checkbox" id="selectAllElevesClasse" checked style="margin-right:5px;cursor:pointer;">
                                <span class="tx-bold">Tout sélectionner / désélectionner</span>
                            </label>
                        </div>

                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 4px;">
                            <table class="table table-sm table-bordered table-hover mg-b-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="wd-5p text-center">Sél.</th>
                                        <th>Nom</th>
                                        <th>Prénom(s)</th>
                                        <th class="wd-20p">Classe actuelle</th>
                                    </tr>
                                </thead>
                                <tbody id="listeElevesClasse">
                                    <!-- Rempli dynamiquement par JS -->
                                </tbody>
                            </table>
                        </div>

                        <div id="elevesSelectionnesContainer" class="mg-t-10">
                            <input type="hidden" name="eleves_selectionnes" id="elevesSelectionnesInput" value="">
                        </div>
                    </div>

                    <div id="noElevesMessage" class="alert alert-secondary text-center" style="display:none;">
                        <i class="fa fa-info-circle"></i> Aucun élève trouvé dans cette classe
                    </div>

                    <!-- Zone de confirmation avec style adaptatif -->
                    <div id="confirmationZone" class="mg-t-20" style="display:none;">
                        <div class="alert alert-warning" style="border: 2px solid #ffc107; background-color: #fff3cd;">
                            <div class="custom-control custom-checkbox" style="padding-left: 1.5rem;">
                                <input type="checkbox" class="custom-control-input" id="confirmPromotionGlobale" required style="transform: scale(1.3); margin-left: -1.5rem;">
                                <label class="custom-control-label tx-bold" for="confirmPromotionGlobale" style="font-size: 14px; color: #856404; cursor: pointer; margin-left: 5px;">
                                    <i class="fa fa-exclamation-circle"></i> <span id="confirmText">Je confirme la promotion des élèves sélectionnés</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning" id="btnSubmitPromoGlobale" style="display:none;">
                        <i class="fa fa-arrow-circle-up"></i> <span id="btnText">Promouvoir</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    var jq = window.jQuery || window.$;
    if (!jq) return;
    var $ = jq;

    var _qrModalUrl = '';
    var _qrModalFileName = 'qr-eleve.png';

    // Handler spécifique pour le Bulk Import avec rapport détaillé
    $(document).on('submit', '#bulkImportForm', function(e) {
        e.preventDefault();
        var $form = $(this);
        var formData = new FormData($form[0]);
        var $btn = $form.find('button[type="submit"]');
        var btnHtml = $btn.html();

        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Import en cours...');

        $.ajax({
            type: 'POST',
            url: $form.attr('action'),
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function(result) {
                $btn.prop('disabled', false).html(btnHtml);

                // Construire le message avec le rapport détaillé
                var reportHtml = '<div style="text-align:left;max-height:300px;overflow-y:auto;">';
                reportHtml += '<h5>Rapport d\'import</h5>';
                reportHtml += '<div class="alert alert-' + (result.status === 'success' ? 'success' : (result.status === 'warning' ? 'warning' : 'danger')) + '">';
                reportHtml += '<strong>' + (result.created || 0) + '</strong> créé(s) | ';
                reportHtml += '<strong>' + (result.updated || 0) + '</strong> modifié(s) | ';
                reportHtml += '<strong>' + (result.unchanged || 0) + '</strong> inchangé(s) | ';
                reportHtml += '<strong>' + (result.errors || 0) + '</strong> erreur(s)';
                reportHtml += '</div>';

                // Afficher les détails des changements importants
                if (result.details && result.details.length > 0) {
                    reportHtml += '<table class="table table-sm table-striped table-bordered" style="font-size:12px;">';
                    reportHtml += '<thead><tr><th>Ligne</th><th>Action</th><th>Élève</th><th>Détails</th></tr></thead><tbody>';

                    var displayCount = 0;
                    result.details.forEach(function(item) {
                        if (displayCount < 20) { // Limiter à 20 lignes pour ne pas surcharger
                            var badgeClass = item.action === 'créé' ? 'success' : (item.action === 'modifié' ? 'warning' : (item.action === 'inchangé' ? 'secondary' : 'danger'));
                            var details = item.changements ? item.changements.join(', ') : (item.raison || '-');
                            var eleveName = item.eleve || '-';
                            var classe = item.classe ? ' (' + item.classe + ')' : '';

                            reportHtml += '<tr>';
                            reportHtml += '<td>' + item.ligne + '</td>';
                            reportHtml += '<td><span class="badge badge-' + badgeClass + '">' + item.action + '</span></td>';
                            reportHtml += '<td>' + eleveName + classe + '</td>';
                            reportHtml += '<td style="max-width:200px;word-break:break-word;">' + details + '</td>';
                            reportHtml += '</tr>';
                            displayCount++;
                        }
                    });

                    if (result.details.length > 20) {
                        reportHtml += '<tr><td colspan="4" class="text-center text-muted">... et ' + (result.details.length - 20) + ' autres lignes</td></tr>';
                    }

                    reportHtml += '</tbody></table>';
                }

                reportHtml += '</div>';

                // Afficher le rapport
                if (typeof swal !== 'undefined') {
                    swal({
                        title: result.status === 'success' ? 'Import réussi' : (result.status === 'warning' ? 'Import terminé avec avertissements' : 'Erreur'),
                        content: {
                            element: 'div',
                            attributes: {
                                innerHTML: reportHtml
                            }
                        },
                        buttons: {
                            confirm: {
                                text: 'OK',
                                className: 'btn btn-primary'
                            }
                        }
                    }).then(function() {
                        if (result.status === 'success' || result.updated > 0 || result.created > 0) {
                            location.reload(); // Recharger la page pour voir les changements
                        }
                    });
                } else {
                    alert(result.message);
                    if (result.status === 'success' || result.updated > 0 || result.created > 0) {
                        location.reload();
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Import error:', error);
                $btn.prop('disabled', false).html(btnHtml);
                swal('Erreur', 'Une erreur est survenue lors de l\'import', 'error');
            }
        });
    });

    function showQr(idEleve, eleveName) {
        var qrData = JSON.stringify({ id_eleve: String(idEleve) });
        _qrModalUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&format=png&data=' + encodeURIComponent(qrData);
        _qrModalFileName = 'qr-eleve-' + String(eleveName || idEleve).replace(/[^a-zA-Z0-9-_]/g, '-') + '.png';
        $('#qrModalImage').attr('src', _qrModalUrl);
        $('#qrModalEleveName').text(eleveName || '');
        $('#qrCodeModal').modal('show');
    }

    $(document).on('click', '.btn-qr-eleve', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var id = $(this).data('id');
        var name = $(this).attr('data-name') || '';
        showQr(id, name);
        return false;
    });

    var downloadBtn = document.getElementById('qrDownloadBtn');
    if (downloadBtn) {
        downloadBtn.addEventListener('click', function() {
            if (!_qrModalUrl) return;
            fetch(_qrModalUrl).then(function(r) { return r.blob(); }).then(function(blob) {
                var a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = _qrModalFileName;
                a.click();
                URL.revokeObjectURL(a.href);
            }).catch(function() {
                if (typeof swal !== 'undefined') {
                    swal('', 'Impossible de télécharger. Faites un clic droit sur le QR code puis "Enregistrer l\'image sous..."', 'info');
                } else {
                    alert('Faites un clic droit sur le QR code puis "Enregistrer l\'image sous..."');
                }
            });
        });
    }

    // Handler pour le bouton Promouvoir
    $(document).on('click', '.btn-promouvoir', function() {
        var id = $(this).data('id');
        var nom = $(this).data('nom');
        var classe = $(this).data('classe');

        $('#promo_id_eleve').val(id);
        $('#promo_nom_eleve').text(nom);
        $('#promo_classe_actuelle').text(classe);

        // Réinitialiser la checkbox de confirmation
        $('#confirmPromo').prop('checked', false);
    });

    // Handler pour le formulaire de promotion
    $(document).on('submit', '#promouvoirForm', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        var btnHtml = $btn.html();

        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Traitement...');

        $.ajax({
            type: 'POST',
            url: $form.attr('action'),
            data: $form.serialize(),
            dataType: 'json',
            success: function(result) {
                $btn.prop('disabled', false).html(btnHtml);

                if (result.status === 'success') {
                    $('#promouvoirModal').modal('hide');
                    if (typeof swal !== 'undefined') {
                        swal({
                            title: 'Succès',
                            text: result.message,
                            icon: 'success',
                            buttons: {
                                confirm: {
                                    text: 'OK',
                                    className: 'btn btn-success'
                                }
                            }
                        }).then(function() {
                            location.reload();
                        });
                    } else {
                        alert(result.message);
                        location.reload();
                    }
                } else {
                    if (typeof swal !== 'undefined') {
                        swal('Erreur', result.message, 'error');
                    } else {
                        alert('Erreur : ' + result.message);
                    }
                }
            },
            error: function() {
                $btn.prop('disabled', false).html(btnHtml);
                if (typeof swal !== 'undefined') {
                    swal('Erreur', 'Une erreur est survenue lors de la promotion', 'error');
                } else {
                    alert('Une erreur est survenue lors de la promotion');
                }
            }
        });
    });

    // ===== Handlers pour Promotion Globale - NOUVELLE VERSION =====
    // Données des élèves passées depuis PHP
    var allEleves = <?= json_encode($eleves_data) ?>;
    var classesArray = <?= json_encode($classes_array) ?>;
    // Classes de sortie (fin de cycle) - élèves seront supprimés
    var classesSortie = <?= json_encode($classes_sortie) ?>;

    // Quand on change la classe source
    $(document).on('change', '#classeSource', function() {
        var classeSource = $(this).val();

        if (!classeSource) {
            $('#destContainer').hide();
            $('#elevesContainer').hide();
            $('#noElevesMessage').hide();
            return;
        }

        // Afficher le conteneur de destination
        $('#destContainer').show();

        // Filtrer les élèves de cette classe
        var elevesDeLaClasse = allEleves.filter(function(e) {
            return e.classe === classeSource;
        });

        if (elevesDeLaClasse.length === 0) {
            $('#elevesContainer').hide();
            $('#noElevesMessage').show();
            return;
        }

        $('#noElevesMessage').hide();

        // Construire le tableau des élèves
        var tbodyHtml = '';
        var isClasseSortie = classesSortie.includes(classeSource);
        elevesDeLaClasse.forEach(function(eleve) {
            var rowClass = isClasseSortie ? 'table-danger' : '';
            var checkboxHtml = '<input type="checkbox" class="checkbox-eleve-classe" ' +
                              'id="eleve_classe_' + eleve.id + '" ' +
                              'value="' + eleve.id + '" ' +
                              'data-eleve-id="' + eleve.id + '" ' +
                              'data-action="' + (isClasseSortie ? 'sortie' : 'promotion') + '" checked ' +
                              'style="width:18px;height:18px;cursor:pointer;">';

            tbodyHtml += '<tr class="' + rowClass + '" style="cursor:pointer;" onclick="var cb=document.getElementById(\'eleve_classe_' + eleve.id + '\');cb.checked=!cb.checked;$(cb).trigger(\'change\');">';
            tbodyHtml += '<td class="text-center" onclick="event.stopPropagation();">' + checkboxHtml + '</td>';
            tbodyHtml += '<td>' + eleve.nom + '</td>';
            tbodyHtml += '<td>' + eleve.prenom + '</td>';
            tbodyHtml += '<td><span class="badge badge-info">' + eleve.classe + '</span></td>';
            tbodyHtml += '</tr>';
        });

        $('#listeElevesClasse').html(tbodyHtml);
        $('#countElevesTrouves').text(elevesDeLaClasse.length);
        $('#elevesContainer').show();

        // Adapter l'interface selon promotion ou sortie
        if (isClasseSortie) {
            // C'est une classe de sortie (CM2, Tle, 3eme) - SUPPRESSION
            $('#classeDestination').closest('.col-md-6').hide();
            $('#classeDestination').removeAttr('required');
            $('#btnText').html('<i class="fa fa-trash"></i> Supprimer');
            $('#btnSubmitPromoGlobale').removeClass('btn-warning').addClass('btn-danger');
            $('#confirmText').text('Je confirme la SUPPRESSION DÉFINITIVE des élèves sélectionnés');
            $('#confirmationZone .alert').removeClass('alert-warning').addClass('alert-danger').css({
                'border-color': '#dc3545',
                'background-color': '#f8d7da'
            });
            $('#confirmationZone label').css('color', '#721c24');
            $('#sortieWarning').show();
        } else {
            // C'est une promotion normale
            $('#classeDestination').closest('.col-md-6').show();
            $('#classeDestination').attr('required', 'required');
            $('#btnText').html('<i class="fa fa-arrow-circle-up"></i> Promouvoir');
            $('#btnSubmitPromoGlobale').removeClass('btn-danger').addClass('btn-warning');
            $('#confirmText').text('Je confirme la promotion des élèves sélectionnés');
            $('#confirmationZone .alert').removeClass('alert-danger').addClass('alert-warning').css({
                'border-color': '#ffc107',
                'background-color': '#fff3cd'
            });
            $('#confirmationZone label').css('color', '#856404');
            $('#sortieWarning').hide();
        }

        // Afficher la confirmation et le bouton
        $('#confirmationZone').show();
        $('#btnSubmitPromoGlobale').show();

        updateElevesSelectionnes();
    });

    // Sélectionner/désélectionner tout
    $(document).on('change', '#selectAllElevesClasse', function() {
        var isChecked = $(this).is(':checked');
        $('.checkbox-eleve-classe').prop('checked', isChecked);
        updateElevesSelectionnes();
    });

    // Mise à jour quand une checkbox individuelle change
    $(document).on('change', '.checkbox-eleve-classe', function() {
        var allChecked = $('.checkbox-eleve-classe').length === $('.checkbox-eleve-classe:checked').length;
        $('#selectAllElevesClasse').prop('checked', allChecked);
        updateElevesSelectionnes();
    });

    // Mettre à jour le champ caché avec les IDs des élèves sélectionnés
    function updateElevesSelectionnes() {
        var selectedIds = [];
        $('.checkbox-eleve-classe:checked').each(function() {
            selectedIds.push($(this).val());
        });
        $('#elevesSelectionnesInput').val(selectedIds.join(','));
        $('#countElevesSelectionnes').text(selectedIds.length);
    }

    // Compter les promotions et les sorties
    function getSelectedStats() {
        var promoCount = 0;
        var sortieCount = 0;

        $('.checkbox-eleve-classe:checked').each(function() {
            var action = $(this).data('action');
            if (action === 'sortie') {
                sortieCount++;
            } else {
                promoCount++;
            }
        });

        return { promo: promoCount, sortie: sortieCount };
    }

    // Réinitialiser le modal quand il s'ouvre
    $('#promotionGlobaleModal').on('show.bs.modal', function() {
        $('#classeSource').val('');
        $('#classeDestination').val('');
        $('#destContainer').hide();
        $('#elevesContainer').hide();
        $('#noElevesMessage').hide();
        $('#sortieWarning').hide();
        $('#confirmationZone').hide();
        $('#btnSubmitPromoGlobale').hide();
        $('#confirmPromotionGlobale').prop('checked', false);
        $('#listeElevesClasse').empty();
        $('#elevesSelectionnesInput').val('');
        $('#countElevesSelectionnes').text('0');

        // Réinitialiser les styles de la zone de confirmation
        $('#btnText').html('<i class="fa fa-arrow-circle-up"></i> Promouvoir');
        $('#btnSubmitPromoGlobale').removeClass('btn-danger').addClass('btn-warning');
        $('#confirmText').text('Je confirme la promotion des élèves sélectionnés');
        $('#confirmationZone .alert').removeClass('alert-danger').addClass('alert-warning').css({
            'border-color': '#ffc107',
            'background-color': '#fff3cd'
        });
        $('#confirmationZone label').css('color', '#856404');
    });

    // Quand la classe destination change, vérifier qu'elle est différente de la source
    $(document).on('change', '#classeDestination', function() {
        var source = $('#classeSource').val();
        var dest = $(this).val();

        if (source && dest && source === dest) {
            swal('Attention', 'La nouvelle classe doit être différente de la classe actuelle', 'warning');
            $(this).val('');
        }
    });

    // Handler pour le formulaire de promotion globale
    $(document).on('submit', '#promotionGlobaleForm', function(e) {
        e.preventDefault();

        var classeSource = $('#classeSource').val();
        var classeDest = $('#classeDestination').val();
        var elevesIds = $('#elevesSelectionnesInput').val();

        if (!classeSource) {
            swal('Attention', 'Veuillez sélectionner une classe source', 'warning');
            return false;
        }

        if (!elevesIds) {
            swal('Attention', 'Veuillez sélectionner au moins un élève', 'warning');
            return false;
        }

        var stats = getSelectedStats();

        // Si ce n'est pas une sortie (classe de sortie), vérifier la classe destination
        if (!classesSortie.includes(classeSource) && !classeDest) {
            swal('Attention', 'Veuillez sélectionner une nouvelle classe', 'warning');
            return false;
        }

        // Confirmation spéciale si des suppressions sont prévues (classe de sortie)
        if (stats.sortie > 0) {
            var confirmMessage = '⚠️ ATTENTION ⚠️\n\n' +
                stats.sortie + ' élève(s) de ' + classeSource + ' seront DÉFINITIVEMENT SUPPRIMÉS du système.\n\n' +
                'Cette action est irréversible.\n\nÊtes-vous absolument sûr de vouloir continuer ?';

            if (!confirm(confirmMessage)) {
                return false;
            }
        }

        var $form = $(this);
        var $btn = $('#btnSubmitPromoGlobale');
        var btnHtml = $btn.html();

        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Traitement en cours...');

        // Construire les données à envoyer
        var formData = {
            id_ecole: $form.find('input[name="id_ecole"]').val(),
            classe_source: classeSource,
            classe_destination: classeDest,
            eleves_ids: elevesIds
        };

        $.ajax({
            type: 'POST',
            url: $form.attr('action'),
            data: formData,
            dataType: 'json',
            success: function(result) {
                $btn.prop('disabled', false).html(btnHtml);

                if (result.status === 'success') {
                    $('#promotionGlobaleModal').modal('hide');

                    if (typeof swal !== 'undefined') {
                        swal({
                            title: 'Opération terminée',
                            text: result.message,
                            icon: 'success',
                            buttons: {
                                confirm: {
                                    text: 'OK',
                                    className: 'btn btn-success'
                                }
                            }
                        }).then(function() {
                            location.reload();
                        });
                    } else {
                        alert(result.message);
                        location.reload();
                    }
                } else {
                    if (typeof swal !== 'undefined') {
                        swal('Erreur', result.message, 'error');
                    } else {
                        alert('Erreur : ' + result.message);
                    }
                }
            },
            error: function() {
                $btn.prop('disabled', false).html(btnHtml);
                if (typeof swal !== 'undefined') {
                    swal('Erreur', 'Une erreur est survenue lors de la promotion globale', 'error');
                } else {
                    alert('Une erreur est survenue lors de la promotion globale');
                }
            }
        });
    });
});
</script>
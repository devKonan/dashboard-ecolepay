<?php
global $super_user;
$historique = notifications::ListeNotificationsEcole($super_user->id_ecole);

$parents = notifications::ParentsEcole($super_user->id_ecole);
?>
<!-- ########## START: MAIN PANEL ########## -->
<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="text-white mg-b-5">Notifications Push</h4>
        <p class="mg-b-0 text-white">Envoyez des notifications aux parents d'eleves</p>
    </div>

    <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card pd-0 bd-0 shadow-base">
                    <div class="pd-x-20 pd-t-30 pd-b-15">
                        <div class="d-flex align-items-center justify-content-between mg-b-20">
                            <h5 class="tx-gray-800 mg-b-5">Historique des notifications</h5>
                            <button data-toggle="modal" data-target="#sendNotifModal" class="btn btn-info btn-sm">
                                <i class="fa fa-paper-plane"></i> Nouvelle notification
                            </button>
                        </div>
                        <div class="section-alert"></div>
                        <div class="table-wrapper">
                            <table id="datatable1" class="table display table-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th class="wd-15p">Date</th>
                                        <th class="wd-20p">Titre</th>
                                        <th class="wd-25p">Message</th>
                                        <th class="wd-10p">Cible</th>
                                        <th class="wd-10p">Destinataires</th>
                                        <th class="wd-10p">Statut</th>
                                        <th class="wd-10p">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($historique as $notif) : ?>
                                        <tr>
                                            <td><?= date('d/m/Y H:i', strtotime($notif->date_envoi)) ?></td>
                                            <td><?= htmlspecialchars($notif->title) ?></td>
                                            <td><?= htmlspecialchars(mb_strimwidth($notif->message, 0, 80, '...')) ?></td>
                                            <td>
                                                <?php if ($notif->target === 'all') : ?>
                                                    <span class="badge badge-info">Tous</span>
                                                <?php else : ?>
                                                    <span class="badge badge-warning">Specifique</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="tx-center"><?= $notif->recipients ?></td>
                                            <td>
                                                <?php if ($notif->statut === 'sent') : ?>
                                                    <span class="badge badge-success">Envoyee</span>
                                                <?php else : ?>
                                                    <span class="badge badge-danger">Echec</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <i onclick="deleted('<?= $notif->id ?>','delete_notifications')" style="cursor:pointer">
                                                    <button type="button" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                                </i>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ########## END: MAIN PANEL ########## -->

<!-- Modal Envoi Notification -->
<div id="sendNotifModal" class="modal fade">
    <div class="modal-dialog modal-dialog-vertical-center modal-lg" role="document">
        <form class="send_notifications" action="send_notifications" method="POST">
            <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h6 class="tx-14 mg-b-0 tx-uppercase tx-white tx-bold">
                        <i class="fa fa-paper-plane"></i> Envoyer une notification push
                    </h6>
                    <button type="button" class="close tx-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body pd-20">
                    <div class="row">
                        <!-- Formulaire a gauche -->
                        <div class="col-lg-7">
                            <div class="form-group">
                                <label class="form-control-label tx-bold">Titre <span class="tx-danger">*</span></label>
                                <input type="text" name="title" class="form-control" placeholder="Ex: Rappel de paiement" required>
                            </div>

                            <div class="form-group">
                                <label class="form-control-label tx-bold">Message <span class="tx-danger">*</span></label>
                                <textarea name="message" class="form-control" rows="5" placeholder="Ex: N'oubliez pas de regulariser vos frais de scolarite..." required></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-control-label tx-bold">Destinataires</label>
                                <div class="row mg-t-10">
                                    <div class="col-sm-6">
                                        <label class="rdiobox">
                                            <input type="radio" name="target" value="all" checked>
                                            <span>Tous les parents (<?= count($parents) ?>)</span>
                                        </label>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="rdiobox">
                                            <input type="radio" name="target" value="specific">
                                            <span>Parents specifiques</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="specific-users-section" style="display:none;">
                                <label class="form-control-label tx-bold">Selectionner les parents</label>
                                <input type="text" id="search-parents" class="form-control mg-b-10" placeholder="Rechercher un parent...">
                                <div style="max-height:200px; overflow-y:auto; border:1px solid #e0e0e0; border-radius:4px; padding:10px;">
                                    <?php foreach ($parents as $parent) : ?>
                                        <label class="ckbox d-block mg-b-5 parent-item">
                                            <input type="checkbox" name="user_ids_check[]" value="<?= $parent->id_user ?>" data-name="<?= htmlspecialchars(strtolower($parent->nom . ' ' . $parent->prenom . ' ' . $parent->telephone)) ?>">
                                            <span><?= htmlspecialchars($parent->nom . ' ' . $parent->prenom) ?> - <?= htmlspecialchars($parent->telephone) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                <input type="hidden" name="user_ids" id="user_ids_hidden" value="">
                            </div>
                        </div>

                        <!-- Apercu a droite -->
                        <div class="col-lg-5">
                            <div class="pd-20" style="background:#f5f5f5; border-radius:8px; height:100%;">
                                <label class="tx-11 tx-uppercase tx-bold tx-gray-600 mg-b-15">Apercu de la notification</label>
                                <div style="display:flex; align-items:center; margin-bottom:6px;">
                                    <img src="<?= LOGO ?>" style="width:20px; height:20px; border-radius:3px; margin-right:6px;">
                                    <span style="font-size:11px; color:#888;">EcolePAY</span>
                                    <span style="font-size:10px; color:#aaa; margin-left:auto;">maintenant</span>
                                </div>
                                <p id="preview-title" style="font-weight:bold; font-size:12px; margin:0 0 2px 0; color:#333;">Titre de la notification</p>
                                <p id="preview-message" style="font-size:11px; margin:0; color:#666;">Message de la notification...</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" id="send_notifications" class="btn btn-info">
                        <i class="fa fa-paper-plane"></i> Envoyer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function toggleSpecificUsers() {
    var radios = document.querySelectorAll('#sendNotifModal input[name="target"]');
    var section = document.getElementById('specific-users-section');
    radios.forEach(function(radio) {
        radio.addEventListener('change', function() {
            section.style.display = this.value === 'specific' ? 'block' : 'none';
        });
    });
}

function searchParents() {
    var input = document.getElementById('search-parents');
    if (!input) return;
    input.addEventListener('input', function() {
        var search = this.value.toLowerCase();
        var items = document.querySelectorAll('.parent-item');
        items.forEach(function(item) {
            var name = item.querySelector('input').getAttribute('data-name');
            item.style.display = name.indexOf(search) > -1 ? 'block' : 'none';
        });
    });
}

function updateUserIds() {
    var checkboxes = document.querySelectorAll('#sendNotifModal input[name="user_ids_check[]"]');
    var hidden = document.getElementById('user_ids_hidden');
    checkboxes.forEach(function(cb) {
        cb.addEventListener('change', function() {
            var ids = [];
            document.querySelectorAll('#sendNotifModal input[name="user_ids_check[]"]:checked').forEach(function(c) {
                ids.push(c.value);
            });
            hidden.value = ids.join(',');
        });
    });
}

function updatePreview() {
    var titleInput = document.querySelector('#sendNotifModal input[name="title"]');
    var messageInput = document.querySelector('#sendNotifModal textarea[name="message"]');
    var previewTitle = document.getElementById('preview-title');
    var previewMessage = document.getElementById('preview-message');

    if (titleInput) {
        titleInput.addEventListener('input', function() {
            previewTitle.textContent = this.value || 'Titre de la notification';
        });
    }
    if (messageInput) {
        messageInput.addEventListener('input', function() {
            previewMessage.textContent = this.value || 'Message de la notification...';
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    toggleSpecificUsers();
    searchParents();
    updateUserIds();
    updatePreview();
});
</script>

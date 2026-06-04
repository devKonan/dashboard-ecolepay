<?php
global $super_user;
$id_ecole = (int) $super_user->id_ecole;
$fiche = tb_fiche_renseignement::getByEcole($id_ecole);

function humanSize($bytes) {
    if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' Mo';
    if ($bytes >= 1024) return round($bytes / 1024, 2) . ' Ko';
    return $bytes . ' o';
}
?>

<div class="br-mainpanel">
    <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
            <a class="breadcrumb-item" href="accueil">Dashboard</a>
            <span class="breadcrumb-item active">Fiche de renseignement</span>
        </nav>
    </div>

    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="d-flex align-items-center justify-content-between mg-b-20">
            <div>
                <h4 class="tx-gray-800 mg-b-5">Fiche de renseignement</h4>
                <p class="mg-b-0 tx-gray-600 tx-13">Une seule fiche active par école. Le nouvel upload remplace la précédente.</p>
            </div>
        </div>

        <div class="section-alert mg-b-15"></div>

        <div class="row">
            <div class="col-lg-6 mg-b-20">
                <div class="bd bd-gray-200 rounded pd-25 bg-white">
                    <h6 class="tx-gray-800 mg-b-15"><i class="fa fa-upload mg-r-5"></i> Nouveau fichier</h6>

                    <form id="form_fiche" class="form_fiche" action="save_fiche_renseignement" method="post" enctype="multipart/form-data">
                        <?= TokenGenerate('_fiche_token') ?>
                        <div class="form-group">
                            <label class="tx-13 tx-gray-700">Fichier (PDF, JPG, PNG — max 10 Mo)</label>
                            <input type="file" name="fiche" accept="application/pdf,image/jpeg,image/png" required class="form-control">
                        </div>
                        <button type="submit" id="form_fiche" class="btn btn-primary btn-block">
                            <i class="fa fa-cloud-upload mg-r-5"></i> Téléverser la fiche
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-6 mg-b-20">
                <div class="bd bd-gray-200 rounded pd-25 bg-white">
                    <h6 class="tx-gray-800 mg-b-15"><i class="fa fa-file-text-o mg-r-5"></i> Fiche actuelle</h6>

                    <?php if ($fiche): ?>
                        <?php $is_img = strpos($fiche->mime_type, 'image/') === 0; ?>
                        <div class="tx-13 tx-gray-700 mg-b-10">
                            <div><strong>Nom :</strong> <?= htmlspecialchars($fiche->nom_fichier) ?></div>
                            <div><strong>Type :</strong> <?= htmlspecialchars($fiche->mime_type) ?></div>
                            <div><strong>Taille :</strong> <?= humanSize($fiche->taille) ?></div>
                            <div><strong>Uploadé le :</strong> <?= date('d/m/Y H:i', strtotime($fiche->date_upload)) ?></div>
                        </div>

                        <?php if ($is_img): ?>
                            <div class="mg-b-10">
                                <img src="<?= htmlspecialchars($fiche->chemin_fichier) ?>" alt="Fiche" style="max-width:100%; max-height:320px; border:1px solid #e9ecef; border-radius:6px;">
                            </div>
                        <?php else: ?>
                            <div class="pd-15 bg-gray-100 rounded mg-b-10 tx-center">
                                <i class="fa fa-file-pdf-o tx-40 tx-danger"></i>
                                <div class="tx-12 tx-gray-600 mg-t-5">Fichier PDF</div>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex">
                            <a href="<?= htmlspecialchars($fiche->chemin_fichier) ?>" target="_blank" class="btn btn-outline-primary btn-sm mg-r-5">
                                <i class="fa fa-external-link mg-r-5"></i> Ouvrir
                            </a>
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteFiche()">
                                <i class="fa fa-trash mg-r-5"></i> Supprimer
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="pd-20 bg-gray-100 rounded tx-center tx-gray-600">
                            <i class="fa fa-inbox tx-32 mg-b-10 d-block"></i>
                            Aucune fiche enregistrée pour cette école.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php AjaxQueryJSFileSweet('form_fiche', 'window.location.reload();') ?>

<script>
function deleteFiche() {
    if (!confirm('Supprimer la fiche actuelle ?')) return;
    fetch('delete_fiche_renseignement', { method: 'POST' })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') {
                window.location.reload();
            } else {
                alert(res.message || 'Échec de la suppression');
            }
        })
        .catch(() => alert('Erreur réseau'));
}
</script>

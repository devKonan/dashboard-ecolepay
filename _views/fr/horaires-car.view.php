<?php global $super_user; ?>
<!-- ########## START: MAIN PANEL ########## -->
<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white">Horaires du car</h4>
    </div><!-- d-flex -->

    <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card pd-0 bd-0 shadow-base">
                    <div class="pd-x-20 pd-t-30 pd-b-15">
                        <div class="d-flex align-items-center justify-content-between mg-b-20">
                            <h5 class="tx-gray-800 mg-b-5">Gestion des horaires du car</h5>
                            <button data-toggle="modal" data-target="#addHoraires" class="btn btn-info btn-sm">
                                <i class="fa fa-plus"></i> Définir les horaires
                            </button>
                        </div><!-- d-flex -->
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i>
                            <strong>Note :</strong> Les horaires définis ici s'appliquent à toute l'école.
                        </div>
                        <div class="section-alert"></div>
                        <div class="table-wrapper">
                            <table id="datatable1" class="table display table-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th class="wd-25p">Heure montée (matin)</th>
                                        <th class="wd-25p">Heure descente (soir)</th>
                                        <th class="wd-20p">Date d'ajout</th>
                                        <th class="wd-30p">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="body-dashboard">
                                    <?php foreach(tb_horaires_car::ListeHoraires($super_user->id_ecole) as $horaire): ?>
                                        <tr>
                                            <th class="wd-25p"><?= $horaire->heure_montee ?></th>
                                            <th class="wd-25p"><?= $horaire->heure_descente ?></th>
                                            <th class="wd-20p"><?= date('d/m/Y H:i', strtotime($horaire->date_add)) ?></th>
                                            <th class="wd-30p">
                                                <a href="edit-horaires-car-<?= $horaire->id ?>">
                                                    <button type="button" class="btn btn-primary btn-sm">
                                                        <i class="fa fa-edit"></i> Modifier
                                                    </button>
                                                </a>
                                                &nbsp;
                                                <i onclick="deleted('<?= $horaire->id ?>','delete_tb_horaires_car')">
                                                    <button type="button" class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash"></i> Supprimer
                                                    </button>
                                                </i>
                                            </th>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div><!-- table-wrapper -->

                        <!-- Modal Ajout -->
                        <div id="addHoraires" class="modal fade">
                            <div class="modal-dialog modal-dialog-vertical-center modal-lg" role="document">
                                <form action="add_tb_horaires_car" class="add_tb_horaires_car" method="post">
                                    <div class="modal-content modal-lg">
                                        <div class="modal-header bg-info">
                                            <h6 class="tx-14 mg-b-0 tx-uppercase tx-white tx-bold">Ajouter un horaire du car</h6>
                                            <button type="button" class="close tx-white" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold tx-black">Heure montée (matin) <span class="tx-danger">*</span></label>
                                                        <input class="form-control" type="time" name="heure_montée" required>
                                                        <small class="form-text text-muted">Heure à laquelle le car passe le matin</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold tx-black">Heure descente (soir) <span class="tx-danger">*</span></label>
                                                        <input class="form-control" type="time" name="heure_descente" required>
                                                        <small class="form-text text-muted">Heure à laquelle le car passe le soir</small>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                            <button class="btn btn-info tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" id="add_tb_horaires_car">Ajouter</button>
                                        </div>
                                    </div>
                                </form>
                            </div><!-- modal-dialog -->
                        </div><!-- modal -->
                    </div>
                </div><!-- card -->
            </div><!-- col-9 -->
        </div><!-- row -->
    </div><!-- br-pagebody -->
</div><!-- br-mainpanel -->
<!-- ########## END: MAIN PANEL ########## -->


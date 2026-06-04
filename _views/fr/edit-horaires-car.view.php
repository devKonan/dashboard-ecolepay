<?php
$horaire = tb_horaires_car::find($_GET['id']);
global $super_user;
?>
<div class="br-mainpanel">
    <div class="row"></div>
    <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card bd-0">
                    <div class="card-header bg-info text-white">Modification Horaire du car</div><!-- card-header -->
                    <div class="card-body bd bd-t-0 rounded-bottom shadow-base">
                        <div class="form-layout form-layout-1">
                            <form action="update_tb_horaires_car" class="update_tb_horaires_car" method="post">
                                <input type="hidden" name="id" value="<?= $horaire->id ?>">
                                <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                                <div class="row mg-b-25">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Heure montée (matin) <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="time" name="heure_montée" value="<?= $horaire->heure_montee ?>" required>
                                            <small class="form-text text-muted">Heure à laquelle le car passe le matin</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Heure descente (soir) <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="time" name="heure_descente" value="<?= $horaire->heure_descente ?>" required>
                                            <small class="form-text text-muted">Heure à laquelle le car passe le soir</small>
                                        </div>
                                    </div>
                                    <br><br>
                                </div><!-- row -->
                                <div class="form-layout-footer">
                                    <button class="btn btn-info" id="update_tb_horaires_car">Modifier</button>
                                    <a href="horaires-car" class="btn btn-secondary">Annuler</a>
                                </div><!-- form-layout-footer -->
                            </form>
                        </div><!-- form-layout -->
                    </div><!-- card-body -->
                </div><!-- card -->
            </div><!-- col-9 -->
        </div><!-- row -->
    </div><!-- br-pagebody -->
</div><!-- br-mainpanel">


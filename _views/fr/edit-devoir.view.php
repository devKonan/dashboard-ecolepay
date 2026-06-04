<?php
$devoir = tb_devoirs::find($_GET['id']);
global $super_user;
?>
<div class="br-mainpanel">
    <div class="row"></div>
    <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card bd-0">
                    <div class="card-header bg-info text-white">Modification Devoir</div><!-- card-header -->
                    <div class="card-body bd bd-t-0 rounded-bottom shadow-base">
                        <div class="form-layout form-layout-1">
                            <form action="update_tb_devoirs" class="update_tb_devoirs" method="post">
                                <input type="hidden" name="id" value="<?= $devoir->id ?>">
                                <div class="row mg-b-25">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Trimestre <span class="tx-danger">*</span></label>
                                            <select id="inputState" name="semestre" class="form-control" data-placeholder="Sélectionnez" required>
                                                <option value="">Sélectionnez le trimestre</option>
                                                <option value="Premier Trimestre" <?= ($devoir->semestre == 'Premier Trimestre' || $devoir->semestre == 'Premier Semestre') ? 'selected' : '' ?>>Premier Trimestre</option>
                                                <option value="Deuxième Trimestre" <?= ($devoir->semestre == 'Deuxième Trimestre' || $devoir->semestre == 'Deuxième Semestre') ? 'selected' : '' ?>>Deuxième Trimestre</option>
                                                <option value="Troisième Trimestre" <?= $devoir->semestre == 'Troisième Trimestre' ? 'selected' : '' ?>>Troisième Trimestre</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Matière <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="matiere" value="<?= $devoir->matiere ?>" placeholder="Entrez la matière" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Date <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="date" name="date" value="<?= date('Y-m-d', strtotime($devoir->date)) ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Heure de début <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="time" name="heure_debut" value="<?= $devoir->heure_debut ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Heure de fin <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="time" name="heure_fin" value="<?= $devoir->heure_fin ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Classe <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="classe" value="<?= $devoir->classe ?>" readonly>
                                        </div>
                                    </div>
                                    <br><br>
                                </div><!-- row -->
                                <div class="form-layout-footer">
                                    <button class="btn btn-info" id="update_tb_devoirs">Modifier</button>
                                    <a href="liste-classes" class="btn btn-secondary">Annuler</a>
                                </div><!-- form-layout-footer -->
                            </form>
                        </div><!-- form-layout -->
                    </div><!-- card-body -->
                </div><!-- card -->
            </div><!-- col-9 -->
        </div><!-- row -->
    </div><!-- br-pagebody -->
</div><!-- br-mainpanel -->


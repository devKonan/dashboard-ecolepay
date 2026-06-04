<?php
$emploi = tb_emploidutemps::find($_GET['id']);
global $super_user;
?>
<div class="br-mainpanel">
    <div class="row"></div>
    <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card bd-0">
                    <div class="card-header bg-info text-white">Modification Emploi du temps</div><!-- card-header -->
                    <div class="card-body bd bd-t-0 rounded-bottom shadow-base">
                        <div class="form-layout form-layout-1">
                            <form action="update_tb_emploidutemps" class="update_tb_emploidutemps" method="post">
                                <input type="hidden" name="id" value="<?= $emploi->id ?>">
                                <div class="row mg-b-25">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Trimestre <span class="tx-danger">*</span></label>
                                            <select id="inputState" name="semestre" class="form-control" data-placeholder="Sélectionnez" required>
                                                <option value="">Sélectionnez le trimestre</option>
                                                <option value="Premier Trimestre" <?= ($emploi->semestre == 'Premier Trimestre' || $emploi->semestre == 'Premier Semestre') ? 'selected' : '' ?>>Premier Trimestre</option>
                                                <option value="Deuxième Trimestre" <?= ($emploi->semestre == 'Deuxième Trimestre' || $emploi->semestre == 'Deuxième Semestre') ? 'selected' : '' ?>>Deuxième Trimestre</option>
                                                <option value="Troisième Trimestre" <?= $emploi->semestre == 'Troisième Trimestre' ? 'selected' : '' ?>>Troisième Trimestre</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Jour <span class="tx-danger">*</span></label>
                                            <select id="inputState" name="jour" class="form-control" required>
                                                <option value="">Sélectionnez</option>
                                                <option value="Lundi" <?= $emploi->jour == 'Lundi' ? 'selected' : '' ?>>Lundi</option>
                                                <option value="Mardi" <?= $emploi->jour == 'Mardi' ? 'selected' : '' ?>>Mardi</option>
                                                <option value="Mercredi" <?= $emploi->jour == 'Mercredi' ? 'selected' : '' ?>>Mercredi</option>
                                                <option value="Jeudi" <?= $emploi->jour == 'Jeudi' ? 'selected' : '' ?>>Jeudi</option>
                                                <option value="Vendredi" <?= $emploi->jour == 'Vendredi' ? 'selected' : '' ?>>Vendredi</option>
                                                <option value="Samedi" <?= $emploi->jour == 'Samedi' ? 'selected' : '' ?>>Samedi</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Matière <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="matiere" value="<?= $emploi->matiere ?>" placeholder="Entrez la matière" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Prof. <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="prof" value="<?= $emploi->prof ?>" placeholder="Entrez le nom du professeur" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Heure de début <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="time" name="heure_debut" value="<?= $emploi->heure_debut ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Heure de fin <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="time" name="heure_fin" value="<?= $emploi->heure_fin ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Classe <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="classe" value="<?= $emploi->classe ?>" readonly>
                                        </div>
                                    </div>
                                    <br><br>
                                </div><!-- row -->
                                <div class="form-layout-footer">
                                    <button class="btn btn-info" id="update_tb_emploidutemps">Modifier</button>
                                    <a href="liste-classes" class="btn btn-secondary">Annuler</a>
                                </div><!-- form-layout-footer -->
                            </form>
                        </div><!-- form-layout -->
                    </div><!-- card-body -->
                </div><!-- card -->
            </div><!-- col-9 -->
        </div><!-- row -->
    </div><!-- br-pagebody -->
</div><!-- br-mainpanel">


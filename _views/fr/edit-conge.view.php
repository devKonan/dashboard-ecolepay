<?php
$conge = tb_conges::find($_GET['id']);
global $super_user;
?>
<div class="br-mainpanel">
    <div class="row"></div>
    <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card bd-0">
                    <div class="card-header bg-warning text-white">Modification Congé</div><!-- card-header -->
                    <div class="card-body bd bd-t-0 rounded-bottom shadow-base">
                        <div class="form-layout form-layout-1">
                            <form action="update_tb_conges" class="update_tb_conges" method="post">
                                <input type="hidden" name="id" value="<?= $conge->id ?>">
                                <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                                <div class="row mg-b-25">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Libellé <span
                                                    class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="libelle"
                                                value="<?= $conge->libelle ?>" placeholder="Ex: Vacances de Noël"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Date début <span
                                                    class="tx-danger">*</span></label>
                                            <input class="form-control" type="date" name="date_debut"
                                                value="<?= date('Y-m-d', strtotime($conge->date_debut)) ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Date fin <span
                                                    class="tx-danger">*</span></label>
                                            <input class="form-control" type="date" name="date_fin"
                                                value="<?= date('Y-m-d', strtotime($conge->date_fin)) ?>" required>
                                        </div>
                                    </div>
                                    <br><br>
                                </div><!-- row -->
                                <div class="form-layout-footer">
                                    <button class="btn btn-warning" id="update_tb_conges">Modifier</button>
                                    <a href="conges-classes" class="btn btn-secondary">Annuler</a>
                                </div><!-- form-layout-footer -->
                            </form>
                        </div><!-- form-layout -->
                    </div><!-- card-body -->
                </div><!-- card -->
            </div><!-- col-9 -->
        </div><!-- row -->
    </div><!-- br-pagebody -->
</div><!-- br-mainpanel">
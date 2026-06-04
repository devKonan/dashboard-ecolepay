<?php
$menu = tb_cantine_semaine::find($_GET['id']);
global $super_user;
?>
<div class="br-mainpanel">
    <div class="row"></div>
    <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card bd-0">
                    <div class="card-header bg-success text-white">Modification Menu - <?= $menu->jour ?></div><!-- card-header -->
                    <div class="card-body bd bd-t-0 rounded-bottom shadow-base">
                        <div class="form-layout form-layout-1">
                            <form action="update_tb_cantine_semaine" class="update_tb_cantine_semaine" method="post">
                                <input type="hidden" name="id" value="<?= $menu->id ?>">
                                <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                                <div class="row mg-b-25">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Jour <span class="tx-danger">*</span></label>
                                            <select name="jour" class="form-control" required>
                                                <option value="Lundi" <?= $menu->jour == 'Lundi' ? 'selected' : '' ?>>Lundi</option>
                                                <option value="Mardi" <?= $menu->jour == 'Mardi' ? 'selected' : '' ?>>Mardi</option>
                                                <option value="Mercredi" <?= $menu->jour == 'Mercredi' ? 'selected' : '' ?>>Mercredi</option>
                                                <option value="Jeudi" <?= $menu->jour == 'Jeudi' ? 'selected' : '' ?>>Jeudi</option>
                                                <option value="Vendredi" <?= $menu->jour == 'Vendredi' ? 'selected' : '' ?>>Vendredi</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Menu <span class="tx-danger">*</span></label>
                                            <textarea class="form-control" name="menu" rows="5" placeholder="Entrez le menu du jour" required><?= htmlspecialchars($menu->menu) ?></textarea>
                                            <small class="form-text text-muted">Vous pouvez saisir le menu sur plusieurs lignes</small>
                                        </div>
                                    </div>
                                    <br><br>
                                </div><!-- row -->
                                <div class="form-layout-footer">
                                    <button class="btn btn-success" id="update_tb_cantine_semaine">Modifier</button>
                                    <a href="cantine-semaine" class="btn btn-secondary">Annuler</a>
                                </div><!-- form-layout-footer -->
                            </form>
                        </div><!-- form-layout -->
                    </div><!-- card-body -->
                </div><!-- card -->
            </div><!-- col-9 -->
        </div><!-- row -->
    </div><!-- br-pagebody -->
</div><!-- br-mainpanel">


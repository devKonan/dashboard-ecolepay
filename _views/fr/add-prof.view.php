<?php
session_start();
$classe = $_SESSION['classe'];
?>
<div class="br-mainpanel">
    <div class="row">

    </div>
    <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card bd-0">
                    <div class="card-header bg-info text-white">
                        Ajout prof. <?= $classe ?>
                    </div><!-- card-header -->
                    <div class="card-body bd bd-t-0 rounded-bottom shadow-base">
                        <div class="form-layout form-layout-1">
                            <form action="add_tb_prof" class="add_tb_prof" method="post">

                                <div class="row mg-b-25">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Nom <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="nom" placeholder="Entrez le nom" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Prénom(s) <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="prenom" placeholder="Entrez le prénom" required>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Téléphone <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="telephone" placeholder="Entrez le numéro de téléphone" required>

                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Email <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="email" placeholder="Entrez l'email'" required>

                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Matière <span class="tx-danger">*</span></label>
                                            <select id="inputState" name="matiere" class="form-control" data-placeholder="Sélectionnez" required>
                                                <option selected>Sélectionnez la matière</option>
                                                <?php foreach (tb_matiere::matiereslist($classe) as $matiere) : ?>
                                                    <option value="<?= $matiere->libelle ?>">
                                                        
                                                        <?= $matiere->libelle ?>
                                                    </option>
                                                <?php endforeach ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Classe <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="classe" value="<?= $classe ?>" readonly>
                                        </div>
                                    </div>
                                    <br><br>
                                </div><!-- row -->


                                <div class="form-layout-footer">
                                    <button class="btn btn-info" id="add_tb_prof">Enregistrer</button>
                                    <!-- <button class="btn btn-secondary">Cancel</button> -->
                                </div><!-- form-layout-footer -->
                            </form>
                        </div><!-- form-layout -->
                    </div><!-- card-body -->
                </div><!-- card -->


            </div><!-- col-9 -->
        </div><!-- row -->


    </div><!-- br-pagebody -->
</div><!-- br-mainpanel -->
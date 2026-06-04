<?php
session_start();
$classe = $_SESSION['classe'];
$jour = $_SESSION['jour'];
?>
<div class="br-mainpanel">
    <div class="row">

    </div>
    <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card bd-0">
                    <div class="card-header bg-info text-white">
                        Ajout de programme Classe : <?= $classe ?> - Jour : <?= $jour ?>
                    </div><!-- card-header -->
                    <div class="card-body bd bd-t-0 rounded-bottom shadow-base">
                        <div class="form-layout form-layout-1">
                            <form action="add_tb_emploidutemps" class="add_tb_emploidutemps" method="post">

                                <div class="row mg-b-25">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Trimestre <span class="tx-danger">*</span></label>
                                            <select id="inputState" name="semestre" class="form-control" data-placeholder="Sélectionnez" required>
                                                <option >Sélectionnez le trimestre</option>
                                                    <option value="Premier Trimestre">Premier Trimestre</option>
                                                    <option value="Deuxième Trimestre">Deuxième Trimestre</option>
                                                    <option value="Troisième Trimestre">Troisième Trimestre</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Matière <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="matiere" placeholder="Entrez la matière" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Prof. <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="prof" placeholder="Entrez le nom du professeur" required>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Classe <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="classe" value="<?= $classe ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Heure de début <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="time" name="heure_debut" placeholder="Entrez le numéro de téléphone" required>

                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Heure de fin <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="time" name="heure_fin" placeholder="Entrez l'email'" required>

                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Jour <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="jour" value="<?= $jour ?>" readonly>
                                        </div>
                                    </div>
                                    
                                    
                                    <br><br>
                                </div><!-- row -->


                                <div class="form-layout-footer">
                                    <button class="btn btn-info" id="add_tb_emploidutemps">Enregistrer</button>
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
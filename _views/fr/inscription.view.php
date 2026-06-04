<?php global $super_user; ?>
<div class="br-mainpanel">
    <div class="row">

    </div>

    <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card bd-0">
                    <div class="card-header bg-info text-white">
                        Nouvelle inscription
                    </div><!-- card-header -->
                    <div class="card-body bd bd-t-0 rounded-bottom shadow-base">
                        <div class="form-layout form-layout-1">
                            <form action="add_tb_lkmdigital" class="add_tb_lkmdigital" method="post">

                                <div class="row mg-b-25">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Matricule <small class="tx-gray-500">(facultatif)</small></label>
                                            <input class="form-control" type="text" name="matricule"
                                                placeholder="Entrez le matricule">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Code famille <small class="tx-gray-500">(facultatif)</small></label>
                                            <input class="form-control" type="text" name="code_famille"
                                                placeholder="Entrez le code famille">
                                        </div>
                                    </div>
                                    <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Nom <span
                                                    class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="nom"
                                                placeholder="Entrez le nom" required>
                                        </div>
                                    </div><!-- col-4 -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Prénom(s) <span
                                                    class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="prenom"
                                                placeholder="Entrez le prénom" required>
                                        </div>
                                    </div><!-- col-4 -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Date de naissance <small class="tx-gray-500">(facultatif)</small></label>
                                            <input class="form-control" type="date" name="date_naissance"
                                                placeholder="Entrez la date de naissance">
                                        </div>
                                    </div><!-- col-4 -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Lieu de naissance <small class="tx-gray-500">(facultatif)</small></label>
                                            <input class="form-control" type="text" name="lieu_naissance"
                                                placeholder="Entrez le lieu de naissance">

                                        </div>
                                    </div><!-- col-4 -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Classe <span
                                                    class="tx-danger">*</span></label>
                                            <!-- <input class="form-control" type="text" name="classe" placeholder="Entrez la classe"> -->
                                            <select id="inputState" name="classe" class="form-control"
                                                data-placeholder="Sélectionnez" required>
                                                <option selected>Sélectionnez la classe</option>
                                                <?php foreach (classes::ListeClasses($super_user->id_ecole) as $classe) : ?>
                                                <option value="<?= $classe->classe ?>">
                                                    <?= $classe->classe ?>
                                                </option>
                                                <?php endforeach ?>
                                            </select>

                                        </div>
                                    </div><!-- col-4 -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Téléphone parent <span
                                                    class="tx-danger">*</span></label>
                                            <input class="form-control" type="number" name="telephone"
                                                placeholder="Entrez le numéro de téléphone" required>

                                        </div>
                                    </div><!-- col-4 -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Téléphone parent 2 <small class="tx-gray-500">(facultatif)</small></label>
                                            <input class="form-control" type="number" name="telephone2"
                                                placeholder="Numéro du second tuteur">
                                        </div>
                                    </div><!-- col-4 -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Affectation <span class="tx-danger">*</span></label>
                                            <select name="affectation" class="form-control" required>
                                                <option value="affecte">Affecté</option>
                                                <option value="non_affecte" selected>Non affecté</option>
                                            </select>
                                        </div>
                                    </div><!-- col-4 -->
                                    <br><br>
                                </div><!-- row -->


                                <div class="form-layout-footer">
                                    <button class="btn btn-info" id="add_tb_lkmdigital">Enregistrer</button>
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
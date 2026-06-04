<?php  global $super_user; ?>
<div class="br-mainpanel">
  <div class="row">

  </div>

  <div class="br-pagebody mg-t-5 pd-x-20">

    <div class="row row-sm mg-t-20">
      <div class="col-12">
        <div class="card bd-0">
          <div class="card-header bg-info text-white">
            Nouveau Quiz
          </div><!-- card-header -->
          <div class="card-body bd bd-t-0 rounded-bottom shadow-base">
            <div class="form-layout form-layout-1">
              <form action="add_quiz" class="add_quiz" method="post">
                <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                <div class="row mg-b-25">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label class="form-control-label tx-bold tx-black">Type <span class="tx-danger">*</span></label>
                      <select id="inputState" name="type" class="form-control" data-placeholder="Sélectionnez" required>
                        <option selected>Sélectionnez</option>
                          <option value="ECRITURE">ECRITURE</option>
                          <option value="GRAMMAIRE">GRAMMAIRE</option>
                          <option value="LECTURE">LECTURE</option>
                          <option value="ORTHOGRAPHE">ORTHOGRAPHE</option>
                          <option value="CALCUL">CALCUL</option>
                          <option value="GEOMETRIE">GEOMETRIE</option>
                          <option value="NUMEROTATION">NUMEROTATION</option>
                      </select>
                    </div>
                    <div class="form-group">
                      <label class="form-control-label tx-bold tx-black">Classe <span class="tx-danger">*</span></label>
                      <!-- <input class="form-control" type="text" name="classe" placeholder="Entrez la classe"> -->
                      <select id="inputState" name="classe" class="form-control" data-placeholder="Sélectionnez" required>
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
                      <label class="form-control-label tx-bold tx-black">Document <span class="tx-danger">*</span></label>
                      <input class="form-control dropify" type="file" name="fichier" >
                    </div>
                  </div><!-- col-4 -->
                  <br><br>
                </div><!-- row -->
                <div class="form-layout-footer">
                  <button class="btn btn-info" id="add_quiz">Valider</button>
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
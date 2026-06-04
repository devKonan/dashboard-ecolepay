  <?php global $super_user; ?>
  <!-- ########## START: MAIN PANEL ########## -->
  <div class="br-mainpanel">
      <div class="pd-30 bg-info">
          <h4 class="tx-gray-800 mg-b-5 text-white">Liste des classes</h4>
          <!-- <p class="mg-b-0">Espace administrateur Mermoz</p> -->
      </div><!-- d-flex -->

      <div class="br-pagebody mg-t-5 pd-x-20">

          <div class="row row-sm mg-t-20">
              <div class="col-12">
                  <div class="card pd-0 bd-0 shadow-base">
                      <div class="pd-x-20 pd-t-30 pd-b-15">
                          <div class="d-flex align-items-center justify-content-between">
                              <h5 class="tx-gray-800 mg-b-5">Ajouter une classe <button data-toggle="modal"
                                      data-target="#add" class="btn btn-info btn-sm"><i class="fa fa-plus"></i></button>
                              </h5>
                          </div><!-- d-flex -->
                          <div class="section-alert"></div>
                          <div class="table-wrapper">
                              <table id="datatable1" class="table display table-responsive nowrap">
                                  <thead>
                                      <tr>
                                          <th class="wd-20p">Classe</th>
                                          <th class="wd-20p">Date d'ajout</th>
                                          <th class="wd-60p">Action</th>
                                      </tr>
                                  </thead>
                                  <tbody id="body-dashboard">
                                      <?php foreach (classes::ListeClasses($super_user->id_ecole) as $classe_item): ?>
                                      <tr>
                                          <th class="wd-20p"><?= $classe_item->classe ?></th>
                                          <th class="wd-20p"><?= $classe_item->date_ajout ?></th>
                                          <th class="wd-60p">
                                              <a href="edit-classe-<?= $classe_item->id ?>">
                                                  <button type="button" class="btn btn-primary btn-sm">
                                                      <i class="fa fa-edit"></i> Modifier
                                                  </button>
                                              </a>
                                              &nbsp;
                                              <i onclick="deleted('<?= $classe_item->id ?>','delete_classes')">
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

                          <!-- BASIC MODAL -->
                          <div id="add" class="modal fade">
                              <div class="modal-dialog modal-dialog-vertical-center modal-lg" role="document">
                                  <form action="add_classes" class="add_classes" method="post">
                                      <div class="modal-content  modal-lg">
                                          <div class="modal-header">
                                              <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Ajouter une
                                                  classe</h6>
                                              <button type="button" class="close" data-dismiss="modal"
                                                  aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                              </button>
                                          </div>
                                          <div class="modal-body">

                                              <div class="row">
                                                  <div class="col-lg">
                                                      <select id="inputState" name="annee_scolaire" class="form-control"
                                                          required>
                                                          <option selected value="2025 - 2026">2025 - 2026</option>
                                                          <option value="2026 - 2027">2026 - 2027</option>
                                                          <option value="2027 - 2028">2027 - 2028</option>

                                                      </select>
                                                  </div><!-- col -->
                                                  <!-- <div class="col-lg"></div> -->
                                                  <div class="col-lg mg-t-10 mg-lg-t-0">
                                                      <select id="inputState" name="classe" class="form-control"
                                                          required>
                                                          <option selected value="">Choisir</option>
                                                          <option value="CRECHE">CRECHE</option>
                                                          <option value="TPS">TPS</option>
                                                          <option value="PS">PS</option>
                                                          <option value="MS">MS</option>
                                                          <option value="GS">GS</option>
                                                          <option value="CP">CP</option>
                                                          <option value="CP1">CP1</option>
                                                          <option value="CP2">CP2</option>
                                                          <option value="CE1">CE1</option>
                                                          <option value="CE2">CE2</option>
                                                          <option value="CM1">CM1</option>
                                                          <option value="CM2">CM2</option>
                                                          <option value="6ème">6ème</option>
                                                          <option value="5ème">5ème</option>
                                                          <option value="4ème">4ème</option>
                                                          <option value="3ème">3ème</option>
                                                          <option value="2nd">2nd</option>
                                                          <option value="1ère">1ère</option>
                                                          <option value="Tle">Tle</option>
                                                          <option value="BTS 1">BTS 1</option>
                                                          <option value="BTS 2">BTS 2</option>
                                                          <option value="Tle">Licence 1</option>
                                                          <option value="Licence 2">Licence 2</option>
                                                          <option value="Licence 3">Licence 3</option>
                                                          <option value="Master 1">Master 1</option>
                                                          <option value="Master 2">Master 2</option>
                                                          
                                                          <option value="Pre-K → Toute petite Section">Pre-K → Toute petite Section</option>
                                                          <option value="Kindergarten (K1) → Petite Section (PS)">Kindergarten (K1) → Petite Section (PS)</option>
                                                          <option value="Kindergarten (K2) → Moyenne Section (MS)">Kindergarten (K2) → Moyenne Section (MS)</option>
                                                          <option value="Kindergarten (K3) → Grande Section (GS)">Kindergarten (K3) → Grande Section (GS)</option>
                                                          <option value="Grade 1 (G1) → CP">Grade 1 (G1) → CP</option>
                                                          <option value="Grade 2 (G2) → CE1">Grade 2 (G2) → CE1</option>
                                                          <option value="Grade 3 (G3) → CE2">Grade 3 (G3) → CE2</option>
                                                          <option value="Grade 4 (G4) → CM1">Grade 4 (G4) → CM1</option>
                                                          <option value="Grade 5 (G5) → CM2">Grade 5 (G5) → CM2</option>
                                                          <option value="Grade 6 (G6) → 6ᵉ">Grade 6 (G6) → 6ᵉ</option>
                                                          <option value="Grade 7 (G7) → 5ᵉ">Grade 7 (G7) → 5ᵉ</option>
                                                          <option value="Grade 8 (G8) → 4ᵉ">Grade 8 (G8) → 4ᵉ</option>
                                                          <option value="Grade 9 (G9) → 3ᵉ">Grade 9 (G9) → 3ᵉ</option>
                                                          <option value="Grade 10 (G10) → 2nde">Grade 10 (G10) → 2nde</option>
                                                          <option value="Grade 11 (G11) → 1ʳᵉ">Grade 11 (G11) → 1ʳᵉ</option>
                                                          <option value="Grade 12 (G12) → Terminale">Grade 12 (G12) → Terminale</option>
                                                          
                                                          <option value="1ère STGM">1ère STGM</option>
                                                          <option value="Tle STGM">Tle STGM</option>
                                                      </select>
                                                  </div><!-- col -->
                                              </div>
                                              <input type="hidden" value="<?= $super_user->id_ecole ?>" name="id_ecole">
                                              <br>

                                          </div>
                                          <div class="modal-footer">
                                              <button
                                                  class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium"
                                                  id="add_classes">Ajouter</button>
                                              <button type="button"
                                                  class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium"
                                                  data-dismiss="modal">Fermer</button>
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
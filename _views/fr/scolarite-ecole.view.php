<?php  $ecoles = ecoles::find($_GET['id']); ?>    
    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
      <div class="pd-30">
        <h4 class="tx-gray-800 mg-b-5"><?= $ecoles->libelle ?></h4>
        <!-- <p class="mg-b-0">Espace administrateur Mermoz</p> -->
      </div><!-- d-flex -->

      <div class="br-pagebody mg-t-5 pd-x-20">
        <?php
        ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL); ?>

        <div class="row row-sm mg-t-20">
          <div class="col-12">
            <div class="card pd-0 bd-0 shadow-base">
              <div class="pd-x-20 pd-t-30 pd-b-15">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="tx-gray-800 mg-b-5">Ajouter  <button data-toggle="modal" data-target="#add" class="btn btn-info btn-sm"><i class="fa fa-plus"></i></button></h5>
                </div><!-- d-flex -->
                <div class="section-alert"></div>
                <div class="table-wrapper">
                  <table id="datatable1" class="table display table-responsive nowrap">
                    <thead>
                        <tr>
                          <th class="wd-15p">Ecole</th>
                          <th class="wd-15p">Classe</th>

                          <th class="wd-15p">libelle</th>
                          <th class="wd-15p">montant</th>
                          <th class="wd-15p">Action</th>
                        </tr>
                      </thead>
                      <tbody id="body-dashboard">
                        <?php foreach(scolarite::liste_TPS() as $tps): ?>
                            <tr>
                            <th class="wd-15p">
                                <?php $ecoles=ecoles::find($tps->id_ecole); ?>
                                <?= $ecoles->libelle?>
                              </th>
                              <th class="wd-15p">
                              <?php $classe=classes::find($tps->id_classe); ?>
                              <?= $classe->classe?>
                            </th>
                              <th class="wd-15p"><?= $tps->libelle ?></th>
                              <th class="wd-15p"><?= $tps->montant ?></th>
                              
                              
                              <th class="wd-20p"><a  href="edit-classe-<?= $tps->id ?>"><button type="button" class="btn btn-primary btn-sm">Modifier</button></a></>&nbsp;<i onclick="deleted('<?= $tps ->id ?>','delete_classes')"><button type="button" class="btn btn-danger btn-sm" >Supprimer</button></i></th>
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
                                <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Ajouter une classe</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>
                                <div class="modal-body">
                                
                                    <div class="row">
                                        <div class="col-lg">
                                        <select id="inputState"  name="annee_scolaire" class="form-control" required>
                                        <option selected value="2022 - 2023">2022 - 2023</option>
                                        <option value="2023 - 2024">2023 - 2024</option>
                                        <option value="2024 - 2025">2024 - 2025</option>
                                        
                                        </select>
                                        </div><!-- col -->
                                        <div class="col-lg mg-t-10 mg-lg-t-0">
                                        <select id="inputState"  name="classe" class="form-control" required>
                                        <option selected value="">Choisir</option>
                                        <option value="TPS">TPS</option>
                                        <option value="PS">PS</option>
                                        <option value="MS">MS</option>
                                        <option value="GS">GS</option>
                                        <option value="CP1">CP1</option>
                                        <option value="CP2">CP2</option>
                                        <option value="CE1">CE1</option>
                                        <option value="CE2">CE2</option>
                                        <option value="CM1">CM1</option>
                                        <option value="CM2">CM2</option>
                                        <option value="6 ÈME">6 ÈME</option>
                                        <option value="5 ÈME">5 ÈME</option>
                                        <option value="4 ÈME">4 ÈME</option>
                                        <option value="3 ÈME">3 ÈME</option>
                                        <option value="2nde A">2nde A</option>
                                        <option value="2nde C">2nde C</option>
                                        <option value="1 ÈRE A">1 ÈRE A</option>
                                        <option value="1 ÈRE C">1 ÈRE C</option>
                                        <option value="1 ÈME D">1 ÈME D</option>
                                        <option value="Tle A">Tle A</option>
                                        <option value="Tle C">Tle C</option>
                                        <option value="Tle D">Tle D</option>

                                        </select>
                                        </div><!-- col -->
                                    </div>
                                    <br>
                                    <div class="row">
                                        <div class="col-lg">
                                        <select id="inputState"  name="id_ecole" class="form-control" required>
                                        <option selected>Sélectionnez l'école</option>

                                        <?php foreach(ecoles::all() as $ecoles): ?>
                                            <option value="<?= $ecoles->id ?>"><?= $ecoles->libelle ?></option>
                                            <?php endforeach ?>

                                        </select>
                                        </div><!-- col -->
                                        <div class="col-lg">
                                        <input class="form-control" placeholder="Montant total scolarité" name="total_scolarite" required type="number">
                                        </div><!-- col -->
                                    </div>
                                    <br>                                    
                                </div>
                                <div class="modal-footer">
                                <button class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" id="add_classes">Ajouter</button>
                                <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-dismiss="modal">Fermer</button>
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
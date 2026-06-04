
    <?php  $classe = classes::find($_GET['id']); ?> 

<!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
      <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white"><?= 'ECHEANCIER SCOLARITE - '.$classe->classe?></h4>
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
                          <!-- <th class="wd-15p">Ecole</th>-->
                          <th class="wd-15p">Classe</th>
                          <th class="wd-15p">libelle</th>
                          <th class="wd-15p">montant</th>
                          <th class="wd-15p">Action</th>
                        </tr>
                      </thead>
                      <tbody id="body-dashboard">
                        <?php foreach(scolarite::liste($classe->id) as $tps): ?>
                            <tr>
                            <th class="wd-15p"><?= $classe->classe ?></th>
                              <th class="wd-15p"><?= $tps->libelle ?></th>
                              <th class="wd-15p"><?= $tps->montant .' CFA'?></th>
                              <th class="wd-20p"><a  href="edit-classe-<?= $tps->id ?>"><button type="button" class="btn btn-primary btn-sm">Modifier</button></a></>&nbsp;<i onclick="deleted('<?= $tps ->id ?>','delete_scolarite')"><button type="button" class="btn btn-danger btn-sm" >Supprimer</button></i></th>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                  </table>
                </div><!-- table-wrapper -->

                <!-- BASIC MODAL -->
                <div id="add" class="modal fade">
                    <div class="modal-dialog modal-dialog-vertical-center modal-lg" role="document">
                        <form action="add_scolarite" class="add_scolarite" method="post">
                            <div class="modal-content  modal-lg">
                                <div class="modal-header">
                                <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Ajouter une échéancier</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>
                                <div class="modal-body">
                                
                                <div class="row">
                                        
                                        <div class="col-lg">
                                        <input class="form-control" value="<?= $classe->classe ?>" readonly>
                                        </div><!-- col -->
                                    </div><br>
                                    <div class="row">
                                        <div class="col-lg">
                                        <select id="inputState"  name="libelle" class="form-control" required>
                                        <option selected>Sélectionnez le versement</option>
                                            <option value="Scolarité Totale">Scolarité Totale</option>
                                            <option value="Inscription">Inscription</option>
                                            <option value="1er Versement">1er Versement</option>
                                            <option value="2ème Versement">2ème Versement</option>
                                            <option value="3ème Versement">3ème Versement</option>
                                            <option value="4ème Versement">4ème Versement</option>
                                            <option value="5ème Versement">5ème Versement</option>
                                        </select>
                                        </div><!-- col -->
                                        <div class="col-lg">
                                        <input class="form-control" placeholder="Montant total scolarité" name="montant" required type="number">
                                        </div><!-- col -->
                                    </div>
                                    <br>  
                                    <input type="hidden" name="id_classe" value="<?= $classe->id ?>">
                                    <input type="hidden" name="classe" value="<?= $classe->classe ?>">                             

                                </div>
                                <div class="modal-footer">
                                <button class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" id="add_scolarite">Ajouter</button>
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

    <?php
// remove all session variables
// session_unset();

// destroy the session
// session_destroy();
?>
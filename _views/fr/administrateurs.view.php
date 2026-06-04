    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
      <div class="pd-30">
        <h4 class="tx-gray-800 mg-b-5">Administrateurs</h4>
        <p class="mg-b-0">Espace administrateur</p>
      </div><!-- d-flex -->

      <?php 
      
      ?>

      <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
          <div class="col-12">
            <div class="card pd-0 bd-0 shadow-base">
              <div class="pd-x-20 pd-t-30 pd-b-15">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="tx-gray-800 mg-b-5"><?= $super_user->last_name?> <button data-toggle="modal" data-target="#add" class="btn btn-info btn-sm"><i class="fa fa-plus"></i></button></h5>
                </div><!-- d-flex -->
                <div class="section-alert"></div>
                <div class="table-wrapper">
                  <table id="datatable1" class="table display table-responsive nowrap">
                    <thead>
                        <tr>
                          <th class="wd-15p">Nom</th>
                          <!-- <th class="wd-15p">Prenom</th> -->
                          <th class="wd-15p">Login</th>
                          <th class="wd-20p">Email</th>
                          <th class="wd-15p">Etat</th>
                          <th class="wd-15p">Date d'ajout</th>
                          <th class="wd-10p"></th>
                        </tr>
                      </thead>
                      <tbody id="body-dashboard">
                        <?php foreach(super_user::adminEcole() as $super_user): ?>
                            <tr>
                              <!-- <th class="wd-15p"><?= $super_user->last_name ?></th> -->
                              <th class="wd-15p"><?= $super_user->first_name ?></th>
                              <th class="wd-15p"><?= $super_user->login ?></th>
                              <th class="wd-20p"><?= $super_user->email ?></th>
                              <th class="wd-15p"><?= active($super_user->active); ?></th>
                              <th class="wd-15p"><?= date('d-m-Y H:i:s',strtotime($super_user->date_add)) ?></th>
                              <th class="wd-10p" style="cursor:pointer"> <i onclick="deleted('<?= $super_user->id ?>','delete_super_user')" class="fa fa-trash text-danger"></i></th>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                  </table>
                </div><!-- table-wrapper -->

                <!-- BASIC MODAL -->
                <div id="add" class="modal fade">
                    <div class="modal-dialog modal-dialog-vertical-center modal-lg" role="document">
                        <form action="add_super_user" class="add_super_user" method="post">
                            <div class="modal-content  modal-lg">
                                <div class="modal-header">
                                <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Ajouter un administrateur</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>
                                <div class="modal-body">
                                
                                    <div class="row">
                                        <div class="col-lg">
                                        <input class="form-control" placeholder="Nom" name="first_name" required type="text">
                                        </div><!-- col -->
                                        
                                    </div>
                                    <br>
                                    <div class="row">
                                        <div class="col-lg">
                                        <input class="form-control" placeholder="Email" name="email" required type="text">
                                        </div><!-- col -->
                                    </div>
                                    <br>
                                    <div class="row">
                                        <div class="col-lg">
                                        <select id="inputState"  name="role" class="form-control" required>
                                        <option selected value="2022 - 2023">Rôle</option>
                                        <option value="1">Super-Admin</option>
                                        <option value="0">Admin - Ecole</option>
                                        
                                        </select>
                                        </div><!-- col -->
                                        <div class="col-lg mg-t-10 mg-lg-t-0">
                                        <select id="inputState"  name="id_ecole" class="form-control">
                                        <option selected>Sélectionnez l'école</option>

                                        <?php foreach(ecoles::all() as $ecoles): ?>
                                            <option value="<?= $ecoles->id ?>"><?= $ecoles->libelle ?></option>
                                            <?php endforeach ?>

                                        </select>
                                        </div><!-- col -->
                                    </div>
                                    <br>
                                    <div class="row">
                                        <div class="col-lg">
                                        <input class="form-control" placeholder="Login"  name="login" type="text" required>
                                        </div><!-- col -->
                                        <div class="col-lg mg-t-10 mg-lg-t-0">
                                        <input class="form-control" placeholder="Mot de passe" name="password" required type="text">
                                        </div><!-- col -->
                                    </div>
                                    
                                </div>
                                <div class="modal-footer">
                                <button class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" id="add_super_user">Ajouter</button>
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
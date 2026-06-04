    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
    <div class="col-sm-12 bg-info pd-30">
        <div class="row">
        <div class="col-sm-3">
        <h4 class="tx-gray-800 mg-b-5 text-white">Transport</h4>
        </div>
        <div class="col-sm-2"></div>
        <form method="post"action="">

<input type="date" name="date1">
<input type="date" name="date2">
<input type="submit" value="Calculer">

</form>
<div class="col-sm-1"></div>
        <div class="col-sm-3">

          
          <?php
                    if (isset($_POST['date1']) && isset($_POST['date2'])) {
                      $date1 = $_POST['date1'];
                      $date2 = $_POST['date2'];
                      ?>
          
                        <h4 class="tx-gray-800 mg-b-5 text-white">Total de la période: <?= number_format("15000000", 0, ",", " ").' '?><sup><small>FCFA</small></sup></h4>
              
          <?php
            }else{
                ?>
                  <h4 class="tx-gray-800 mg-b-5 text-white">Total : <?= number_format('15000000', 0, ",", " ").' '?><sup><small>FCFA</small></sup></h4>
                  <?php
            }
                  
?>
        
        </div>
      </div><!-- d-flex -->
      </div>

      <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
          <div class="col-12">
            <div class="card pd-0 bd-0 shadow-base">
              <div class="pd-x-20 pd-t-30 pd-b-15">
                <!-- <div class="d-flex align-items-center justify-content-between">
                    <h5 class="tx-gray-800 mg-b-5">Ajouter <button data-toggle="modal" data-target="#add" class="btn btn-info btn-sm"><i class="fa fa-plus"></i></button></h5>
                </div> -->
                <div class="section-alert"></div>
                <div class="table-wrapper">
                  <table id="datatable1" class="table display table-responsive nowrap bg-secondary">
                    <thead >
                        <tr>
                          <th class="wd-10p">Année scolaire</th>
                          <!-- <th class="wd-5p">Types</th> -->
                          <th class="wd-10p">Nom de l'élève</th>
                          <th class="wd-10p">Classe</th>
                          <th class="wd-10p">Moyen de paiement</th>
                          <th class="wd-10p">Montant</th>
                          <th class="wd-10p">Date de transaction</th>
                        </tr>
                      </thead>
                      <tbody id="body-dashboard">
                            
                            <tr>
                              <th class="wd-10p"><?= '2022 - 2023' ?> </th>
                              <th class="wd-10p"><?=  'Coulibaly Junior' ?></th>
                              <th class="wd-10p"><?= '5ème' ?></th>
                              <th class="wd-10p"><?= 'Orange Money'?></th>
                              <th class="wd-10p"><?= '800 000 FCFA'?></th>
                              <th class="wd-10p"><?= '24 juin 2022'?></th>

                              
                            </tr>
                            <tr>
                              <th class="wd-10p"><?= '2022 - 2023' ?> </th>
                              <th class="wd-10p"><?=  'Coulibaly Junior' ?></th>
                              <th class="wd-10p"><?= '5ème' ?></th>
                              <th class="wd-10p"><?= 'Orange Money'?></th>
                              <th class="wd-10p"><?= '800 000 FCFA'?></th>
                              <th class="wd-10p"><?= '24 juin 2022'?></th>

                              
                            </tr>
                            <tr>
                              <th class="wd-10p"><?= '2022 - 2023' ?> </th>
                              <th class="wd-10p"><?=  'Coulibaly Junior' ?></th>
                              <th class="wd-10p"><?= '5ème' ?></th>
                              <th class="wd-10p"><?= 'Orange Money'?></th>
                              <th class="wd-10p"><?= '800 000 FCFA'?></th>
                              <th class="wd-10p"><?= '24 juin 2022'?></th>

                              
                            </tr>
                            <tr>
                              <th class="wd-10p"><?= '2022 - 2023' ?> </th>
                              <th class="wd-10p"><?=  'Coulibaly Junior' ?></th>
                              <th class="wd-10p"><?= '5ème' ?></th>
                              <th class="wd-10p"><?= 'Orange Money'?></th>
                              <th class="wd-10p"><?= '800 000 FCFA'?></th>
                              <th class="wd-10p"><?= '24 juin 2022'?></th>

                              
                            </tr>
                            <tr>
                              <th class="wd-10p"><?= '2022 - 2023' ?> </th>
                              <th class="wd-10p"><?=  'Coulibaly Junior' ?></th>
                              <th class="wd-10p"><?= '5ème' ?></th>
                              <th class="wd-10p"><?= 'Orange Money'?></th>
                              <th class="wd-10p"><?= '800 000 FCFA'?></th>
                              <th class="wd-10p"><?= '24 juin 2022'?></th>

                              
                            </tr>
                            <tr>
                              <th class="wd-10p"><?= '2022 - 2023' ?> </th>
                              <th class="wd-10p"><?=  'Coulibaly Junior' ?></th>
                              <th class="wd-10p"><?= '5ème' ?></th>
                              <th class="wd-10p"><?= 'Orange Money'?></th>
                              <th class="wd-10p"><?= '800 000 FCFA'?></th>
                              <th class="wd-10p"><?= '24 juin 2022'?></th>

                              
                            </tr>
                            <tr>
                              <th class="wd-10p"><?= '2022 - 2023' ?> </th>
                              <th class="wd-10p"><?=  'Coulibaly Junior' ?></th>
                              <th class="wd-10p"><?= '5ème' ?></th>
                              <th class="wd-10p"><?= 'Orange Money'?></th>
                              <th class="wd-10p"><?= '800 000 FCFA'?></th>
                              <th class="wd-10p"><?= '24 juin 2022'?></th>

                              
                            </tr>
                            <tr>
                              <th class="wd-10p"><?= '2022 - 2023' ?> </th>
                              <th class="wd-10p"><?=  'Coulibaly Junior' ?></th>
                              <th class="wd-10p"><?= '5ème' ?></th>
                              <th class="wd-10p"><?= 'Orange Money'?></th>
                              <th class="wd-10p"><?= '800 000 FCFA'?></th>
                              <th class="wd-10p"><?= '24 juin 2022'?></th>

                              
                            </tr>
                            <tr>
                              <th class="wd-10p"><?= '2022 - 2023' ?> </th>
                              <th class="wd-10p"><?=  'Coulibaly Junior' ?></th>
                              <th class="wd-10p"><?= '5ème' ?></th>
                              <th class="wd-10p"><?= 'Orange Money'?></th>
                              <th class="wd-10p"><?= '800 000 FCFA'?></th>
                              <th class="wd-10p"><?= '24 juin 2022'?></th>

                              
                            </tr>
                            <tr>
                              <th class="wd-10p"><?= '2022 - 2023' ?> </th>
                              <th class="wd-10p"><?=  'Coulibaly Junior' ?></th>
                              <th class="wd-10p"><?= '5ème' ?></th>
                              <th class="wd-10p"><?= 'Orange Money'?></th>
                              <th class="wd-10p"><?= '800 000 FCFA'?></th>
                              <th class="wd-10p"><?= '24 juin 2022'?></th>

                              
                            </tr>
                            
                    </tbody>
                  </table>
                </div><!-- table-wrapper -->

                <!-- BASIC MODAL -->
                <div id="add" class="modal fade">
                    <div class="modal-dialog modal-dialog-vertical-center modal-lg" role="document">
                        <!-- <form action="add_super_user" class="add_super_user" method="post"> -->
                            <div class="modal-content  modal-lg">
                                <div class="modal-header">
                                <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Ajouter une activité
                                </h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>
                                <div class="modal-body">


                                
                                <?php global $super_user; ?>
                   
                        <div class="section-alert"></div>
                        <br>
                        <div class="tab-content br-profile-body" style="background: #fff;">
                            <div class="tab-pane fade active show " id="posts">
                                <div class="col-md-12 text-center">

                                <form method="post" action="add_activite" class="add_activite" enctype="multipart/form-data">

                                    <div class="form-row">
                                        <div class="form-group col-md-6 text-dark">
                                        <label for="inputCity">Libellé</label>
                                        <input type="text" class="form-control" id="inputCity" name="libelle" required>
                                        </div>
                                        <div class="form-group col-md-4 text-dark">
                                        <label for="inputState" >Type</label>
                                        <select id="inputState" name="type" class="form-control" required>
                                            <option selected>Choisir...</option>
                                            <option name="seminaire">Séminaire</option>
                                            <option name="retraite">Retraite</option>
                                            <option name="dons">Dons</option>
                                            <option name="evenement">Evenement</option>
                                        </select>
                                        </div>
                                        <div class="form-group col-md-2 text-dark">
                                        <label for="inputZip">Montant</label>
                                        <input type="number" class="form-control" id="inputZip" name="montant" required>
                                        </div>
                                    </div><br>
                                    <div class="form-row">
                                    <div class="form-group col-md-6 text-dark">
                                        <label for="inputCity">Date</label>
                                        <input type="date" class="form-control" id="inputCity" name="date" required>
                                        </div>
                                        <div class="form-group col-md-6 text-dark">
                                        <label for="inputCity">Lieu</label>
                                        <input type="text" class="form-control" id="inputCity" name="lieu" required>
                                        </div>

                                    </div>
                                    <div class="form-row">

                                    <div class="col-6 text-dark">
                                        <label for="inputAddress">Description</label>
                                        <textarea class="form-control rounded-0" id="exampleFormControlTextarea1" rows="10" name="description" required></textarea>
                                    
                                        </div>
                                        <div class="col-md-6 text-dark">
                                        
                                        <a href="#" class=""><label style="cursor: pointer;"  for="aovatar" ><img id="blah"  src="" alt=""></label></a>

                                                    <input type="file" name="image" style="display: none" id="aovatar" >

                                                    <label for="aovatar" style="cursor: pointer;" >
                                                      <a class="btn btn-sm  text-light bg-primary btn-block">Charger une image</a>
                                                    </label>
                                            
                                              </div>
                                        
                                        </div><br><br>



                                        <input type="hidden" class="form-control" id="inputZip" name="super_user_id" value="<?= $super_user->id;?>">
                                        
                                        <!-- <button class='btn btn-info btn-lg btn-block' id="add_activite" type="submit">Ajouter</button> -->
                                        
                               
                                
                                
                                
                            </div>

                        </div><!-- tab-pane -->
                     
                      <!-- </form> -->
                    </div><!-- br-mainpanel -->

                                    
                                </div>
                                <div class="modal-footer">
                                <button class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" id="add_activite">Ajouter</button>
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
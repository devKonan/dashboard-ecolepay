<?php 
// ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);
global $super_user; ?>  

<!-- ########## START: MAIN PANEL ########## -->
<div class="br-mainpanel">
    <div class="col-sm-12 bg-info pd-30">
        <div class="row">
        <div class="col-sm-2">
           
        <h4 class="tx-gray-800 mg-b-5 text-white">Frais d'écolage </h4>
        </div>
        <div class="col-sm-4">
          <form method="post"action="">

          <input type="date" name="date1">
          <input type="date" name="date2">
          <input type="submit" value="Calculer">

          </form>
        </div>
        <div class="col-sm-6">
          <?php
                    if (isset($_POST['date1']) && isset($_POST['date2'])) {
                      $date1 = $_POST['date1'];
                      $date2 = $_POST['date2'];
                      ?>
                <?php 
                foreach (payer::fraisEcolageInter($super_user->id_ecole, $date1, $date2) as $var): ?>
                        <h4 class="tx-gray-800 mg-b-5">Total de la période: <?= number_format($var['sum'], 0, ",", " ").' '?><sup><small>FCFA</small></sup></h4>
                        <?php endforeach?>
          <?php
            }else{
                ?>
                <?php 

                foreach (payer::TotalFraisEcolage($super_user->id_ecole) as $var): ?>
                  <h4 class="tx-gray-800 mg-b-5 ">Total : <?= number_format($var['sum'], 0, ",", " ").' '?><sup><small>FCFA</small></sup></h4>
                  <?php endforeach?>
                  <?php
            }
          ?>
        </div>
        
      </div><!-- d-flex -->
      </div>

      <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
          <div class="col-12">
          <div class="row row-sm mg-t-20">
  <div class="col-12">
    <div class="card pd-0 bd-0 shadow-base">
      <div class="pd-x-20 pd-t-30 pd-b-15">
        
        <!-- <div class="d-flex align-items-center justify-content-between">
            <h5 class="tx-gray-800 mg-b-5">Ajouter <button data-toggle="modal" data-target="#add" class="btn btn-info btn-sm"><i class="fa fa-plus"></i></button></h5>
        </div> -->
        <div class="section-alert"></div>
        <div class="table-wrapper">
        <div class="d-flex flex-row-reverse">
          
          </div>
       
          
          <table id="datatable1" class="table display table-responsive nowrap bg-secondary">

          <?php
                    if (isset($_POST['date1']) && isset($_POST['date2'])) {
                      $date1 = $_POST['date1'];
                      $date2 = $_POST['date2'];
                      ?>
                      <!-- ------------------------------- -->
                      <thead > 
                <tr>
                  <th class="wd-10p">Service</th>
                  <th class="wd-10p">Montant</th>
                  <!-- <th class="wd-10p">Modalité Paiement</th> -->
                  <th class="wd-10p">Moyen de paiement</th>
                  <th class="wd-10p">Nom de l'élève</th>
                  <th class="wd-10p">Classe</th>
                  <th class="wd-10p">Référence</th>
                  <th class="wd-10p">Profil parent d'élève</th>
                  <th class="wd-10p">Date de transaction</th>

                </tr>
              </thead>
              <tbody id="body-dashboard">
                
                    <?php 
                    $ecole = ecoles::find($super_user->id_ecole);

                    foreach (payer::fraisDecolage($ecole->id, $date1, $date2) as $payer): ?>
                    <tr>
                      <th class="wd-10p"><?= $payer->type ?> </th>
                      <th class="wd-10p"><?= number_format($payer->montant_initial,0,","," "). ' CFA'?></th>
                      <!-- <th class="wd-10p"><?= $payer->echeancier ?></th> -->
                      <th class="wd-10p"><?= $payer->mode_paiement ?></th>
                      <th class="wd-10p"><?= $payer->eleve ?></th>
                      <th class="wd-10p"><?= $payer->classe ?></th>
                      <th class="wd-10p"><?= $payer->reference ?></th>
                      <th class="wd-10p"><?= $payer->nom_parent ?></th>
                      <th class="wd-10p"><?= dateFr($payer->date_transaction) ?></th>


                      
                    </tr>
                    <?php endforeach ?>
            </tbody>


          <?php
            }else{
                ?>
                 <thead > 
                <tr>
                  <th class="wd-10p">Service</th>
                  <th class="wd-10p">Montant</th>
                  <!-- <th class="wd-10p">Modalité Paiement</th> -->
                  <th class="wd-10p">Moyen de paiement</th>
                  <th class="wd-10p">Nom de l'élève</th>
                  <th class="wd-10p">Prénom de l'élève</th>
                  <th class="wd-10p">Classe</th>
                  <th class="wd-10p">Référence</th>
                  <th class="wd-10p">Profil parent d'élève</th>
                  <th class="wd-10p">Date de transaction</th>

                </tr>
              </thead>
              <tbody id="body-dashboard">
                    <?php 
                    $ecole = ecoles::find($super_user->id_ecole);

                    foreach (payer::allFraisEcolage($ecole->id) as $payer): ?>
                    <tr>
                      <th class="wd-10p"><?= $payer->type ?> </th>
                      <th class="wd-10p"><?= number_format($payer->montant_initial,0,","," "). ' CFA'?></th>
                      <!-- <th class="wd-10p"><?= $payer->echeancier ?></th> -->
                      <th class="wd-10p"><?= $payer->mode_paiement ?></th>
                      <th class="wd-10p"><?= $payer->nom_eleve ?></th>
                      <th class="wd-10p"><?= $payer->prenom_eleve ?></th>
                      <th class="wd-10p"><?= $payer->classe ?></th>
                      <th class="wd-10p"><?= $payer->reference ?></th>
                      <th class="wd-10p"><?= $payer->nom_parent ?></th>
                      <th class="wd-10p"><?= dateFr($payer->date_transaction) ?></th>
                    </tr>
                    <?php endforeach ?>
            </tbody>
                  <?php
            }
          ?>
            
           
          </table>
        </div><!-- table-wrapper -->

        

      </div>
    </div><!-- card -->

  </div><!-- col-9 -->
</div><!-- row -->

          </div><!-- col-9 -->
        </div><!-- row -->

      </div><!-- br-pagebody -->
    </div><!-- br-mainpanel -->
    <!-- ########## END: MAIN PANEL ########## -->
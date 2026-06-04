<?php global $super_user;
ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL); ?> 

    <?php  $school = ecoles::find($_GET['id']); ?> 

<!-- ########## START: MAIN PANEL ########## -->


    <div class="br-mainpanel">
      <div class="row">
      <div class="pd-30">
      
        <h5 class="tx-gray-800 mg-b-5">Dashboard - 
          
        <?php 
      echo 'PAIEMENT - '.$school->libelle;
      ?>  
      </h5>
      </div><!-- d-flex -->
        <div class="pd-30">
          <form method="post"action="">

          <input type="date" name="date1">
          <input type="date" name="date2">
          <input type="submit" value="Calculer">

          </form>
          </div>
        <div class="pd-30"></div>
      <div class="pd-30">
          <?php
                    if (isset($_POST['date1']) && isset($_POST['date2'])) {
                      $date1 = $_POST['date1'];
                      $date2 = $_POST['date2'];
                      ?>
                <?php 
                foreach (payer::accueilScolariteInter($school->id, $date1, $date2) as $var): ?>
                        <h4 class="tx-gray-800 mg-b-5">Total de la période du <?= dateFrNoTime($date1) .' Au '. dateFrNoTime($date2)?>: </h4>
                        <?php endforeach?>
                        
          <?php
            }else{
                ?>
                <?php 

                // foreach (payer::Total($school->id) as $var): ?>
                  <!-- <h4 class="tx-gray-800 mg-b-5 ">Total : <?= number_format($var['sum'], 0, ",", " ").' '?><sup><small>FCFA</small></sup></h4> -->
                  <?php
                  //  endforeach
                   ?>
                  <?php
            }
          ?>
        
        </div>
      </div>
      
      <?php
                    if (isset($_POST['date1']) && isset($_POST['date2'])) {
                      $date1 = $_POST['date1'];
                      $date2 = $_POST['date2'];
                      ?>
      <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm">
          <div class="col-sm-6 col-xl-3 d-none">
            <div class="bg-teal rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="ion ion-monitor tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">SOLDE</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                    <span id="amount" >
                <?php foreach (payer::AccueilFraisEcolage($school->id) as $var): ?>
                  <?= number_format($var['sum'], 0, ",", " ").' '?></span> <sup><small>FCFA</small></sup></p>
                  <?php endforeach?>

                  <span class="tx-11 tx-roboto tx-white-6"></span>
                </div>
              </div>
            </div>
          </div><!-- col-3 -->
          <div class="col-sm-6 col-xl-3">
            <div class="bg-danger rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="ion ion-monitor tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Frais d'écolage</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                    <span id="amount" >
                    <?php foreach (payer::AccueilFraisEcolageInter($school->id, $date1, $date2) as $var): ?>
                  <?= number_format($var['sum'], 0, ",", " ").' '?></span> <sup><small>FCFA</small></sup></p>
                  <?php endforeach?> 
                  <span class="tx-11 tx-roboto tx-white-6"></span>
                </div>
              </div>
            </div>
          </div><!-- col-3 -->
          <div class="col-sm-6 col-xl-3">
            <div class="bg-primary rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="ion ion-monitor tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Extra Scolaire</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                    <span id="amount" >
                    <?php foreach (payer::AccueilFraisXtraInter($school->id, $date1, $date2) as $var): ?>
                  <?= number_format($var['sum'], 0, ",", " ").' '?></span> <sup><small>FCFA</small></sup></p>
                  <?php endforeach?>
                  <span class="tx-11 tx-roboto tx-white-6"></span>
                </div>
              </div>
            </div>
          </div><!-- col-3 -->
          <div class="col-sm-6 col-xl-3">
            <div class="bg-br-primary rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="fa fa-list tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                    <span id="amount" >
                    <?php
                    $ecole = ecoles::find($school->id);
                    foreach (payer::TotalInter($ecole->id, $date1, $date2) as $var): ?>
                  <?= number_format($var['sum'], 0, ",", " ").' '?></span> <sup><small>FCFA</small></sup></p>
                  <?php endforeach?>
                  <span class="tx-11 tx-roboto tx-white-6"></span>
                </div>
              </div>
            </div>
          </div><!-- col-3 -->
        </div><!-- row -->


      </div><!-- br-pagebody -->
      <?php
            }else{
                ?>
               <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm">
          <div class="col-sm-6 col-xl-3 d-none">
            <div class="bg-teal rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="ion ion-monitor tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">SOLDE</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                    <span id="amount" >
                <?php foreach (payer::AccueilFraisEcolage($school->id) as $var): ?>
                  <?= number_format($var['sum'], 0, ",", " ").' '?></span> <sup><small>FCFA</small></sup></p>
                  <?php endforeach?>

                  <span class="tx-11 tx-roboto tx-white-6"></span>
                </div>
              </div>
            </div>
          </div><!-- col-3 -->
          <div class="col-sm-6 col-xl-3">
            <div class="bg-danger rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="ion ion-monitor tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Frais d'écolage</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                    <span id="amount" >
                    <?php foreach (payer::AccueilFraisEcolage($school->id) as $var): ?>
                  <?= number_format($var['sum'], 0, ",", " ").' '?></span> <sup><small>FCFA</small></sup></p>
                  <?php endforeach?> 
                  <span class="tx-11 tx-roboto tx-white-6"></span>
                </div>
              </div>
            </div>
          </div><!-- col-3 -->
          <div class="col-sm-6 col-xl-3">
            <div class="bg-primary rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="ion ion-monitor tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Extra Scolaire</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                    <span id="amount" >
                    <?php foreach (payer::AccueilFraisXtra($school->id) as $var): ?>
                  <?= number_format($var['sum'], 0, ",", " ").' '?></span> <sup><small>FCFA</small></sup></p>
                  <?php endforeach?>
                  <span class="tx-11 tx-roboto tx-white-6"></span>
                </div>
              </div>
            </div>
          </div><!-- col-3 -->
          <div class="col-sm-6 col-xl-3">
            <div class="bg-br-primary rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="fa fa-list tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                    <span id="amount" >
                    <?php
                    $ecole = ecoles::find($school->id);
                    foreach (payer::Total($ecole->id) as $var): ?>
                  <?= number_format($var['sum'], 0, ",", " ").' '?></span> <sup><small>FCFA</small></sup></p>
                  <?php endforeach?>
                  <span class="tx-11 tx-roboto tx-white-6"></span>
                </div>
              </div>
            </div>
          </div><!-- col-3 -->
        </div><!-- row -->


      </div><!-- br-pagebody -->
                  <?php
            }
          ?>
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
                    $ecole = ecoles::find($school->id);

                    foreach (payer::accueilScolariteInter2($ecole->id, $date1, $date2) as $payer): ?>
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
                    $ecole = ecoles::find($school->id);

                    foreach (payer::payments($ecole->id) as $payer): ?>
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

</div><!-- br-pagebody -->
    </div><!-- br-mainpanel -->



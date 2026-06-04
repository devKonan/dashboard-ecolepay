    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
    <div class="col-sm-12 bg-info pd-30">
        <div class="row">
        <div class="col-sm-3">
        <h4 class="tx-gray-800 mg-b-5 text-white">Scolarité</h4>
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
              <div class="pd-x-20 pd-t-30 pd-b-15 row">
                
               
               
                    <?php foreach(ecoles::all() as $ecoles): ?>
                    <!-- <div class="col-sm-2 col-xl-2"> -->
                    <div class="col-md-3"><br>
                    <a href="scolarite-ecole-<?= $ecoles->id?>">
                      <div class="bg-dark rounded overflow-hidden">
                      <div class="pd-25 d-flex align-items-center">
                        <i class="fa fa-graduation-cap tx-60 lh-0 tx-white op-7"></i>
                        <div class="mg-l-20">
                          <!-- <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL</p> -->
                          <p class="tx-18 tx-white tx-lato tx-bold mg-b-2 lh-1"><?= $ecoles->libelle  ?></p>
                          <span class="tx-11 tx-roboto tx-white-6"></span>
                        </div>
                      </div>
                    </div>
                    </a>
                    </div><!-- col-3 -->
                    <?php endforeach ?>
                    
                 


               

              </div>
            </div><!-- card -->

          </div><!-- col-9 -->
        </div><!-- row -->

      </div><!-- br-pagebody -->
    </div><!-- br-mainpanel -->
    <!-- ########## END: MAIN PANEL ########## -->
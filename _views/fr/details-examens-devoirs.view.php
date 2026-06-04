<?php 
ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);
$school = classes::find($_GET['id']); ?>
     <!-- ########## START: MAIN PANEL ########## -->
     <div class="br-mainpanel">
      <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white">Examens & Devoirs</h4>
        <!-- <p class="mg-b-0">Espace administrateur Mermoz</p> -->
      </div><!-- d-flex -->

      <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
          <div class="col-12">
            <div class="card pd-0 bd-0 shadow-base">
              <div class="pd-x-20 pd-t-30 pd-b-15">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="tx-gray-800 mg-b-5">Ajouter un examens/devoir <button data-toggle="modal" data-target="#add" class="btn btn-info btn-sm"><i class="fa fa-plus"></i></button></h5>
                </div><!-- d-flex -->
                <div class="section-alert"></div>
                <div class="table-wrapper">
                  <table id="datatable1" class="table display table-responsive nowrap">
                    <thead>
                        <tr>
                          <th class="wd-15p">Nom & prénom(s)</th>
                          <th class="wd-15p">Classe</th>
                          <th class="wd-15p">Téléphone</th>
                          <th class="wd-15p">Email</th>
                          <th class="wd-15p">Date d'ajout</th>
                          <th class="wd-15p">Action</th>
                        </tr>
                      </thead>
                      <tbody id="body-dashboard">
                       
                    </tbody>
                  </table>
                </div><!-- table-wrapper -->


              </div>
            </div><!-- card -->

          </div><!-- col-9 -->
        </div><!-- row -->

      </div><!-- br-pagebody -->
    </div><!-- br-mainpanel -->
    <!-- ########## END: MAIN PANEL ########## -->
<?php
ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);
$classe = classes::find($_GET['id']); 

session_start();
$_SESSION['classe'] = $classe->classe;
?>
<div class="br-mainpanel">
  <div class="pd-30 bg-info">
    <h4 class="tx-gray-800 mg-b-5 text-white">Informations prof. <?= $classe->classe ?></h4>
  </div>

  <div class="br-pagebody mg-t-5 pd-x-20">

    <div class="row row-sm mg-t-20">
      <div class="col-12">
        <div class="card pd-0 bd-0 shadow-base">
          <div class="pd-x-20 pd-t-30 pd-b-15">
            <div class="d-flex align-items-center justify-content-between">
              <h5 class="tx-gray-800 mg-b-5">Ajouter un professeur <a href="add-prof" class="btn btn-info btn-sm"><i class="fa fa-plus"></i></a></h5>
            </div>
            <div class="section-alert"></div>
            <div class="table-wrapper">
              <table id="datatable1" class="table display table-responsive nowrap">
                <thead>
                  <tr>
                    <th class="wd-15p">Nom & prénom(s)</th>
                    <th class="wd-15p">Classe</th>
                    <th class="wd-15p">Matière</th>
                    <th class="wd-15p">Téléphone</th>
                    <th class="wd-15p">Email</th>
                    <th class="wd-15p">Date d'ajout</th>
                    <th class="wd-15p">Action</th>
                  </tr>
                </thead>
                <tbody id="body-dashboard">
                  <?php foreach (tb_prof::proflist($classe->classe) as $prof) : ?>
                    <tr>
                      <th class="wd-10p"><?= $prof->nom . ' ' . $prof->prenom ?> </th>
                      <th class="wd-10p"><?= $classe->classe ?></th>
                      <th class="wd-10p"><?= $prof->matiere ?></th>
                      <th class="wd-10p"><?= $prof->telephone ?></th>
                      <th class="wd-10p"><?= $prof->email ?></th>
                      <th class="wd-10p"><?= dateFr($prof->date_add) ?></th>
                      <th class="wd-10p">
                        <i class="fa fa-edit text-primary"></i>&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa fa-trash text-danger"></i>
                      </th>
                    </tr>
                  <?php endforeach ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>
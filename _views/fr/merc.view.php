<?php
session_start();
$classe = $_SESSION['classe'];
$_SESSION['jour'] = 'Mercredi';
?>
<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white">Emploi du temps <?= $classe ?> - Mercredi</h4>
    </div>

    <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card pd-0 bd-0 shadow-base">
                    <div class="pd-x-20 pd-t-30 pd-b-15">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="tx-gray-800 mg-b-5">Ajouter un programme <a href="add-program" class="btn btn-info btn-sm"><i class="fa fa-plus"></i></a></button></h5>
                        </div>
                        <div class="section-alert"></div>
                        <div class="table-wrapper">
                            <table id="datatable1" class="table display table-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th class="wd-15p">Semestre</th>
                                        <th class="wd-15p">Matière</th>
                                        <th class="wd-15p">Classe</th>
                                        <th class="wd-15p">Prof.</th>
                                        <th class="wd-15p">Heure de début</th>
                                        <th class="wd-15p">Heure de fin</th>
                                        <th class="wd-15p">Date d'ajout</th>
                                        <th class="wd-15p">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="body-dashboard">
                                    <?php foreach (tb_emploidutemps::list($classe,'Mercredi') as $emploidutemps) : ?>
                                        <tr>
                                            <th class="wd-10p"><?= $emploidutemps->semestre ?> </th>
                                            <th class="wd-10p"><?= $emploidutemps->matiere ?> </th>
                                            <th class="wd-10p"><?= $classe ?></th>
                                            <th class="wd-10p"><?= $emploidutemps->prof ?> </th>
                                            <th class="wd-10p"><?= $emploidutemps->heure_debut ?> </th>
                                            <th class="wd-10p"><?= $emploidutemps->heure_fin ?> </th>
                                            <th class="wd-10p"><?= dateFr($emploidutemps->date_add) ?></th>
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
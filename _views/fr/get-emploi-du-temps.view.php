<?php
$classe = classes::find($_GET['id']);

session_start();
$_SESSION['classe'] = $classe->classe;
?>
<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white">Emploi du temps <?= $classe->classe ?></h4>
    </div>

    <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card pd-0 bd-0 shadow-base">
                    <div class="pd-x-20 pd-t-30 pd-b-15">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="tx-gray-800 mg-b-5">Ajouter un devoir <a href="add-devoir" class="btn btn-info btn-sm"><i class="fa fa-plus"></i></a></button></h5>
                        </div>
                        <div class="section-alert"></div>
                        <div class="table-wrapper">
                            <table id="datatable1" class="table display table-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th class="wd-15p">Semestre</th>
                                        <th class="wd-15p">Matière</th>
                                        <th class="wd-15p">Classe</th>
                                        <th class="wd-15p">Date prévue</th>
                                        <th class="wd-15p">Heure de début</th>
                                        <th class="wd-15p">Heure de fin</th>
                                        <th class="wd-15p">Date d'ajout</th>
                                        <th class="wd-15p">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="body-dashboard">
                                    <?php foreach (tb_devoirs::devoirlist($classe->classe) as $devoir) : ?>
                                        <tr>
                                            <th class="wd-10p"><?= $devoir->semestre ?> </th>
                                            <th class="wd-10p"><?= $devoir->matiere ?> </th>
                                            <th class="wd-10p"><?= $classe->classe ?></th>
                                            <th class="wd-10p"><?= dateFrNotime($devoir->date) ?> </th>
                                            <th class="wd-10p"><?= $devoir->heure_debut ?> </th>
                                            <th class="wd-10p"><?= $devoir->heure_fin ?> </th>
                                            <th class="wd-10p"><?= dateFr($devoir->date_add) ?></th>
                                            <th class="wd-10p">
                                                <i class="fa fa-edit text-primary"></i>&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa fa-trash text-danger"></i>
                                            </th>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- BASIC MODAL -->
                        <div id="add" class="modal fade">
                            <div class="modal-dialog modal-dialog-vertical-center modal-lg" role="document">
                                <form action="add_tb_matiere" class="add_tb_matiere" method="post">
                                    <div class="modal-content  modal-lg">
                                        <div class="modal-header">
                                            <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Ajouter une matière</h6>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">

                                            <div class="row">
                                                <div class="col-lg">
                                                    <input class="form-control" type="text" name="libelle" placeholder="Entrez le libellé" required>

                                                </div><!-- col -->
                                                <div class="col-lg mg-t-10 mg-lg-t-0">
                                                    <input class="form-control" type="text" name="classe" value="<?= $classe->classe ?>" readonly>

                                                </div><!-- col -->
                                            </div>
                                            <br>

                                            <br>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" id="add_tb_matiere">Ajouter</button>
                                            <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-dismiss="modal">Fermer</button>
                                        </div>
                                    </div>
                                </form>
                            </div><!-- modal-dialog -->
                        </div><!-- modal -->
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
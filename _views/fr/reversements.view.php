<?php
global $super_user;
?>
<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white"> Reversements</h4>
        <!-- <p class="mg-b-0 text-dark">Véhicules</p> -->
    </div><!-- d-flex -->

    <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card pd-0 bd-0 shadow-base">
                    <div class="pd-x-20 pd-t-30 pd-b-15">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="tx-gray-800 mg-b-5"> <a href="withdraw"> <button
                                        class="btn btn-info btn-sm">Demander un reversement</button></a></h5>
                        </div><!-- d-flex -->
                        <div class="section-alert"></div>
                        <div class="table-wrapper">
                            <table id="datatable1" class="table display table-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th class="wd-15p">Montant</th>
                                        <th class="wd-15p">Statut</th>
                                        <th class="wd-15p">Date de demande</th>
                                        <th class="wd-15p">Note</th>
                                        <th class="wd-15p">Date d'approbation</th>
                                    </tr>
                                </thead>
                                <tbody id="body-dashboard">
                                    <?php foreach (reversements::getReversements($super_user->id_ecole) as $reversement): ?>
                                    <tr>
                                        <th class="wd-15p">
                                            <?= number_format($reversement->montant, 0, ",", " ") . ' FCFA' ?></th>
                                        <th class="wd-15p"><?= payee($reversement->statut) ?></th>
                                        <th class="wd-15p"><?= dateFrNoTime($reversement->date_demande) ?></th>
                                        <th class="wd-15p"><?= $reversement->note ?></th>
                                        <th class="wd-15p">
                                            <?php
                        if ($reversement->date_approbation == '0000-00-00') {
                          echo null;
                        } else {
                          echo dateFrNoTime($reversement->date_approbation);
                        }
                        ?>
                                        </th>

                                    </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div><!-- table-wrapper -->



                    </div>
                </div><!-- card -->

            </div><!-- col-9 -->
        </div><!-- row -->

    </div><!-- br-pagebody -->
</div><!-- br-mainpanel -->
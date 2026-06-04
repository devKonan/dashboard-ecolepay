<?php
global $super_user;
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);


?>
<div class="br-mainpanel">
    <div class="row">
        <div class="pd-30">
            <h4 class="tx-gray-800 mg-b-5">Demande de reversement</h4>
        </div><!-- d-flex -->
    </div>
    <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm">
            <div class="col-sm-6 col-xl-3">
                <div class="bg-teal rounded overflow-hidden">
                    <div class="pd-25 d-flex align-items-center">
                        <!--<i class="fa fa-car tx-60 lh-0 tx-white op-7"></i>-->
                        <!-- <img src="_files/orange.png" alt="" style="width:50px"> -->
                        <div class="mg-l-20">
                            <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">SOLDE</p>
                            <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                <?php
                $total = payer::getSoldeActuel($super_user->id_ecole);
                echo number_format($total, 0, ",", " ") . ' '
                ?><sup><small>FCFA</small></sup>
                            </p>
                            <span class="tx-11 tx-roboto tx-white-6"></span>
                        </div>
                    </div>
                </div>
            </div><!-- col-3 -->
            <div class="col-sm-6 col-xl-3">
                <div class="bg-danger rounded overflow-hidden">
                    <div class="pd-25 d-flex align-items-center">
                        <!--<i class="fa fa-address-card tx-60 lh-0 tx-white op-7"></i>-->
                        <!-- <img src="_files/mtn.png" alt="" style="width:50px"> -->
                        <div class="mg-l-20">
                            <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">REVERSEMENTS
                            </p>
                            <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                <?php
                $total = payer::getTotalReversement($super_user->id_ecole);
                echo number_format($total, 0, ",", " ") . ' '
                ?><sup><small>FCFA</small></sup>
                            </p>
                            <span class="tx-11 tx-roboto tx-white-6"></span>
                        </div>
                    </div>
                </div>
            </div><!-- col-3 -->
            <div class="col-sm-6 col-xl-3">
                <div class="bg-primary rounded overflow-hidden">
                    <div class="pd-25 d-flex align-items-center">
                        <!--<i class="fa fa-address-card tx-60 lh-0 tx-white op-7"></i>-->
                        <!-- <img src="_files/moov.png" alt="" style="width:50px"> -->
                        <div class="mg-l-20">
                            <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">AUJOURDHUI
                            </p>
                            <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                <?php
                $total = payer::montantCollecteAuj($super_user->id_ecole);
                echo number_format($total, 0, ",", " ") . ' '
                ?><sup><small>FCFA</small></sup>
                            </p>
                            <span class="tx-11 tx-roboto tx-white-6"></span>
                        </div>
                    </div>
                </div>
            </div><!-- col-3 -->
            <div class="col-sm-6 col-xl-3">
                <div class="bg-info rounded overflow-hidden">
                    <div class="pd-25 d-flex align-items-center">
                        <!--<i class="fa fa-address-book tx-60 lh-0 tx-white op-7"></i>-->
                        <!-- <img src="_files/wave.png" alt="" style="width:50px"> -->
                        <div class="mg-l-20">
                            <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Hier</p>
                            <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">
                                <?php
                $total = payer::montantCollecteHier($super_user->id_ecole);
                echo number_format($total, 0, ",", " ") . ' '
                ?><sup><small>FCFA</small></sup>
                            </p>
                            <span class="tx-11 tx-roboto tx-white-6"></span>
                        </div>
                    </div>
                </div>
            </div><!-- col-3 -->
        </div><!-- row -->


        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card bd-0">
                    <div class="card-header bg-info text-white">Indiquez le montant à reverser</div><!-- card-header -->
                    <div class="card-body bd bd-t-0 rounded-bottom shadow-base">
                        <div class="form-layout form-layout-1">
                            <form action="add_reversements" class="add_reversements" method="post">

                                <div class="row mg-b-25">

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Montant <span
                                                    class="tx-danger">*</span></label>
                                            <input class="form-control" type="number" name="montant"
                                                placeholder="Saisissez le montant à reverser" required>
                                        </div>
                                    </div><!-- col-4 -->

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Mode <span
                                                    class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="vir" value="Virement bancaire"
                                                readonly>
                                            <input class="form-control" type="hidden" name="id_ecole"
                                                value="<?= $super_user->id_ecole ?>">

                                        </div>
                                    </div><!-- col-4 -->

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Note</label>
                                            <input class="form-control" type="text" name="note">

                                        </div>
                                    </div><!-- col-4 -->

                                </div><!-- row -->


                                <div class="form-layout-footer">

                                    <a class="btn btn-secondary text-white" id="">Annuler</a>
                                    <button class="btn btn-info text-right" id="add_reversements">Soumettre</button>
                                </div><!-- form-layout-footer -->
                            </form>
                        </div><!-- form-layout -->
                    </div><!-- card-body -->
                </div><!-- card -->


            </div><!-- col-9 -->
        </div><!-- row -->


    </div><!-- br-pagebody -->
</div><!-- br-mainpanel -->
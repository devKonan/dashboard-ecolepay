<?php
$classe = classes::find($_GET['id']);

session_start();
$_SESSION['classe'] = $classe->classe;
?>
<div class="br-mainpanel">
    <div class="col-sm-12 bg-info pd-30">
        <div class="row">
            <div class="col-sm-12 text-center">
                <h4 class="tx-gray-800 mg-b-5 text-white">Emploi du temps <?= $_SESSION['classe'] ?> </h4>
            </div>

        </div><!-- d-flex -->
    </div>

    <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card pd-0 bd-0 shadow-base">
                    <div class="pd-x-20 pd-t-30 pd-b-15 row">

                        <div class="col-md-3"><br>
                            <a href="lund">
                                <div class="bg-dark rounded overflow-hidden">
                                    <div class="pd-25 d-flex align-items-center">
                                        <i class="fa fa-graduation-cap tx-60 lh-0 tx-white op-7"></i>
                                        <div class="mg-l-20">
                                            <!-- <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL</p> -->
                                            <p class="tx-18 tx-white tx-lato tx-bold mg-b-2 lh-1">Lundi</p>
                                            <span class="tx-11 tx-roboto tx-white-6"></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3"><br>
                            <a href="mard">
                                <div class="bg-dark rounded overflow-hidden">
                                    <div class="pd-25 d-flex align-items-center">
                                        <i class="fa fa-graduation-cap tx-60 lh-0 tx-white op-7"></i>
                                        <div class="mg-l-20">
                                            <!-- <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL</p> -->
                                            <p class="tx-18 tx-white tx-lato tx-bold mg-b-2 lh-1">Mardi</p>
                                            <span class="tx-11 tx-roboto tx-white-6"></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3"><br>
                            <a href="merc">
                                <div class="bg-dark rounded overflow-hidden">
                                    <div class="pd-25 d-flex align-items-center">
                                        <i class="fa fa-graduation-cap tx-60 lh-0 tx-white op-7"></i>
                                        <div class="mg-l-20">
                                            <!-- <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL</p> -->
                                            <p class="tx-18 tx-white tx-lato tx-bold mg-b-2 lh-1">Mercredi</p>
                                            <span class="tx-11 tx-roboto tx-white-6"></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3"><br>
                            <a href="jeud">
                                <div class="bg-dark rounded overflow-hidden">
                                    <div class="pd-25 d-flex align-items-center">
                                        <i class="fa fa-graduation-cap tx-60 lh-0 tx-white op-7"></i>
                                        <div class="mg-l-20">
                                            <!-- <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL</p> -->
                                            <p class="tx-18 tx-white tx-lato tx-bold mg-b-2 lh-1">Jeudi</p>
                                            <span class="tx-11 tx-roboto tx-white-6"></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3"><br>
                            <a href="vend">
                                <div class="bg-dark rounded overflow-hidden">
                                    <div class="pd-25 d-flex align-items-center">
                                        <i class="fa fa-graduation-cap tx-60 lh-0 tx-white op-7"></i>
                                        <div class="mg-l-20">
                                            <!-- <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL</p> -->
                                            <p class="tx-18 tx-white tx-lato tx-bold mg-b-2 lh-1">Vendredi</p>
                                            <span class="tx-11 tx-roboto tx-white-6"></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3"><br>
                            <a href="sam">
                                <div class="bg-dark rounded overflow-hidden">
                                    <div class="pd-25 d-flex align-items-center">
                                        <i class="fa fa-graduation-cap tx-60 lh-0 tx-white op-7"></i>
                                        <div class="mg-l-20">
                                            <!-- <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">TOTAL</p> -->
                                            <p class="tx-18 tx-white tx-lato tx-bold mg-b-2 lh-1">Samedi</p>
                                            <span class="tx-11 tx-roboto tx-white-6"></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div><!-- card -->
            </div><!-- col-9 -->
        </div><!-- row -->
    </div><!-- br-pagebody -->
</div><!-- br-mainpanel -->
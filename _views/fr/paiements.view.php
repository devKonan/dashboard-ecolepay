<?php  global $super_user; ?>
    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
      <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white">Paiements</h4>
        <p class="mg-b-0 text-white">Liste des paiements</p>
      </div><!-- d-flex -->



      <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
          <div class="col-12">
            <div class="card pd-0 bd-0 shadow-base">
              <div class="pd-x-20 pd-t-30 pd-b-15">
                <div class="d-flex align-items-center justify-content-between">
                </div><!-- d-flex -->
                <div class="section-alert"></div>
                <div class="table-wrapper" style="overflow-x: auto;">
                  <table id="datatable1" class="table display nowrap" style="min-width: 1200px;">
                  <thead >
                <tr>
                  <th class="wd-10p">Service</th>
                  <th class="wd-10p">Montant</th>
                  <th class="wd-10p">Moyen de paiement</th>
                  <th class="wd-10p">Nom de l'élève</th>
                  <!-- <th class="wd-10p">Prénom de l'élève</th> -->
                  <th class="wd-10p">Classe</th>
                  <th class="wd-10p">Référence</th>
                  <th class="wd-10p">Profil parent d'élève</th>
                  <th class="wd-10p">Date de transaction</th>
                  <th class="wd-10p">Matricule</th>
                  <th class="wd-10p">Second numéro</th>
                  <th class="wd-10p">Code famille</th>

                </tr>
              </thead>
                      <tbody id="body-dashboard">
                      <?php

                        foreach (payer::payments($super_user->id_ecole) as $payer): ?>
                        <tr>
                          <td class="wd-10p"><?= $payer->type ?> </td>
                          <td class="wd-10p"><?= number_format($payer->montant_initial,0,","," "). ' CFA'?></td>
                          <td class="wd-10p"><?= $payer->mode_paiement ?></td>
                          <td class="wd-10p"><?= $payer->eleve ?></td>
                          <td class="wd-10p"><?= $payer->classe ?></td>
                          <td class="wd-10p"><?= $payer->reference ?></td>
                          <td class="wd-10p"><?= $payer->nom_parent ?></td>
                          <td class="wd-10p"><?= dateFr($payer->date_transaction) ?></td>
                          <td class="wd-10p"><?= $payer->matricule_eleve ?></td>
                          <td class="wd-10p"><?= $payer->second_numero ?></td>
                          <td class="wd-10p"><?= $payer->code_famille ?></td>

                        </tr>
                        <?php endforeach ?>
                    </tbody>
                  </table>
                </div><!-- table-wrapper -->
                
                <!-- BASIC MODAL -->
                

              </div>
            </div><!-- card -->

          </div><!-- col-9 -->
        </div><!-- row -->

      </div><!-- br-pagebody -->
    </div><!-- br-mainpanel -->
    <!-- ########## END: MAIN PANEL ########## -->
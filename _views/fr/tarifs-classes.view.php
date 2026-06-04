<?php global $super_user;

$service_config = [
    'scolarite'        => ['label' => 'Scolarité',        'type' => 'Scolarite',        'icon' => 'fa-graduation-cap', 'color' => 'info'],
    'inscription'      => ['label' => 'Inscription',      'type' => 'Inscription',      'icon' => 'fa-pencil-square-o','color' => 'primary'],
    'cantine'          => ['label' => 'Cantine',          'type' => 'Cantine',          'icon' => 'fa-cutlery',        'color' => 'success'],
    'transport'        => ['label' => 'Transport',        'type' => 'Transport',        'icon' => 'fa-bus',            'color' => 'warning'],
    'internat'         => ['label' => 'Internat',         'type' => 'Internat',         'icon' => 'fa-bed',            'color' => 'dark'],
    'kits_scolaires'   => ['label' => 'Kits Scolaires',   'type' => 'Kits Scolaires',   'icon' => 'fa-shopping-bag',   'color' => 'teal'],
    'uniformes'        => ['label' => 'Uniformes',        'type' => 'Uniformes',        'icon' => 'fa-user',           'color' => 'danger'],
    'autres_paiements' => ['label' => 'Autres paiements', 'type' => 'Autres paiements', 'icon' => 'fa-money',          'color' => 'secondary'],
];
?>
<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white">Gestion des tarifs</h4>
    </div>
    <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card pd-0 bd-0 shadow-base">
                    <div class="pd-x-20 pd-t-30 pd-b-15">
                        <div class="section-alert"></div>
                        <ul class="nav nav-tabs mg-t-20" role="tablist">
                            <?php
                            $classes = classes::ListeClasses($super_user->id_ecole);
                            $active = true;
                            foreach ($classes as $classe_item) : ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $active ? 'active' : '' ?>" data-toggle="tab" href="#classe_<?= $classe_item->id ?>" role="tab">
                                    <i class="fa fa-money"></i> <?= $classe_item->classe ?>
                                </a>
                            </li>
                            <?php $active = false; endforeach ?>
                        </ul>
                        <div class="tab-content mg-t-20">
                            <?php
                            $active = true;
                            foreach ($classes as $classe_item) :
                                $tarifs_affecte = tb_tarifs::getByClasse($super_user->id_ecole, $classe_item->classe, 'affecte');
                                $tarifs_non_affecte = tb_tarifs::getByClasse($super_user->id_ecole, $classe_item->classe, 'non_affecte');
                            ?>
                            <div class="tab-pane fade <?= $active ? 'show active' : '' ?>" id="classe_<?= $classe_item->id ?>" role="tabpanel">

                                <!-- Tarifs Affectés -->
                                <div class="d-flex align-items-center mg-b-15">
                                    <span class="badge badge-primary" style="font-size: 13px; padding: 6px 14px;"><i class="fa fa-check mg-r-5"></i> Affectés</span>
                                    <span class="tx-gray-500 mg-l-10 tx-13"><?= $classe_item->classe ?></span>
                                </div>
                                <form action="save_tb_tarifs" method="post" class="save_tb_tarifs">
                                    <div class="row">
                                        <?php foreach ($service_config as $key => $cfg) : ?>
                                        <div class="col-lg-3 col-md-4 col-sm-6">
                                            <div class="form-group">
                                                <label class="form-control-label tx-bold">
                                                    <i class="fa <?= $cfg['icon'] ?> tx-<?= $cfg['color'] ?> mg-r-5"></i>
                                                    <?= $cfg['label'] ?> <small class="tx-gray-500">(FCFA)</small>
                                                </label>
                                                <input class="form-control" type="number" step="1" min="0"
                                                    name="<?= $key ?>"
                                                    value="<?= (int)($tarifs_affecte[$cfg['type']] ?? 0) ?>"
                                                    placeholder="0">
                                            </div>
                                        </div>
                                        <?php endforeach ?>
                                        <input type="hidden" name="classe" value="<?= $classe_item->classe ?>">
                                        <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                                        <input type="hidden" name="affectation" value="affecte">
                                    </div>
                                    <div class="form-layout-footer mg-t-10">
                                        <button class="btn btn-primary save-tb-tarifs-btn" type="submit">
                                            <i class="fa fa-save mg-r-5"></i> Enregistrer
                                        </button>
                                    </div>
                                </form>

                                <hr style="margin: 25px 0; border-top: 2px dashed #e2e6ea;">

                                <!-- Tarifs Non Affectés -->
                                <div class="d-flex align-items-center mg-b-15">
                                    <span class="badge badge-warning" style="font-size: 13px; padding: 6px 14px;"><i class="fa fa-minus-circle mg-r-5"></i> Non Affectés</span>
                                    <span class="tx-gray-500 mg-l-10 tx-13"><?= $classe_item->classe ?></span>
                                </div>
                                <form action="save_tb_tarifs" method="post" class="save_tb_tarifs">
                                    <div class="row">
                                        <?php foreach ($service_config as $key => $cfg) : ?>
                                        <div class="col-lg-3 col-md-4 col-sm-6">
                                            <div class="form-group">
                                                <label class="form-control-label tx-bold">
                                                    <i class="fa <?= $cfg['icon'] ?> tx-<?= $cfg['color'] ?> mg-r-5"></i>
                                                    <?= $cfg['label'] ?> <small class="tx-gray-500">(FCFA)</small>
                                                </label>
                                                <input class="form-control" type="number" step="1" min="0"
                                                    name="<?= $key ?>"
                                                    value="<?= (int)($tarifs_non_affecte[$cfg['type']] ?? 0) ?>"
                                                    placeholder="0">
                                            </div>
                                        </div>
                                        <?php endforeach ?>
                                        <input type="hidden" name="classe" value="<?= $classe_item->classe ?>">
                                        <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                                        <input type="hidden" name="affectation" value="non_affecte">
                                    </div>
                                    <div class="form-layout-footer mg-t-10">
                                        <button class="btn btn-warning save-tb-tarifs-btn" type="submit">
                                            <i class="fa fa-save mg-r-5"></i> Enregistrer
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <?php $active = false; endforeach ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

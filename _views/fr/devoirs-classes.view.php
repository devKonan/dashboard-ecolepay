<?php global $super_user; ?>
<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white">Gestion des devoirs</h4>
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
                            foreach($classes as $classe_item): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $active ? 'active' : '' ?>" data-toggle="tab" href="#classe_<?= $classe_item->id ?>" role="tab">
                                    <i class="fa fa-book"></i> <?= $classe_item->classe ?>
                                </a>
                            </li>
                            <?php $active = false; endforeach ?>
                        </ul>
                        <div class="tab-content mg-t-20">
                            <?php 
                            $active = true;
                            foreach($classes as $classe_item): 
                                $devoirs = tb_devoirs::devoirlist($classe_item->classe);
                            ?>
                            <div class="tab-pane fade <?= $active ? 'show active' : '' ?>" id="classe_<?= $classe_item->id ?>" role="tabpanel">
                                <div class="d-flex justify-content-between align-items-center mg-b-10">
                                    <h6 class="mg-b-0">Devoirs - <?= $classe_item->classe ?></h6>
                                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalDevoir_<?= $classe_item->id ?>">
                                        <i class="fa fa-plus"></i> Ajouter
                                    </button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Matière</th>
                                                <th>Date</th>
                                                <th>Heure début</th>
                                                <th>Heure fin</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(empty($devoirs)): ?>
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">
                                                        <i class="fa fa-info-circle"></i> Aucun devoir pour cette classe
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach($devoirs as $devoir): ?>
                                                    <tr>
                                                        <td><?= $devoir->matiere ?></td>
                                                        <td><?= date('d/m/Y', strtotime($devoir->date)) ?></td>
                                                        <td><?= $devoir->heure_debut ?></td>
                                                        <td><?= $devoir->heure_fin ?></td>
                                                        <td>
                                                            <button class="btn btn-primary btn-xs" onclick="editDevoir(<?= $devoir->id ?>, '<?= $devoir->classe ?>')">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                            <i onclick="deleted('<?= $devoir->id ?>','delete_tb_devoirs')">
                                                                <button class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                                                            </i>
                                                        </td>
                                                    </tr>
                                                <?php endforeach ?>
                                            <?php endif ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <?php $active = false; endforeach ?>
                        </div>
                        <?php foreach($classes as $classe_item): ?>
                        <div id="modalDevoir_<?= $classe_item->id ?>" class="modal fade">
                            <div class="modal-dialog modal-lg" role="document">
                                <form action="add_tb_devoirs" class="add_tb_devoirs" method="post">
                                    <div class="modal-content">
                                        <div class="modal-header bg-info">
                                            <h6 class="tx-14 mg-b-0 tx-uppercase tx-white tx-bold">Ajouter un devoir - <?= $classe_item->classe ?></h6>
                                            <button type="button" class="close tx-white" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Trimestre <span class="tx-danger">*</span></label>
                                                        <select name="semestre" class="form-control" required>
                                                            <option value="">Sélectionnez</option>
                                                            <option value="Premier Trimestre">Premier Trimestre</option>
                                                            <option value="Deuxième Trimestre">Deuxième Trimestre</option>
                                                            <option value="Troisième Trimestre">Troisième Trimestre</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Matière <span class="tx-danger">*</span></label>
                                                        <input class="form-control" type="text" name="matiere" placeholder="Entrez la matière" required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Date <span class="tx-danger">*</span></label>
                                                        <input class="form-control" type="date" name="date" required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Heure début <span class="tx-danger">*</span></label>
                                                        <input class="form-control" type="time" name="heure_debut" required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Heure fin <span class="tx-danger">*</span></label>
                                                        <input class="form-control" type="time" name="heure_fin" required>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="classe" value="<?= $classe_item->classe ?>">
                                                <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-info" id="add_tb_devoirs">Enregistrer</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function editDevoir(id, classe) {
    window.location.href = 'edit-devoir-' + id;
}
</script>


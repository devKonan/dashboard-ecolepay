<?php global $super_user; ?>
<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white">Gestion des congés</h4>
    </div>
    <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card pd-0 bd-0 shadow-base">
                    <div class="pd-x-20 pd-t-30 pd-b-15">
                        <div class="d-flex align-items-center justify-content-between mg-b-20">
                            <h5 class="tx-gray-800 mg-b-5">Congés de l'école</h5>
                            <button data-toggle="modal" data-target="#modalConge" class="btn btn-warning btn-sm">
                                <i class="fa fa-plus"></i> Ajouter un congé
                            </button>
                        </div>
                        <div class="section-alert"></div>
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i>
                            <strong>Note :</strong> Les congés définis ici s'appliquent à toute l'école.
                        </div>
                        <div class="table-responsive mg-t-20">
                            <?php $conges = tb_conges::ListeConges($super_user->id_ecole); ?>
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Libellé</th>
                                        <th>Date début</th>
                                        <th>Date fin</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($conges)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            <i class="fa fa-info-circle"></i> Aucun congé défini
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach ($conges as $conge): ?>
                                    <tr>
                                        <td><?= $conge->libelle ?></td>
                                        <td><?= date('d/m/Y', strtotime($conge->date_debut)) ?></td>
                                        <td><?= date('d/m/Y', strtotime($conge->date_fin)) ?></td>
                                        <td>
                                            <button class="btn btn-primary btn-xs"
                                                onclick="editConge(<?= $conge->id ?>)">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <i onclick="deleted('<?= $conge->id ?>','delete_tb_conges')">
                                                <button class="btn btn-danger btn-xs"><i
                                                        class="fa fa-trash"></i></button>
                                            </i>
                                        </td>
                                    </tr>
                                    <?php endforeach ?>
                                    <?php endif ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Modal unique pour ajouter un congé -->
                        <div id="modalConge" class="modal fade">
                            <div class="modal-dialog modal-lg" role="document">
                                <form action="add_tb_conges" class="add_tb_conges" method="post">
                                    <div class="modal-content">
                                        <div class="modal-header bg-warning">
                                            <h6 class="tx-14 mg-b-0 tx-uppercase tx-white tx-bold">Ajouter un congé</h6>
                                            <button type="button" class="close tx-white" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Libellé <span
                                                                class="tx-danger">*</span></label>
                                                        <input class="form-control" type="text" name="libelle"
                                                            placeholder="Ex: Vacances de Noël" required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Date début <span
                                                                class="tx-danger">*</span></label>
                                                        <input class="form-control" type="date" name="date_debut"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-control-label tx-bold">Date fin <span
                                                                class="tx-danger">*</span></label>
                                                        <input class="form-control" type="date" name="date_fin"
                                                            required>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="id_ecole"
                                                    value="<?= $super_user->id_ecole ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-warning"
                                                id="add_tb_conges">Enregistrer</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function editConge(id) {
    window.location.href = 'edit-conge-' + id;
}
</script>
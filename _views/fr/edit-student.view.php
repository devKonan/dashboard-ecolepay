<?php
$student = tb_lkmdigital::find($_GET['id']);
global $super_user;

// Année scolaire courante (calculée automatiquement : >= 30 avril = année suivante)
require_once(dirname(__DIR__, 2) . '/_functions/academic_year_helper.php');
$annee_scolaire = getAnneeScolaire();

// Tarifs de la classe
$tarifs_classe = tb_tarifs::getByClasse($super_user->id_ecole, $student->classe);

// Tarifs personnalisés de l'élève
$tarifs_perso = tb_eleve_tarifs::getByEleve($student->id, $super_user->id_ecole, $annee_scolaire);

// Tranches par type
$tranches_par_type = [];
foreach (tb_tarifs::$ALL_TYPES as $type) {
    if (isset($tarifs_perso[$type])) {
        $tranches_par_type[$type] = tb_eleve_tranches::getByTarif($tarifs_perso[$type]->id);
    } else {
        $tranches_par_type[$type] = [];
    }
}
?>
<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="tx-gray-800 mg-b-5 text-white">
            <?= $student->nom . ' ' . $student->prenom ?>
            <span class="tx-14 tx-white-8"> - <?= $student->classe ?></span>
        </h4>
    </div>

    <div class="br-pagebody mg-t-5 pd-x-20">
        <div class="section-alert"></div>

        <!-- ONGLETS -->
        <ul class="nav nav-tabs mg-t-20" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#tab-infos" role="tab">
                    <i class="fa fa-user mg-r-5"></i> Informations
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#tab-tarifs" role="tab">
                    <i class="fa fa-money mg-r-5"></i> Tarifs & Tranches
                </a>
            </li>
        </ul>

        <div class="tab-content mg-t-20">
            <!-- ONGLET 1 : INFOS ÉLÈVE -->
            <div class="tab-pane fade show active" id="tab-infos" role="tabpanel">
                <div class="card bd-0">
                    <div class="card-header bg-info text-white">Modification - <?= $student->nom . ' ' . $student->prenom ?></div>
                    <div class="card-body bd bd-t-0 rounded-bottom shadow-base">
                        <div class="form-layout form-layout-1">
                            <form action="update_tb_lkmdigital" class="update_tb_lkmdigital" method="post">
                                <div class="row mg-b-25">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Matricule <small class="tx-gray-500">(facultatif)</small></label>
                                            <input class="form-control" type="text" name="matricule" value="<?= htmlspecialchars($student->matricule ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Entrez le matricule">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Code famille <small class="tx-gray-500">(facultatif)</small></label>
                                            <input class="form-control" type="text" name="code_famille" value="<?= htmlspecialchars($student->code_famille ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Entrez le code famille">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Nom <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="nom" value="<?= $student->nom ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Prénom(s) <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="text" name="prenom" value="<?= $student->prenom ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Date de naissance</label>
                                            <input class="form-control" type="date" name="date_naissance" value="<?= $student->date_naissance ?>">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Lieu de naissance</label>
                                            <input class="form-control" type="text" name="lieu_naissance" value="<?= htmlspecialchars($student->lieu_naissance ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Entrez le lieu de naissance">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Classe <span class="tx-danger">*</span></label>
                                            <select name="classe" class="form-control" required>
                                                <option selected><?= $student->classe ?></option>
                                                <?php foreach (classes::ListeClasses($super_user->id_ecole) as $classe) : ?>
                                                    <option value="<?= $classe->classe ?>"><?= $classe->classe ?></option>
                                                <?php endforeach ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Téléphone parent <span class="tx-danger">*</span></label>
                                            <input class="form-control" type="number" name="telephone" value="<?= $student->telephone ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Téléphone parent 2 <small class="tx-gray-500">(facultatif)</small></label>
                                            <input class="form-control" type="number" name="telephone2" value="<?= htmlspecialchars($student->telephone2 ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Numéro du second tuteur">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label tx-bold tx-black">Affectation <span class="tx-danger">*</span></label>
                                            <select name="affectation" class="form-control" required>
                                                <option value="affecte" <?= ($student->affectation ?? '') === 'affecte' ? 'selected' : '' ?>>Affecté</option>
                                                <option value="non_affecte" <?= ($student->affectation ?? 'non_affecte') !== 'affecte' ? 'selected' : '' ?>>Non affecté</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="id" value="<?= $student->id ?>">
                                <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                                <div class="form-layout-footer">
                                    <button class="btn btn-info" id="update_tb_lkmdigital">Mettre à jour</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ONGLET 2 : TARIFS & TRANCHES -->
            <div class="tab-pane fade" id="tab-tarifs" role="tabpanel">
                <div class="card bd-0 shadow-base">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <span><i class="fa fa-money mg-r-5"></i> Tarifs personnalisés - Année <?= $annee_scolaire ?></span>
                        <span class="badge badge-light">Classe : <?= $student->classe ?></span>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info tx-13">
                            <i class="fa fa-info-circle mg-r-5"></i>
                            Laissez un montant <strong>vide ou à 0</strong> pour utiliser le tarif par défaut de la classe.
                            Renseignez un montant pour personnaliser le tarif de cet élève.
                        </div>

                        <form action="save_eleve_tarifs" class="save_eleve_tarifs" method="post">
                            <input type="hidden" name="id_eleve" value="<?= $student->id ?>">
                            <input type="hidden" name="id_ecole" value="<?= $super_user->id_ecole ?>">
                            <input type="hidden" name="annee_scolaire" value="<?= $annee_scolaire ?>">

                            <?php
                            $types = [
                                'Scolarite'        => ['label' => 'Scolarité',        'icon' => 'fa-graduation-cap', 'color' => 'info'],
                                'Inscription'      => ['label' => 'Inscription',      'icon' => 'fa-pencil-square-o','color' => 'primary'],
                                'Cantine'          => ['label' => 'Cantine',          'icon' => 'fa-cutlery',        'color' => 'success'],
                                'Transport'        => ['label' => 'Transport',        'icon' => 'fa-bus',            'color' => 'warning'],
                                'Internat'         => ['label' => 'Internat',         'icon' => 'fa-bed',            'color' => 'dark'],
                                'Kits Scolaires'   => ['label' => 'Kits Scolaires',   'icon' => 'fa-shopping-bag',   'color' => 'teal'],
                                'Uniformes'        => ['label' => 'Uniformes',        'icon' => 'fa-user',           'color' => 'danger'],
                                'Autres paiements' => ['label' => 'Autres paiements', 'icon' => 'fa-money',          'color' => 'secondary'],
                            ];
                            foreach ($types as $type => $config) :
                                $key = str_replace(' ', '_', strtolower($type));
                                $montant_classe = isset($tarifs_classe[$type]) ? (int) $tarifs_classe[$type] : 0;
                                $montant_perso = isset($tarifs_perso[$type]) ? (int) $tarifs_perso[$type]->montant_total : '';
                                $is_perso = isset($tarifs_perso[$type]);
                                $tranches = $tranches_par_type[$type];
                            ?>
                            <div class="card mg-b-20 bd bd-<?= $config['color'] ?>">
                                <div class="card-header bg-<?= $config['color'] ?> text-white pd-y-10">
                                    <i class="fa <?= $config['icon'] ?> mg-r-5"></i>
                                    <?= $config['label'] ?>
                                    <span class="tx-12 mg-l-10">
                                        (Tarif classe : <strong><?= number_format($montant_classe, 0, ',', ' ') ?> CFA</strong>)
                                    </span>
                                    <?php if ($is_perso) : ?>
                                        <span class="badge badge-light mg-l-5">Personnalisé</span>
                                    <?php endif ?>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label tx-bold">Montant total personnalisé</label>
                                                <div class="input-group">
                                                    <input class="form-control montant-perso" type="number" min="0"
                                                        name="montant_<?= $key ?>"
                                                        value="<?= $montant_perso ?>"
                                                        data-type="<?= $key ?>"
                                                        placeholder="<?= number_format($montant_classe, 0, ',', ' ') ?> (défaut)">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">CFA</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <label class="form-control-label tx-bold">
                                                Tranches de paiement
                                                <button type="button" class="btn btn-sm btn-outline-<?= $config['color'] ?> mg-l-10 btn-add-tranche" data-type="<?= $key ?>">
                                                    <i class="fa fa-plus"></i> Ajouter une tranche
                                                </button>
                                            </label>
                                            <div id="tranches-<?= $key ?>" class="tranches-container">
                                                <?php if (!empty($tranches)) : ?>
                                                    <?php foreach ($tranches as $tr) : ?>
                                                    <?php if ($tr->statut === 'payee') : ?>
                                                    <div class="row mg-b-10 tranche-row tranche-payee">
                                                        <div class="col-5">
                                                            <div class="input-group">
                                                                <input type="number" class="form-control tranche-montant" value="<?= (int) $tr->montant ?>" disabled>
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text">CFA</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <input type="date" class="form-control" value="<?= $tr->date_echeance ?>" disabled>
                                                        </div>
                                                        <div class="col-3 d-flex align-items-center">
                                                            <span class="badge badge-success"><i class="fa fa-check"></i> Payée</span>
                                                        </div>
                                                    </div>
                                                    <?php else : ?>
                                                    <div class="row mg-b-10 tranche-row">
                                                        <div class="col-5">
                                                            <div class="input-group">
                                                                <input type="number" class="form-control tranche-montant" min="0"
                                                                    name="tranches_montant_<?= $key ?>[]"
                                                                    value="<?= (int) $tr->montant ?>"
                                                                    placeholder="Montant">
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text">CFA</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <input type="date" class="form-control"
                                                                name="tranches_date_<?= $key ?>[]"
                                                                value="<?= $tr->date_echeance ?>">
                                                        </div>
                                                        <div class="col-3 d-flex align-items-center">
                                                            <?php if ($tr->date_echeance < date('Y-m-d')) : ?>
                                                                <span class="badge badge-danger"><i class="fa fa-warning"></i> En retard</span>
                                                            <?php else : ?>
                                                                <span class="badge badge-warning">En attente</span>
                                                            <?php endif ?>
                                                            <button type="button" class="btn btn-sm btn-outline-danger mg-l-5 btn-remove-tranche"><i class="fa fa-times"></i></button>
                                                        </div>
                                                    </div>
                                                    <?php endif ?>
                                                    <?php endforeach ?>
                                                <?php endif ?>
                                            </div>
                                            <div class="tx-12 tx-gray-500 mg-t-5 total-tranches" data-type="<?= $key ?>"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach ?>

                            <div class="form-layout-footer mg-t-20">
                                <button class="btn btn-dark btn-lg" id="save_eleve_tarifs">
                                    <i class="fa fa-save mg-r-5"></i> Enregistrer les tarifs et tranches
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- RÉSUMÉ DES PAIEMENTS -->
                <?php
                // Montants réellement payés depuis la table payer
                $paye_reel = payer::totalPayeParEleve($student->id, $super_user->id_ecole, $annee_scolaire);
                $totaux_tranches = tb_eleve_tranches::totauxParType($student->id, $super_user->id_ecole, $annee_scolaire);

                // Montants dus : somme des tranches si échéancier renseigné, sinon tarif perso, sinon tarif classe
                $resume_data = [];
                foreach ($types as $type => $type_cfg) {
                    $label = $type_cfg['label'];
                    if (isset($totaux_tranches[$type]) && (int)$totaux_tranches[$type]['nb_tranches'] > 0) {
                        $montant_du = (int)$totaux_tranches[$type]['total_tranches'];
                    } else {
                        $montant_du = isset($tarifs_perso[$type]) ? (int)$tarifs_perso[$type]->montant_total : (isset($tarifs_classe[$type]) ? (int)$tarifs_classe[$type] : 0);
                    }
                    $montant_paye = isset($paye_reel[$type]) ? (int)$paye_reel[$type] : 0;
                    $resume_data[] = [
                        'label' => $label,
                        'du' => $montant_du,
                        'paye' => $montant_paye,
                        'reste' => max(0, $montant_du - $montant_paye),
                    ];
                }
                ?>
                <?php if (!empty($resume_data)) : ?>
                <div class="card mg-t-20 bd-0 shadow-base">
                    <div class="card-header bg-primary text-white">
                        <i class="fa fa-bar-chart mg-r-5"></i> Résumé des paiements - <?= $annee_scolaire ?>
                    </div>
                    <div class="card-body pd-0">
                        <table class="table table-bordered mg-b-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Service</th>
                                    <th class="text-right">Total dû</th>
                                    <th class="text-right">Total payé</th>
                                    <th class="text-right">Reste</th>
                                    <th class="text-center">Progression</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($resume_data as $r) :
                                    $pct = $r['du'] > 0 ? min(100, round(($r['paye'] / $r['du']) * 100)) : ($r['paye'] > 0 ? 100 : 0);
                                    $bar_color = $pct >= 100 ? 'success' : ($pct >= 50 ? 'info' : 'danger');
                                ?>
                                <tr>
                                    <td><strong><?= $r['label'] ?></strong></td>
                                    <td class="text-right"><?= number_format($r['du'], 0, ',', ' ') ?> CFA</td>
                                    <td class="text-right tx-success"><?= number_format($r['paye'], 0, ',', ' ') ?> CFA</td>
                                    <td class="text-right tx-danger"><?= number_format($r['reste'], 0, ',', ' ') ?> CFA</td>
                                    <td>
                                        <div class="progress mg-b-0" style="height: 20px;">
                                            <div class="progress-bar bg-<?= $bar_color ?>" role="progressbar"
                                                style="width: <?= $pct ?>%"><?= $pct ?>%</div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif ?>

            </div>
        </div>
    </div>
</div>


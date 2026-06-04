<?php global $super_user; ?>
<!-- ########## START: MAIN PANEL ########## -->
<div class="br-mainpanel">
    <div class="pd-30 bg-info">
        <h4 class="text-white mg-b-5">Utilisateurs</h4>
        <p class="mg-b-0 text-white">Liste des utilisateurs</p>
    </div><!-- d-flex -->

    <div class="br-pagebody mg-t-5 pd-x-20">

        <div class="row row-sm mg-t-20">
            <div class="col-12">
                <div class="card pd-0 bd-0 shadow-base">
                    <div class="pd-x-20 pd-t-30 pd-b-15">
                        <!-- <div class="d-flex align-items-center justify-content-between">
                    <h5 class="tx-gray-800 mg-b-5">Administrateurs <button data-toggle="modal" data-target="#add" class="btn btn-info btn-sm"><i class="fa fa-plus"></i></button></h5>
                </div> -->
                        <div class="section-alert"></div>
                        <div class="table-wrapper">
                            <table id="datatable1" class="table display table-responsive nowrap bg-secondary">
                                <thead>
                                    <tr>
                                        <th class="wd-15p">Nom</th>
                                        <th class="wd-15p">Prenom</th>
                                        <th class="wd-15p">Email</th>
                                        <th class="wd-20p">Téléphone</th>
                                        <th class="wd-15p">Date d'ajout</th>
                                        <th class="wd-15p">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="body-dashboard">
                                    <?php foreach (users::ParentsEcole($super_user->id_ecole) as $users): ?>
                                    <tr>
                                        <th class="wd-15p"><?= $users->nom ?></th>
                                        <th class="wd-15p"><?= $users->prenom ?></th>
                                        <th class="wd-20p"><?= $users->email ?></th>
                                        <th class="wd-15p"><?= $users->telephone ?></th>
                                        <th class="wd-15p"><?= dateFr(($users->date_ajout)) ?></th>
                                        <th class="wd-15p">
                                            <button class="btn btn-warning btn-sm"
                                                onclick="resetPassword(<?= $users->id_user ?>)">
                                                <i class="fa fa-key"></i> Réinitialiser
                                            </button>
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
<!-- ########## END: MAIN PANEL ########## -->

<script>
function resetPassword(id) {
    console.log("ID de l'utilisateur :", id); // Log de l'ID de l'utilisateur

    swal({
            title: "Réinitialiser le mot de passe?",
            text: "Le nouveau mot de passe sera : 123456",
            icon: "warning",
            buttons: ["Annuler", "Oui"],
            dangerMode: true,
        })
        .then((willReset) => {
            console.log("Utilisateur a-t-il confirmé la réinitialisation ?", willReset); // Log du résultat de la confirmation
            if (willReset) {
                $.ajax({
                    type: 'POST',
                    url: '_controllers/controllerusers.php?function=reset_password_users',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        console.log("Requête AJAX envoyée avec l'ID :", id); // Log avant l'envoi de la requête
                    },
                    success: function(result) {
                        console.log("Réponse du serveur :", result); // Log de la réponse du serveur
                        swal("", result.message, result.status);
                        if (result.status == 'success') {
                            // Optionnel : recharger la page après 1 seconde
                            setTimeout(function() {
                                // window.location.reload();
                            }, 1000);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Erreur AJAX : ", xhr.responseText); // Log en cas d'erreur AJAX
                    }
                });
            }
        });
}
</script>

  <script src="lib/jquery/jquery.js"></script>
  <script src="lib/popper.js/popper.js"></script>
  <script src="lib/bootstrap/bootstrap.js"></script>
  <script src="lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
  <script src="lib/moment/moment.js"></script>
  <script src="lib/jquery-ui/jquery-ui.js"></script>
  <script src="lib/jquery-switchbutton/jquery.switchButton.js"></script>
  <script src="lib/peity/jquery.peity.js"></script>
  <script src="lib/highlightjs/highlight.pack.js"></script>
  <script src="lib/select2/js/select2.min.js"></script>
  <script src="lib/jquery-toggles/toggles.min.js"></script>
  <script src="lib/jt.timepicker/jquery.timepicker.js"></script>
  <script src="lib/spectrum/spectrum.js"></script>
  <script src="lib/jquery.maskedinput/jquery.maskedinput.js"></script>
  <script src="lib/bootstrap-tagsinput/bootstrap-tagsinput.js"></script>
  <script src="lib/ion.rangeSlider/js/ion.rangeSlider.min.js"></script>
  <link href="lib/summernote/summernote-bs4.css" rel="stylesheet">
  <script src="lib/summernote/summernote-bs4.js"></script>


  <script src="lib/chartist/chartist.js"></script>
  <script src="lib/jquery.sparkline.bower/jquery.sparkline.min.js"></script>
  <script src="lib/d3/d3.js"></script>
  <script src="lib/rickshaw/rickshaw.min.js"></script>


  <script src="js/brackets-1.js"></script>
  <script src="js/ResizeSensor.js"></script>
  <script src="js/dashboard.js"></script>
  <script src="lib/datatables/jquery.dataTables.js"></script>
  <script src="lib/datatables-responsive/dataTables.responsive.js"></script>



  <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.css" />

  <style>
.widget-4 .card-profile-img,
.camera {
    /* position: absolute; */
    /* text-align: center; */
    pointer-events: auto;
    cursor: pointer;
}

.widget-4 .card-profile-img img {
    width: 100px;
    height: 100px;
}
  </style>

  <script>
document.addEventListener('DOMContentLoaded', function() {
    // Récupérer l'URL courante
    const currentPath = window.location.pathname;

    // Extraire le nom de la page à partir de l'URL
    // Par exemple, si l'URL est /ecolepay/accueil, on récupère "accueil"
    const pageName = currentPath.split('/').pop();

    // Sélectionner tous les liens du menu
    const menuLinks = document.querySelectorAll('.br-menu-link');

    // Retirer la classe active de tous les liens
    menuLinks.forEach(link => {
        link.classList.remove('active');
    });

    // Ajouter la classe active au lien correspondant à la page courante
    menuLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === pageName || (pageName === '' && href === 'accueil')) {
            link.classList.add('active');
        }
    });
});
  </script>

  <script>
$('.dropify').dropify({
    messages: {
        default: 'Glissez-déposez un fichier ici ou cliquez',
        replace: 'Glissez-déposez un fichier ou cliquez pour remplacer',
        remove: 'Supprimer',
        error: 'Désolé, le fichier trop volumineux'
    }
});

var datatable1 = $('#datatable1').DataTable({
    language: {
        searchPlaceholder: 'Recherche...',
        sSearch: '',
    },
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    order: false
});


var datatable_class = $('.datatable').DataTable({
    language: {
        searchPlaceholder: 'Recherche...',
        sSearch: '',
    },
    order: false
});

var datatable = $('#datatable').DataTable({
    language: {
        searchPlaceholder: 'Recherche...',
        sSearch: '',
    },
    order: false,
    paging: false
});



function deleted(id, link) {

    swal({
            title: "Êtes-vous sûr?",
            text: "Voulez vous vraiment supprime cet élément?",
            icon: "warning",
            buttons: ["Annuler", "Oui"],
            dangerMode: true,

        })
        .then((willDelete) => {

            var Id = id;

            if (willDelete) {

                $.ajax({

                    type: 'POST',
                    url: link,
                    data: {
                        id: Id
                    },
                    dataType: 'json',
                    success: function(result) {

                        swal("", result.message, result.status);
                        if (result.status == 'success') {
                            window.location.reload();
                        }

                    },
                });
            }
        });
}
  </script>
  <script type="text/javascript">
function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
            $('#blah').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }
}

$("#aovatar").change(function() {
    readURL(this);
})
  </script>

  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>


  <?= AjaxQueryJSFileSweet('update_language'); ?>
  <?= AjaxQueryJSFileSweet('update_configuration'); ?>
  <?= AjaxQueryJSFileSweet('add_language', " window.location='langues'; "); ?>
  <?= AjaxQueryJSFileSweet('update_ingredient'); ?>
  <?= AjaxQueryJSFileSweet('add_ingredient', " window.location='ingredients'; "); ?>
  <?= AjaxQueryJSFileSweet('share_video', " window.location='videos'; "); ?>
  <?= AjaxQueryJSFileSweet('share_image', " window.location='images'; "); ?>
  <?= AjaxQueryJSFileSweet('share_pdf', " window.location='documents'; "); ?>




  <?= AjaxQueryJSFileSweet('update_super_user'); ?>
  <?= AjaxQueryJSFileSweet('update_ecoles'); ?>
  <?= AjaxQueryJSFileSweet('update_classes'); ?>
  <?= AjaxQueryJSFileSweet('update_scolarite'); ?>
  <?= AjaxQueryJSFileSweet('update_cantine'); ?>
  <?= AjaxQueryJSFileSweet('update_transport'); ?>
  <?= AjaxQueryJSFileSweet('update_tb_lkmdigital', " window.location='student-list'; "); ?>
  <?= AjaxQueryJSFileSweet('update_tb_conges', " window.location='conges-classes'; "); ?>
  <?= AjaxQueryJSFileSweet('update_tb_devoirs', " window.location='devoirs-classes'; "); ?>
  <?= AjaxQueryJSFileSweet('update_tb_emploidutemps', " window.location='emploi-classes'; "); ?>
  <?= AjaxQueryJSFileSweet('update_tb_examen', " window.location='liste-classes'; "); ?>
  <?= AjaxQueryJSFileSweet('update_tb_horaires_car', " window.location='horaires-car'; "); ?>
  <?= AjaxQueryJSFileSweet('update_tb_cantine_semaine', " window.location='cantine-semaine'; "); ?>
  <?= AjaxQueryJSFileSweet('add_wallet_cantine_menu', " window.location.reload(); "); ?>
  <?= AjaxQueryJSFileSweet('update_wallet_cantine_menu', " window.location.reload(); "); ?>
  <?= AjaxQueryJSFileSweet('save_tb_tarifs', " window.location='tarifs-classes'; "); ?>
  <?= AjaxQueryJSFileSweet('save_eleve_tarifs', " window.location.reload(); "); ?>
  <?= AjaxQueryJSFileSweet('payer_tranche', " window.location.reload(); "); ?>
  <?= AjaxQueryJSFileSweet('save_payer_manuel', " window.location.reload(); "); ?>

  <script>
  // === Gestion des tranches de paiement (edit-student) ===
  $(document).on('click', '.btn-add-tranche', function() {
      var type = $(this).data('type');
      var html = '<div class="row mg-b-10 tranche-row">' +
          '<div class="col-5">' +
              '<div class="input-group">' +
                  '<input type="number" class="form-control tranche-montant" min="0" name="tranches_montant_' + type + '[]" placeholder="Montant">' +
                  '<div class="input-group-append"><span class="input-group-text">CFA</span></div>' +
              '</div>' +
          '</div>' +
          '<div class="col-4">' +
              '<input type="date" class="form-control" name="tranches_date_' + type + '[]">' +
          '</div>' +
          '<div class="col-3 d-flex align-items-center">' +
              '<span class="badge badge-warning">Nouvelle</span>' +
              '<button type="button" class="btn btn-sm btn-outline-danger mg-l-5 btn-remove-tranche"><i class="fa fa-times"></i></button>' +
          '</div>' +
      '</div>';
      $('#tranches-' + type).append(html);
      updateTotalTranches(type);
  });

  $(document).on('click', '.btn-remove-tranche', function() {
      var container = $(this).closest('.tranche-row');
      var type = container.closest('.tranches-container').attr('id').replace('tranches-', '');
      container.remove();
      updateTotalTranches(type);
  });

  $(document).on('input', '.tranche-montant', function() {
      var name = $(this).attr('name');
      if (name) {
          var type = name.replace('tranches_montant_', '').replace('[]', '');
          updateTotalTranches(type);
      }
  });

  function updateTotalTranches(type) {
      var total = 0;
      $('#tranches-' + type + ' .tranche-montant').each(function() {
          total += parseInt($(this).val()) || 0;
      });
      var montantPerso = parseInt($('input[name="montant_' + type + '"]').val()) || 0;
      var html = 'Total tranches : <strong>' + total.toLocaleString('fr-FR') + ' CFA</strong>';
      if (montantPerso > 0 && total !== montantPerso) {
          var diff = montantPerso - total;
          html += ' <span class="tx-danger">(différence : ' + diff.toLocaleString('fr-FR') + ' CFA)</span>';
      }
      $('.total-tranches[data-type="' + type + '"]').html(html);
  }

  if ($('.tranches-container').length) {
      ['scolarite', 'inscription', 'cantine', 'transport', 'internat', 'kits_scolaires', 'uniformes', 'autres_paiements'].forEach(function(type) {
          updateTotalTranches(type);
      });
  }
  </script>



  <?= AjaxQueryJSFileSweet('add_super_user', 'window.location.reload()'); ?>


  <?= AjaxQueryJSFileSweet('add_activite', 'window.location.reload()'); ?>
  <?= AjaxQueryJSFileSweet('add_ecoles', 'window.location.reload()'); ?>
  <?= AjaxQueryJSFileSweet('add_classes', 'window.location.reload()'); ?>
  <?= AjaxQueryJSFileSweet('add_scolarite', 'window.location.reload()'); ?>
  <?= AjaxQueryJSFileSweet('add_cantine', 'window.location.reload()'); ?>
  <?= AjaxQueryJSFileSweet('add_transport', 'window.location.reload()'); ?>
  <?= AjaxQueryJSFileSweet('add_tb_lkmdigital', 'window.location.reload()'); ?>
  <?php
  // Gestion spécifique pour bulk_import_tb_lkmdigital avec meilleure UX
  ?>
  <script type="text/javascript">
$('.bulk_import_tb_lkmdigital').submit(function(e) {
    e.preventDefault();

    var form = new FormData($(this)[0]);
    var buttonDefault = $('#bulk_import_tb_lkmdigital').html();
    var button = $('#bulk_import_tb_lkmdigital');

    button.prop('disabled', true);
    button.html('<i class="fa fa-spinner fa-spin"></i> Import en cours...');

    $.ajax({
        type: 'POST',
        url: $(this).attr('action'),
        data: form,
        dataType: 'json',
        processData: false,
        contentType: false,
        success: function(result) {
            button.prop('disabled', false);
            button.html(buttonDefault);

            var alertClass = 'alert-success';
            if (result.status === 'warning') {
                alertClass = 'alert-warning';
            } else if (result.status === 'error') {
                alertClass = 'alert-danger';
            }

            $('.section-alert').html(
                '<div class="alert ' + alertClass +
                ' alert-dismissible fade show" role="alert">' +
                result.message +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span></button></div>'
            );

            if (result.status === 'success' || result.status === 'warning') {
                $('#bulkImportModal').modal('hide');
                $('#bulkImportForm')[0].reset();
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            }
        },
        error: function(xhr, status, error) {
            button.prop('disabled', false);
            button.html(buttonDefault);

            var errorMessage = 'Erreur lors de l\'import';
            try {
                var response = JSON.parse(xhr.responseText);
                if (response && response.message) {
                    errorMessage = response.message;
                }
            } catch (e) {
                errorMessage = 'Erreur lors de l\'import : ' + (xhr.responseText || error);
            }

            $('.section-alert').html(
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                errorMessage +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span></button></div>'
            );
        }
    });
});
  </script>
  <?= AjaxQueryJSFileSweet('add_tb_prof', 'window.location.reload()'); ?>
  <?= AjaxQueryJSFileSweet('add_tb_matiere', 'window.location.reload()'); ?>
  <?= AjaxQueryJSFileSweet('add_tb_examen', 'window.location.reload()'); ?>
  <?= AjaxQueryJSFileSweet('add_tb_devoirs', " window.location='devoirs-classes'; "); ?>
  <?= AjaxQueryJSFileSweet('add_tb_emploidutemps', " window.location='emploi-classes'; "); ?>
  <?= AjaxQueryJSFileSweet('add_tb_conges', " window.location='conges-classes'; "); ?>
  <?= AjaxQueryJSFileSweet('add_tb_horaires_car', 'window.location.reload()'); ?>
  <?= AjaxQueryJSFileSweet('add_tb_cantine_semaine', 'window.location.reload()'); ?>
  <?= AjaxQueryJSFileSweet('add_quiz', 'window.location.reload()'); ?>
  <?= AjaxQueryJSFileSweet('add_quiz', 'window.location.reload()'); ?>

  <script type="text/javascript">
  $('.send_notifications').submit(function(e) {
      e.preventDefault();

      var form = new FormData($(this)[0]);
      var buttonDefault = $('#send_notifications').html();
      var button = $('#send_notifications');

      button.prop('disabled', true);
      button.html('<i class="fa fa-spinner fa-spin"></i> Envoi en cours...');

      $.ajax({
          type: 'POST',
          url: $(this).attr('action'),
          data: form,
          dataType: 'json',
          processData: false,
          contentType: false,
          success: function(result) {
              button.prop('disabled', false);
              button.html(buttonDefault);

              if (result.status == "success") {
                  swal("Envoyee !", result.message, "success").then(function() {
                      window.location.reload();
                  });
              } else {
                  swal("Erreur", result.message, "error");
              }
          },
          error: function() {
              button.prop('disabled', false);
              button.html(buttonDefault);
              swal("Erreur", "Une erreur est survenue lors de l'envoi", "error");
          }
      });
  });
  </script>

  </body>

  </html>
<!DOCTYPE html>
<html lang="fr">
<?php global $super_user; ?>

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Meta -->
    <meta name="description" content="<?= DESCRIPTION ?>">
    <meta name="author" content="<?= AUTEUR ?>">

    <title><?= NOM_SITE ?></title>

    <!-- vendor css -->
    <!-- <link href="lib/font-awesome/css/font-awesome.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link href="lib/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
    <link href="lib/jquery-switchbutton/jquery.switchButton.css" rel="stylesheet">
    <link href="lib/rickshaw/rickshaw.min.css" rel="stylesheet">
    <link href="lib/chartist/chartist.css" rel="stylesheet">
    <link rel="shortcut icon" href="<?= SHORT_LOGO ?>" />
    <link href="lib/highlightjs/github.css" rel="stylesheet">
    <link href="lib/select2/css/select2.min.css" rel="stylesheet">
    <link href="lib/jquery-toggles/toggles-full.css" rel="stylesheet">
    <link href="lib/jt.timepicker/jquery.timepicker.css" rel="stylesheet">
    <link href="lib/spectrum/spectrum.css" rel="stylesheet">
    <link href="lib/bootstrap-tagsinput/bootstrap-tagsinput.css" rel="stylesheet">
    <link href="lib/ion.rangeSlider/css/ion.rangeSlider.css" rel="stylesheet">
    <link href="lib/ion.rangeSlider/css/ion.rangeSlider.skinFlat.css" rel="stylesheet">
    <link href="lib/datatables/jquery.dataTables.css" rel="stylesheet">

    <link href="lib/select2/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/bracket.css">


</head>

<body>

    <!-- ########## START: LEFT PANEL ########## -->
    <div class="br-logo"><a href="accueil"><span><img style="width:50px" src="<?= LOGO ?>" alt=""></a></div>
    <div class="br-sideleft overflow-y-auto">
        <label class="sidebar-label pd-x-15 mg-t-20">Menu</label>
        <div class="br-sideleft-menu">
            <a href="accueil" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                    <span class="menu-item-label">Dashboard</span>
                </div><!-- menu-item -->
            </a><!-- br-menu-link -->

            <a href="rapport-financier" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-bar-chart tx-15"></i>
                    <span class="menu-item-label">Rapport financier</span>
                </div><!-- menu-item -->
            </a><!-- br-menu-link -->

            <a href="tarifs-classes" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-money tx-15"></i>
                    <span class="menu-item-label">Échéanciers</span>
                </div><!-- menu-item -->
            </a><!-- br-menu-link -->

            <a href="echeancier-tranches-globales" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-calendar-check-o tx-15"></i>
                    <span class="menu-item-label">Tranches globales</span>
                </div><!-- menu-item -->
            </a><!-- br-menu-link -->

            <a href="student-list" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-database tx-15"></i>
                    <span class="menu-item-label">Base de données</span>
                </div><!-- menu-item -->
            </a><!-- br-menu-link -->

            <a href="inscription" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-plus tx-15"></i>
                    <span class="menu-item-label">Nouvelle inscription</span>
                </div><!-- menu-item -->
            </a><!-- br-menu-link -->

            <a href="notifications" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-envelope tx-15"></i>
                    <span class="menu-item-label">Messages aux parents</span>
                </div><!-- menu-item -->
            </a><!-- br-menu-link -->

            <a href="paiements-manuels" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-money tx-15"></i>
                    <span class="menu-item-label">Paiements manuels</span>
                </div><!-- menu-item -->
            </a><!-- br-menu-link -->

            <a href="#" class="br-menu-link with-sub">
                <div class="br-menu-item">
                    <i class="menu-item-icon fa fa-ellipsis-h tx-15"></i>
                    <span class="menu-item-label">Plus d'options</span>
                    <i class="menu-item-arrow fa fa-angle-down"></i>
                </div><!-- menu-item -->
            </a><!-- br-menu-link -->
            <ul class="br-menu-sub nav flex-column" style="display: none;">
                <li class="nav-item"><a href="fiche-renseignement" class="nav-link"><i class="fa fa-file-text-o mg-r-8"></i> Fiche de renseignement</a></li>
                <li class="nav-item"><a href="horaires-car" class="nav-link"><i class="fa fa-bus mg-r-8"></i> Horaire du car</a></li>
                <li class="nav-item"><a href="cantine-semaine" class="nav-link"><i class="fa fa-cutlery mg-r-8"></i> Menu de la cantine</a></li>
                <li class="nav-item"><a href="devoirs-classes" class="nav-link"><i class="fa fa-book mg-r-8"></i> Dates des devoirs</a></li>
                <li class="nav-item"><a href="conges-classes" class="nav-link"><i class="fa fa-calendar mg-r-8"></i> Dates des congés</a></li>
                <li class="nav-item"><a href="emploi-classes" class="nav-link"><i class="fa fa-clock-o mg-r-8"></i> Emploi du temps</a></li>
                <li class="nav-item"><a href="liste-classes" class="nav-link"><i class="fa fa-list mg-r-8"></i> Liste des classes</a></li>
                <?php if (admin_role($super_user->role)): ?>
                <li class="nav-item"><a href="reversements" class="nav-link"><i class="fa fa-exchange mg-r-8"></i> Reversements</a></li>
                <li class="nav-item"><a href="super-users" class="nav-link"><i class="fa fa-user mg-r-8"></i> Administrateur</a></li>
                <?php endif; ?>
                <li class="nav-item"><a href="settings" class="nav-link"><i class="fa fa-cogs mg-r-8"></i> Profil</a></li>
                <li class="nav-item"><a href="users" class="nav-link"><i class="fa fa-users mg-r-8"></i> Liste des utilisateurs</a></li>
            </ul>

        </div><!-- br-sideleft-menu -->


        <br>
    </div><!-- br-sideleft -->
    <!-- ########## END: LEFT PANEL ########## -->

    <!-- ########## START: HEAD PANEL ########## -->
    <div class="br-header">
        <div class="br-header-left">
            <div class="navicon-left hidden-md-down"><a id="btnLeftMenu" href="#"><i
                        class="icon ion-navicon-round"></i></a></div>
            <div class="navicon-left hidden-lg-up"><a id="btnLeftMenuMobile" href="#"><i
                        class="icon ion-navicon-round"></i></a></div>
        </div><!-- br-header-left -->
        <div class="br-header-right">
            <?php $notifications = [] //notifications::get_user_notifications_super() 
        ?>
            <input type="hidden" id="notifications_count" value="<?= count($notifications) ?>">
            <input type="hidden" id="user_id" value="<?= $super_user->id ?>">
            <nav class="nav">
                <div class="dropdown dropdown-notifications">
                    <a href="#" class="nav-link pd-x-7 pos-relative" data-toggle="dropdown">
                        <i class="icon ion-ios-bell-outline tx-24"></i>
                        <?php if (count($notifications)) : ?>
                        <!-- start: if statement -->
                        <span class="square-8 bg-danger pos-absolute t-15 r-5 rounded-circle blink"></span>
                        <!-- end: if statement -->
                        <?php endif ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-header wd-300 pd-0-force">
                        <div class="d-flex align-items-center justify-content-between pd-y-10 pd-x-20 bd-b bd-gray-200">
                            <label class="tx-12 tx-info tx-uppercase tx-semibold tx-spacing-2 mg-b-0">Notifications
                                (<?= count($notifications) ?>)</label>
                            <a href="#" class="tx-11">Masquer</a>
                        </div><!-- d-flex -->
                        <?php $notifications = [] //notifications::get_user_notifications_super('LIMIT 5') 
              ?>

                        <div class="media-list">
                            <?php foreach ($notifications as $notification) : ?>
                            <!-- loop starts here -->
                            <!-- type_notification -->
                            <a hrefs="<?= ''  ?>" class="media-list-link read">
                                <div class="media pd-x-20 pd-y-15">
                                    <div class="media-body">
                                        <p class="tx-13 mg-b-0 tx-gray-700"><strong
                                                class="tx-medium tx-gray-800"><?= $notification->title_notification ?></strong><br><?= $notification->text_notification ?>
                                        </p>
                                        <span
                                            class="tx-12"><?= date('d-m-Y H:i:s', strtotime($notification->date_notification)) ?></span>
                                    </div>
                                </div><!-- media -->
                            </a>
                            <?php endforeach ?>
                            <div class="pd-y-10 tx-center bd-t">
                                <a href="notifications" class="tx-12"><i class="fa fa-angle-down mg-r-5"></i> Voir toute
                                    les notification</a>
                            </div>
                        </div><!-- media-list -->
                    </div><!-- dropdown-menu -->
                </div><!-- dropdown -->
                <div class="dropdown">
                    <a href="#" class="nav-link nav-link-profile" data-toggle="dropdown">
                        <span class="logged-name hidden-md-down"><?= $super_user->last_name ?>
                            <?= $super_user->first_name ?></span>
                        <img src="<?= $super_user->avatar ?>" class="wd-32 rounded-circle" alt="">
                        <span class="square-10 bg-success"></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-header wd-200">
                        <ul class="list-unstyled user-profile-nav">
                            <li><a href="settings"><i class="icon ion-ios-person"></i> Modifier mon profile</a></li>
                            <li><a href="deconnexion_super_user"><i class="icon ion-power"></i>Deconnexion</a></li>
                        </ul>
                    </div><!-- dropdown-menu -->
                </div><!-- dropdown -->
            </nav>
            <div class="navicon-right" style="border:none">

            </div><!-- navicon-right -->
        </div><!-- br-header-right -->
    </div><!-- br-header -->
    <!-- ########## END: HEAD PANEL ########## -->


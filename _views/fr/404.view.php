<?= path::path_include('header-no-auth'); ?>

<body class="pos-relative">

    <div class="ht-100v d-flex align-items-center justify-content-center">
    <div class="wd-lg-70p wd-xl-50p tx-center pd-x-40">
        <h1 class="tx-100 tx-xs-140 tx-normal tx-inverse tx-roboto mg-b-0">404!</h1>
        <h5 class="tx-xs-24 tx-normal tx-info mg-b-30 lh-5">La page que vous recherchez n'a pas été trouvée.</h5>
        <p class="tx-16 mg-b-30">
            La page que vous recherchez a peut-être été supprimée, son nom a changé, ou indisponible.
        </p>

        <div class="d-flex justify-content-center">
            <div>
                <a href="accueil" class="btn btn-info">Accueil</a>
            </div><!-- input-group -->
        </div><!-- d-flex -->
    </div>

    <?= path::path_include('footer-no-auth'); ?>
</body>


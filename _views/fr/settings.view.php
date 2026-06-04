<?php global $super_user; ?>
<div class="br-mainpanel br-profile-page">
    <form action="update_super_user" method="post" action='update_super_user' class="update_super_user">
    <div class="card shadow-base bd-0 rounded-0 widget-4">
    <div class="card-header ht-75">
        <div class="tx-24 hidden-xs-down">
        <a href="notifications" class="mg-r-10"><i class="icon ion-ios-bell-outline"></i></a>
        </div>
    </div><!-- card-header -->
    <div class="card-body">
        <div class="card-profile-img" style="cursor:pointer !important">
        <img src="<?= $super_user->avatar ?> " id="load" alt="">
        <input type="file" name="avatar" style="display:none" id="avatar">
        <label for="avatar" class="camera">
          <span class="camera" style="position:absolute;bottom:10%;color: #cacaca;font-size:20px;"><i class="fa fa-camera"></i></span>
        </label>
        </div><!-- card-profile-img -->
        <h4 class="tx-normal tx-roboto tx-white"><?= $super_user->last_name ?> <?= $super_user->first_name ?></h4>
        <p class="mg-b-25">Date de création <?= date('d-m-Y H:i:s',strtotime($super_user->date_add)) ?></p>

    </div><!-- card-body -->
    </div><!-- card -->
    <div class="section-alert"></div>
    <br>
    <div class="tab-content br-profile-body" style="background: #fff;">
        <div class="tab-pane fade active show " id="posts">
            <div class="row">
            <div class="col-lg-12">
            <div class="row mb-3">
                <div class="col-lg-4">
                <label for=""><small>Nom</small></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-user tx-16 lh-0 op-6"></i></span>
                    <input type="text" class="form-control" placeholder="Nom" name="last_name" value="<?= $super_user->last_name ?>" required>
                </div>
                </div>
                <div class="col-lg-4 mg-t-20 mg-lg-t-0">
                <label for=""><small>Prenom</small></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-user tx-16 lh-0 op-6"></i></span>
                    <input type="text" class="form-control" placeholder="Prenom " name="first_name" value="<?= $super_user->first_name ?>" required>
                </div>
                </div>
                <div class="col-lg-4 mg-t-20 mg-lg-t-0">
                <label for=""><small>Login</small></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-user tx-16 lh-0 op-6"></i></span>
                    <input type="text" class="form-control" placeholder="Login " name="login" value="<?= $super_user->login ?>" required>
                </div>
                </div>
            </div><!-- row -->
            <div class="row mb-3">
                <div class="col-lg-4 mg-t-20 mg-lg-t-0">
                <label for=""><small>Email</small></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-envelope tx-16 lh-0 op-6"></i></span>
                    <input value="<?= $super_user->email ?>" type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                </div>
                <div class="col-lg-4 mg-t-20 mg-lg-t-0">
                <label for=""><small>Ancien mot de passe</small></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-lock tx-16 lh-0 op-6"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="">
                </div>
                </div>
                <div class="col-lg-4 mg-t-20 mg-lg-t-0">
                <label for=""><small>Nouveau mot de passe</small></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-lock tx-16 lh-0 op-6"></i></span>
                    <input type="password" class="form-control" name="confirm_password" placeholder="">
                </div>
                </div>
            </div><!-- row -->
            </div><!-- col-lg-8 -->
            <div class="col-md-12 text-center">
              <br><br>
              <button class='btn btn-primary' id="update_super_user" >Enregistrer</button>
            </div>
        </div><!-- row -->
    </div><!-- tab-pane -->
    </div><!-- br-pagebody -->
  </form>
</div><!-- br-mainpanel -->
<?php 
$compte=new ecoles($_GET['id']);
global $super_user;
?>

<div class="br-mainpanel br-profile-page">
    <!-- <form action="update_super_user" method="post" action='update_super_user' class="update_super_user"> -->
    <div class="card shadow-base bd-0 rounded-0 widget-4">
    
    
    </div><!-- card -->
    <div class="section-alert"></div>
    <br>
    <div class="tab-content br-profile-body" style="background: #fff;">
        <div class="tab-pane fade active show " id="posts">
            <div class="col-md-6 text-center">

            

            <form method="post" action="update_ecoles" class="update_ecoles" enctype="multipart/form-data">
       
                    <div class="form-group  text-dark">
                    <label for="inputCity">Nom de l'établissement</label>
                    <input type="text" class="form-control" id="inputCity" name="libelle" value="<?= $compte->libelle ?>">
                    </div>
                    
                <div class="form-group  text-dark">
                    <label for="inputCity">Téléphone</label>
                    <input type="text" class="form-control" id="inputCity" name="contact" value="<?= $compte->contact ?>">
                </div>
                  

                <div class="form-group  text-dark">
                    <label for="inputCity">Email</label>
                    <input type="text" class="form-control" id="inputCity" name="email" value="<?= $compte->email ?>">
                </div>
                    
                    
                    <input type="hidden" class="form-control" id="inputZip" name="id" value="<?= $compte->id;?>">
                    <input type="hidden" class="form-control" id="inputZip" name="super_user_id" value="<?= $super_user->id;?>">
                    <div class="col-sm-12 text-align-center">
                    <button class='btn btn-info btn-lg ' id="update_ecoles" type="">Mettre à jour</button>
                    </div>
            </form>
            
            
            
        </div>

    </div><!-- tab-pane -->
    </div><!-- br-pagebody -->
  <!-- </form> -->
</div><!-- br-mainpanel -->

<?php 
$compte=new activite($_GET['id']);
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
            <div class="col-md-12 text-center">

            

            <form method="post" action="update_activite" class="update_activite" enctype="multipart/form-data">
       
                <div class="form-row">
                    <div class="form-group col-md-6 text-dark">
                    <label for="inputCity">Libellé</label>
                    <input type="text" class="form-control" id="inputCity" name="libelle" value="<?= $compte->libelle ?>">
                    </div>

                    <div class="form-group col-md-2 text-dark">
                    <label for="inputZip">Montant</label>
                    <input type="number" class="form-control" id="inputZip" name="montant" value="<?= $compte->montant ?>">
                    <input type="hidden" class="form-control" id="" name="evenement" value="Evenement" required>
                    </div>
                </div><br>
                <div class="form-row">
                <div class="form-group col-md-6 text-dark">
                    <label for="inputCity">Date</label>
                    <input type="date" class="form-control" id="inputCity" name="date" value="<?= $compte->date ?>">
                    </div>
                    <div class="form-group col-md-6 text-dark">
                    <label for="inputCity">Lieu</label>
                    <input type="text" class="form-control" id="inputCity" name="lieu" value="<?= $compte->lieu ?>">
                    </div>

                </div>
                <div class="form-row">

                <div class="col-6 text-dark">
                    <label for="inputAddress">Description</label>
                    <textarea class="form-control rounded-0" id="exampleFormControlTextarea1" rows="10" name="description" ><?= $compte->description ?></textarea>
                
                    </div>
                    <div class="col-md-6 text-dark">
                    
                    <a href="#" class=""><label style="cursor: pointer;"  for="aovatar" ><img id="blah"  src="<?= $compte->img ?>" alt=""></label></a>

                                <input type="file" name="image" style="display: none" id="aovatar" value="">

                                <label for="aovatar" style="cursor: pointer;" >
                                  <a class="btn btn-sm  text-light bg-primary btn-block">Charger une image</a>
                                </label>
                         
                          </div>
                    
                    </div><br><br>


                    <input type="hidden" class="form-control" id="inputZip" name="id" value="<?= $compte->id;?>">
                    <input type="hidden" class="form-control" id="inputZip" name="super_user_id" value="<?= $super_user->id;?>">
                    
                    <button class='btn btn-info btn-lg btn-block' id="update_activite" type="">Mettre à jour</button>
                    
            </form>
            
            
            
        </div>

    </div><!-- tab-pane -->
    </div><!-- br-pagebody -->
  <!-- </form> -->
</div><!-- br-mainpanel -->

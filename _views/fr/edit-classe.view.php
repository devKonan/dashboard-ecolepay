<?php 
$compte=new classes($_GET['id']);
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

            

            <form method="post" action="update_classes" class="update_classes" enctype="multipart/form-data">
       

                <div class="form-row">
                <div class="form-group col-md-3 text-dark">
                    <label for="inputCity"><b>Année Scolaire</b></label>
                    
                                        <select id="inputState"  name="annee_scolaire" class="form-control" required>
                                        <option selected value="2022 - 2023">2022 - 2023</option>
                                        <option value="2023 - 2024">2023 - 2024</option>
                                        <option value="2024 - 2025">2024 - 2025</option>
                                        
                                        </select>
                    </div>
                    <div class="form-group col-md-3 text-dark">
                    <label for="inputCity"><b>Classe</b></label>
                  
                    <select id="inputState"  name="classe" class="form-control" required>
                                        <option selected value="<?= $compte->classe ?>"><?= $compte->classe ?></option>
                                        <option value="TPS">TPS</option>
                                        <option value="PS">PS</option>
                                        <option value="MS">MS</option>
                                        <option value="GS">GS</option>
                                        <option value="CP1">CP1</option>
                                        <option value="CP2">CP2</option>
                                        <option value="CE1">CE1</option>
                                        <option value="CE2">CE2</option>
                                        <option value="CM1">CM1</option>
                                        <option value="CM2">CM2</option>
                                        <option value="6 ÈME">6 ÈME</option>
                                        <option value="5 ÈME">5 ÈME</option>
                                        <option value="4 ÈME">4 ÈME</option>
                                        <option value="3 ÈME">3 ÈME</option>
                                        <option value="2nde ">2nde</option>
                                        <option value="1 ÈRE">1 ÈRE</option>
                                        <option value="Terminale">Terminale</option>

                                        </select>
                    </div>
                </div>
                <br>
                    <input type="hidden" class="form-control" id="inputZip" name="id" value="<?= $compte->id;?>">
                    
                    <button class='btn btn-info btn-lg btn-block' id="update_classes" type="submit">Mettre à jour</button>
                    
            </form>
            
            
            
        </div>

    </div><!-- tab-pane -->
    </div><!-- br-pagebody -->
  <!-- </form> -->
</div><!-- br-mainpanel -->

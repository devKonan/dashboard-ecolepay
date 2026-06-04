<?php
    #Genéré par GeneratorClassV4.0.0 le 29-08-2025 à 15:20:21
    
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    session_start();
    include "../_class/config.php";
    include "../_constantes/constantes.php";
    include "../_functions/functions.php";

    spl_autoload_register(function($class){
        include "../_class/".$class.".php";
    });

    extract($_GET);

    function add_reversements(){

        $requireds=[];

        if(count(required($_POST,$requireds))==0){

            $reversements = new reversements;

            $reversements->id_ecole=$_POST["id_ecole"];
            $reversements->montant=$_POST["montant"];
            $reversements->date_demande=date('Y-m-d H:i:s');
            $reversements->statut="En attente";
            $reversements->date_approbation=$_POST["date_approbation"];
            $reversements->note=$_POST["note"];
            
            $name = tb_ecole::find($reversements->id_ecole);
            //var_dump($name);
            $schoolName = $name->nom;


            if($reversements->add()){

                echo json_encode(["message"=>"Ajout effectué avec succès","status"=>"success"]);
                
                //Envoi demail de confirmation
        require_once '../../PHPMailer/src/Exception.php';
        require_once '../../PHPMailer/src/PHPMailer.php';
        require_once '../../PHPMailer/src/SMTP.php';
        

        
        //Create an instance; passing `true` enables exceptions
        $mail = new PHPMailer(true);
        $frais = $payer->frais_eliah;
        
        try {
            //Server settings
            $mail->SMTPDebug = 0;                      //Enable verbose debug output
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = 'smtp.hostinger.com';                     //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            $mail->Username   = 'infos@ecolepay.ci';                     //SMTP username
            $mail->Password   = 'Lkmdigital@1234#';                               //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
            $mail->CharSet = 'UTF-8';
        
            //Recipients
            $mail->setFrom('infos@ecolepay.ci', 'Reversement EcolePay');
            //$mail->addAddress($payer->email, $payer->nom_parent);     //Add a recipient
            $mail->addAddress('jp.lasme@lkmdigital.ci');               //Name is optional
            //$mail->addReplyTo('info@example.com', 'Information');
            $mail->addCC('aymeric.pene@lkmdigital.ci');

        
            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = 'Demande de reversement reçue !';
            $mail->Body = '
                            <!DOCTYPE html>
                            <html lang="fr">
                            <head>
                                <meta charset="UTF-8">
                                <style>
                                    body {
                                        font-family: Arial, sans-serif;
                                        background-color: #f7f9fc;
                                        color: #333;
                                        margin: 0;
                                        padding: 0;
                                    }
                                    .container {
                                        background: #fff;
                                        max-width: 600px;
                                        margin: 20px auto;
                                        border-radius: 8px;
                                        padding: 20px;
                                        border: 1px solid #e0e0e0;
                                        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
                                    }
                                    .header {
                                        text-align: center;
                                        background: #4CAF50;
                                        color: white;
                                        padding: 15px;
                                        border-radius: 8px 8px 0 0;
                                    }
                                    .details {
                                        margin: 20px 0;
                                        padding: 10px;
                                        background: #f1f1f1;
                                        border-radius: 6px;
                                    }
                                    .details p {
                                        margin: 8px 0;
                                    }
                                    .footer {
                                        text-align: center;
                                        margin-top: 20px;
                                        font-size: 12px;
                                        color: #888;
                                    }
                                    .btn {
                                        display: inline-block;
                                        margin-top: 15px;
                                        padding: 10px 20px;
                                        background: #4CAF50;
                                        color: white;
                                        text-decoration: none;
                                        border-radius: 6px;
                                    }
                                </style>
                            </head>
                            <body>
                                <div class="container">
                                    <div class="header">
                                        <h2>Demande de reversement reçue ✅</h2>
                                    </div>
                                    <p>Bonjour,</p>
                                    <p>Une nouvelle demande de reversement a été effectuée sur la plateforme <strong>EcolePay</strong>. Voici les détails :</p>
                                    
                                    <div class="details">
                                        <p><strong>École :</strong> ' . $schoolName . '</p>
                                        <p><strong>Montant demandé :</strong> ' . number_format($_POST["montant"], 0, ",", " ") . ' FCFA</p>
                                        <p><strong>Date de la demande :</strong> ' . date("d/m/Y H:i", strtotime(date('Y-m-d H:i:s'))) . '</p>
                                        <p><strong>Statut :</strong> En attente</p>
                                        <p><strong>Note :</strong> ' . ($_POST["note"] ?? "Aucune") . '</p>
                                    </div>
                                    
                                    <p>Vous pouvez consulter et valider cette demande dans votre interface d’administration.</p>
                                    
                                    
                            
                                    <div class="footer">
                                        <p>© ' . date("Y") . ' EcolePay - Tous droits réservés.</p>
                                    </div>
                                </div>
                            </body>
                            </html>
                            ';

            $mail->AltBody = "Demande de reversement reçue ✅

                                Bonjour,
                                
                                Une nouvelle demande de reversement a été effectuée sur la plateforme EcolePay.
                                
                                Détails de la demande :
                                - École : " . $schoolName . "
                                - Montant demandé : " . number_format($_POST["montant"], 0, ",", " ") . " FCFA
                                - Date de la demande : " . date("d/m/Y H:i", strtotime(date('Y-m-d H:i:s'))) . "
                                - Statut : En attente
                                - Note : " . ($_POST["note"] ?? "Aucune") . "
                                
                                
                                
                                © " . date("Y") . " EcolePay - Tous droits réservés.";

        
            $mail->send();
            //echo 'Message has been sent';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
            }else{

                echo json_encode(["message"=>"Echec de l'ajout veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
    }

    function update_reversements(){

        $requireds=[];
        
        if(count(required($_POST,$requireds))==0){

            $reversements = reversements::find($_POST["id"]);

            $reversements->id_ecole=$_POST["id_ecole"];
            $reversements->montant=$_POST["montant"];
            $reversements->date_demande=$_POST["date_demande"];
            $reversements->statut=$_POST["statut"];
            $reversements->date_approbation=$_POST["date_approbation"];


            if($reversements->update()){

                echo json_encode(["message"=>"Mofdification éffectué avec succès","status"=>"success"]);
            }else{

                echo json_encode(["message"=>"Echec de la mofdification veuillez réessayer","status"=>"error"]);
            }

        }else{
            echo json_encode(["message"=>"Veuillez saisir tous les champs obligatoires","status"=>"error","fields"=>required($_POST,$requireds)]
                            );
        }
        
    }

    function delete_reversements(){

        $id = $_POST["id"];

        if(!isset($id))
            routes::index();

        if(reversements::delete($id)){

            echo json_encode(["message"=>"Suppresion éffectué avec succès","status"=>"success"]);
        }else{

            echo json_encode(["message"=>"Echec de la suppression","status"=>"error"]);
        }
    
    }

    if (function_exists($function)) {
    
        $function();

    }else{
    
        routes::index();
    }

    
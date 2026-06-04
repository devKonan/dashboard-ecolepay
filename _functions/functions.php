<?php

function admin_role($role)
{
    if ($role == 1) {
        return 1;
    } else {
        return 0;
    }
}

function is_utilisateur($role)
{
    return $role == 2;
}



function extract_char($var)
{

    $var = str_replace('-', '', $var);
    $var = str_replace('(', '', $var);
    $var = str_replace(')', '', $var);
    $var = str_replace(' ', '', $var);

    return $var;
}

function send_sms($message, $contact)
{

    $ch = curl_init();

    $contact = str_replace(['+225', '+', '225'], ['', '', ''], $contact);

    curl_setopt($ch, CURLOPT_URL, "http://badev.lorbouor.org/api/v1/sms");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "email=2019@civagrihack.ci&password=2019civagrihack&cellphone=$contact&message_content=$message");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $server_output = curl_exec($ch);

    // var_dump($server_output);

    curl_close($ch);
}

function get_url_youtube($url)
{

    $data = explode('?v=', $url);

    if (isset($data[1])) {

        return  'https://www.youtube.com/embed/' . $data[1];
    } else {

        $data = explode('be/', $url);
        return  'https://www.youtube.com/embed/' . $data[1];
    }
}

function active($etat)
{

    if ($etat == 1) {

        return '<span class="badge badge-success">Activé</span>';
    } else {

        return '<span class="badge badge-warning">Désactivé</span>';
    }
}

function paye($statut)
{

    if ($statut == 1) {

        return '<span class="badge badge-success">Payé</span>';
    } else {

        return '<span class="badge badge-danger">Echec</span>';
    }
}

function payee($statut)
{

    if ($statut == 1) {

        return '<span class="badge badge-success">Payé</span>';
    } else {

        return '<span class="badge badge-info">En attente</span>';
    }
}

function upload_file($nomFicher, $dossier = "_files/", $allowedMimeTypes = ['application/pdf'])
{
    if (!isset($_FILES[$nomFicher])) {
        return false;
    } else {
        $fichier = $_FILES[$nomFicher];
    }

    if ($fichier['error'] !== 0) {
        return false;
    }

    if (!file_exists($fichier['tmp_name'])) {
        return false;
    }

    // Vérifier le type MIME du fichier
    $fileMimeType = mime_content_type($fichier['tmp_name']);
    if (!in_array($fileMimeType, $allowedMimeTypes)) {
        return false;
    }

    $name = $fichier["name"];
    $ext = pathinfo($name, PATHINFO_EXTENSION); // Récupère l'extension de fichier

    $filePath = $dossier . 'FILE_' . CodeActivation(3) . time() . '.' . $ext;

    if (move_uploaded_file($fichier['tmp_name'], '../' . $filePath)) {
        return $filePath;
    } else {
        return false;
    }
}



function valide_email($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}


function token_true($nam_token)
{
    return $_POST[$nam_token] == $_SESSION[$nam_token];
}

function pathUrl($lien)
{

    return "https://innovecrea.com/Innovecrea-admin/" . $lien;
}

function base64_to_jpeg($base64_string, $output_file = "../_files/_images/image.jpeg")
{

    $ifp = fopen($output_file, 'wb');

    $data = explode(',', $base64_string);
    fwrite($ifp, base64_decode($data[1]));
    fclose($ifp);

    return $output_file;
}

function DateHistorique($date)
{
    $temps = strtotime(date("Y-m-d H:i:s")) - strtotime($date);

    if ($temps < 60) {
        return "Il y a  " . $temps . "s";
    } elseif ($temps < 3600) {
        return "Il y a  " . round(($temps / 60), 0) . "min";
    } elseif ($temps < 86400) {
        return "Il y a  " . round(($temps / 3600), 0) . "H";
    } elseif ($temps < 604800) {
        return "Il y a  " . round(($temps / 86400), 0) . " Jours";
    } else {
        return $date;
    }
}

function alert($status, $message)
{

    return '<div class="alert alert-' . $status . '" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
                ' . $message . '
            </div>';
}

function sendMessage($id_phone, $message)
{

    $content = array(
        "fr" => $message,
        "en" => $message
    );

    $fields = array(
        'app_id' => "baad455f-ef73-44dd-9a8d-d0015d7dc292",
        'include_aliases' => ['external_id' => [$id_phone]],
        'target_channel' => 'push',
        'contents' => $content
    );

    $fields = json_encode($fields);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json; charset=utf-8',
        'Authorization: Key os_v2_app_xkwukx7poncn3gun2aav27ocskkfmryclqcu22n42muiek4hn2z47bd5mhn4jh63ziuwtdvzqvygpmpoz2fhtwrvttjnkb2j62saq5i'
    ));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

    $response = curl_exec($ch);
    curl_close($ch);

    return $response;
}


function required($arrayPost, $required)
{

    $errors = [];

    $champsPost = [];

    foreach ($arrayPost as $name => $valeur) {

        $champsPost[] = $name;
    }


    foreach ($required as $champs) {

        if (!in_array($champs, $champsPost) || str_replace(" ", "", $arrayPost[$champs]) == "") {

            $errors[] = $champs;
        }
    }


    return $errors;
}

function send_mail_new_account($email, $full_name)
{


    $mail = new phpmailer(true);
    $mail->isHTML(true);
    $mail->CharSet = "utf-8";
    $mail->Subject = 'Compte OuiPay';
    $mail->Body    = '
                    <body>
                        <div style="
                                background: #1d2939;width: 100%;
                                height: 500px;
                                padding-top: 100px;"  class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

                            <div  style="
                                width: 400px;
                                margin: auto;
                                background: #fff;
                                padding: 30px;
                                border-radius: 5px;" class="login-wrapper wd-300 wd-xs-400 pd-25 pd-xs-40 bg-white rounded shadow-base">
                                <div  class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal"><img style="font-size: 28px;
                        position: relative;
                        top: 18px;" src="' . URL . '' . LOGO . '" alt=""></span> <span id="logo" style="font-size: 22px;color:#1d2939" ><b>OuiPay</b></span> <span class="tx-normal"></span></div>
                                <div class="tx-centers mg-b-60">
                                    <br>
                                    <p>
                                        Bonjour <b style="color: #1d2939;">' . $full_name . '</b> <br>
                                        Nous vous souhaitons la bienvenue dans la grande famille <b style="color: #1d2939;">OuiPay</b>.<br>
                                        Vous pouvez maintenent vous connecter <br>
                                    </p>
                                </div><br>
                                <a href="' . URL . '" class="btn btn-info btn-block" style="color: #fff;
                                background: #17a2b8;
                                padding: 10px;
                                border-radius: 5px;
                                text-decoration: none;">Aller au site</a>
                            </div><!-- login-wrapper --><br>
                            <center style="color:#fff">© <a style="color:#fff;text-decoration:none" href="' . URL . '" >' . URL . '</a> </center>
                        </div><!-- d-flex -->

                    </body>';
    $mail->setFrom('ouipay@ouipay.com', 'Support OuiPay');
    $mail->addAddress($email, $_SESSION["full_name"]);
    $mail->send();
}

function send_mail_mod_password($email, $full_name, $hash)
{


    $mail = new phpmailer(true);
    $mail->isHTML(true);
    $mail->CharSet = "utf-8";
    $mail->Subject = 'Compte OuiPay';
    $mail->Body    = '
                    <body>
                        <div style="
                                background: #1d2939;width: 100%;
                                height: 500px;
                                padding-top: 100px;"  class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

                            <div  style="
                                width: 400px;
                                margin: auto;
                                background: #fff;
                                padding: 30px;
                                border-radius: 5px;" class="login-wrapper wd-300 wd-xs-400 pd-25 pd-xs-40 bg-white rounded shadow-base">
                                <div  class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal"><img style="font-size: 28px;
                        position: relative;
                        top: 18px;" src="' . URL . '' . LOGO . '" alt=""></span> <span id="logo" style="font-size: 22px;color:#1d2939" ><b>OuiPay</b></span> <span class="tx-normal"></span></div>
                                <div class="tx-centers mg-b-60">
                                    <br>
                                    <p>
                                        Bonjour <b style="color: #1d2939;">' . $full_name . '</b> <br>
                                        Pour la modifcation de votre mot de passe <b style="color: #1d2939;">OuiPay</b>, veuillez clique sur le lien .<br>
                                        Si vous avez rien demander, veuillez ignorer ce mail<br>
                                    </p>
                                </div><br>
                                <a href="' . URL . 'restore-' . $hash . '" class="btn btn-info btn-block" style="color: #fff;
                                background: #17a2b8;
                                padding: 10px;
                                border-radius: 5px;
                                text-decoration: none;">Modification</a>
                            </div><!-- login-wrapper --><br>
                            <center style="color:#fff">© <a style="color:#fff;text-decoration:none" href="' . URL . '" >' . URL . '</a> </center>
                        </div><!-- d-flex -->

                    </body>';
    $mail->setFrom('ouipay@ouipay.com', 'Support OuiPay');
    $mail->addAddress($email, $_SESSION["full_name"]);
    $mail->send();
}

function dateFr($date)
{

    setlocale(LC_TIME, "fr_FR");

    return utf8_encode(strftime(" %d %B %Y ", strtotime($date))) . date('à H:i:s', strtotime(($date)));
}

function MoisFr($mois)
{

    setlocale(LC_TIME, "fr_FR");

    return utf8_encode(strftime("%B", strtotime('01-' . $mois . '-2000')));
}


function dateFrNoTime($date)
{

    setlocale(LC_TIME, "fr_FR");

    return utf8_encode(strftime(" %d %B %Y ", strtotime($date)));
}





function ValiderMail($adresse, $nom, $numerodecompte)
{
    //$email_from = 'info@ezyshopci.com';
    $email = $adresse;
    $nom = $nom;
    $headers = 'From:doumgba-marche@doumgba-marche.com' . "\r\n";
    $headers .= "Organization: Sender Organization\r\n";
    $headers .= 'Reply-To: doumgba-marche@doumgba-marche.com' . "\r\n";
    $headers .= "MIME-Version: 1.0" . "\r\n";
    $headers .= 'Content-Type: text/html; charset="utf-8; charset=iso-8859-1" ' . "\r\n";
    $headers .= 'X-Mailer: ' . phpversion() . "\r\n";
    $message = '<Doctype html><html><body>';
    $message .= '<img width=100 src="http://doumgba-marche.com/_files/logo-1.png" alt="logo"  />';
    $message .= ' <h1>Bonjour ' . $nom . "</h1> \r\n";
    $message .= " <br>Félicitation vous êtes maintenant inscrit au Doumgba Marché ! Vous pourrez grâce à votre compte: \n";
    $message .= " <li> Achéter des articles </li>\r\n";
    $message .= " <li> Vendre des articles </li>\r\n";
    $message .= " <li> Livrer des article </li>\r\n";
    // $message .= "<p>Cliquez sur le liens ci desous pour <strong>confirmer votre adresse e-mail</strong> .<br><a href='http://doumgba-marche.com/confirmation-". $numerodecompte . "'>doumgba-marche.com/confirmation-" . $numerodecompte . "</a></p> \n";
    $message .= "<p> N'hésitez pas à inviter vos amis à découvrir nos offres et services. <br>Notre équipe est à votre service.</p> \r\n";
    $message .= '</body></html>';
    $sujet = 'Activation de compte Doumgba Marché';
    //adresse d'envoie
    mail($email, $sujet, $message, $headers);

    return true;
}

function redirec($lien)
{

    echo '<script> window.location="' . $lien . '"</script>';
    die();
}

function ModifierCode($adresse, $numerodecompte)
{
    //$email_from = 'info@ezyshopci.com';
    $email = $adresse;
    $headers = 'From:doumgba-marche@doumgba-marche.com' . "\r\n";
    $headers .= "Organization: Sender Organization\r\n";
    $headers .= 'Reply-To: doumgba-marche@doumgba-marche.com' . "\r\n";
    $headers .= "MIME-Version: 1.0" . "\r\n";
    $headers .= 'Content-Type: text/html; charset="utf-8; charset=iso-8859-1" ' . "\r\n";
    $headers .= 'X-Mailer: ' . phpversion() . "\r\n";
    $message = '<Doctype html><html><body>';
    $message .= '<img width=100 src="http://doumgba-marche.com/_files/logo-1.png" alt="logo" alt="doumgba-marche" />';
    $message .= ' <h1>Modification du mot de passe' . "</h1> \r\n";
    $message .= " <br>Vous pouvez maintenent modifier votre mot de passe  \n";
    $message .= "<p>Cliquez sur le liens ci desous pour <strong>modifier votre mot de passe</strong> .<br><a href='http://doumgba-marche.com/restauration-" . $numerodecompte . "'>http://doumgba-marche.com/restauration-" . $numerodecompte . "</a></p> \n";
    $message .= "<p>Si vous n'avez rien demander vous pouvez ignorer cet mail. <br>Notre équipe est à votre service.</p> \r\n";
    $message .= '</body></html>';
    $sujet = 'Modification de mot de passe';
    //adresse d'envoie
    mail($email, $sujet, $message, $headers);

    return true;
}


function CodeActivation($char = 5)
{
    $nbcar = $char;
    $string = '';
    $chaine = strtoupper('abcdefghijklmnpqrstuvwxy123456789');
    srand((float)microtime() * 1000000);
    for ($i = 0; $i < $nbcar; ++$i) {
        $string .= $chaine[rand() % strlen($chaine)];
    }

    return $string;
}



function hashed($char = 4)
{
    $nbcar = $char;
    $string = '';
    $chaine = strtoupper('1234567890');
    srand((float)microtime() * 1000000);
    for ($i = 0; $i < $nbcar; ++$i) {
        $string .= $chaine[rand() % strlen($chaine)];
    }

    return $string;
}


function AlerteMail($texte = [
    'Nouvelle commande',
    'Nouvelle commande sur votre espace administrateur',
    'voir la commande',
    'Alerte commande Modall',
    'ouattaradesijeanmarie@gmail.com'
])
{
    $email = $texte[4];
    $headers = 'From:doumgba-marche@doumgba-marche.com' . "\r\n";
    $headers .= "Organization: Sender Organization\r\n";
    $headers .= 'Reply-To: doumgba-marche@doumgba-marche.com' . "\r\n";
    $headers .= "MIME-Version: 1.0" . "\r\n";
    $headers .= 'Content-Type: text/html; charset="utf-8; charset=iso-8859-1" ' . "\r\n";
    $headers .= 'X-Mailer: ' . phpversion() . "\r\n";
    $message = '<Doctype html><html><body>';
    $message .= '<img width=100 src="http://doumgba-marche.com/_files/logo-1.png" alt="logo" alt="doumgba-marche" />';
    $message .= ' <h1>' . $texte[0] . "</h1> \r\n";
    $message .= $texte[1] . "<br> \n";
    $message .= "<p>Cliquez sur le liens ci dessous pour <strong>" . $texte[2] . "</strong> .<br><a href='https://doumgba-marche.com/'>Doumgba Marché</a></p> \n";
    $message .= '</body></html>';
    $sujet = $texte[3];
    //adresse d'envoie
    mail($email, $sujet, $message, $headers);

    return true;
}


function EnvoieMail($adresse, $messageEmail)
{
    //$email_from = 'info@ezyshopci.com';
    $email = $adresse;
    $headers = 'From:ezyshopci@ezyshopci.com' . "\r\n";
    $headers .= "Organization: Sender Organization\r\n";
    $headers .= 'Reply-To: ezyshopci@ezyshopci.com' . "\r\n";
    $headers .= "MIME-Version: 1.0" . "\r\n";
    $headers .= 'Content-Type: text/html; charset="utf-8; charset=iso-8859-1" ' . "\r\n";
    $headers .= 'X-Mailer: ' . phpversion() . "\r\n";
    $message = '<Doctype html><html><body>';
    $message .= '<img width=100 src="https://ezyshopci.com/assets/img/logo/logo-2.png" alt="logo" alt="Ezyshopci" /><br><br>';
    $message .= " $messageEmail <br> \n";
    $message .= "<p>Cliquez sur le liens ci desous pour <strong> visiter notre site</strong> .<br><a href='https://ezyshopci.com'>ezyshopci.com</a></p> \n";
    $message .= '</body></html>';
    $sujet = 'Nouveau message';
    //adresse d'envoie
    mail($email, $sujet, $message, $headers);

    return true;
}


function TokenGenerate($form = 'token')
{

    $length = 40;
    $token = bin2hex(openssl_random_pseudo_bytes($length));
    $_SESSION[$form] = $token;
    $inputToken = "<input name='$form' value='$token' type='hidden' >";
    return $inputToken;
}

function TokenGenerateEgain()
{

    $length = 40;
    $token = bin2hex(openssl_random_pseudo_bytes($length));
    $_SESSION['token2'] = $token;
    $inputToken = "<input name='token2' value='$token' type='hidden' >";
    return $inputToken;
}


function HeaderXframe($niveau = 0, $site = null)
{

    switch ($niveau) {

        case 0:
            # tout les sites peuvent m'integrer en iframe

            header('X-Frame-Options: ALLOWALL');

            break;

        case 1:
            # les page de la meme origine peuvent m'integrer en iframe

            header('X-Frame-Options: SAMEORIGIN');

            break;

        case 2:
            # Un site precis peut m'integrer en iframe

            header('X-Frame-Options: ALLOW-FROM https://".$site."/');

            break;

        case 3:
            # aucun site peut m'integrer en iframe

            header('X-Frame-Options: DENY');

            break;

        default:
            # tout les sites peuvent m'integrer en iframe

            header('X-Frame-Options: ALLOWALL');

            break;
    }
}
function ChargerFicher($nomFicher, $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg'], $dossier = "_files/")
{

    if (!isset($_FILES[$nomFicher])) {

        echo "echec1";
    } else {

        $fichier = $_FILES[$nomFicher];
    }

    if ($fichier['error'] !== 0) {

        echo "echec 2";
    }

    if (!file_exists($fichier['tmp_name'])) {

        echo "echec 3";
    }

    $maxFileSize = 5 * 10e6; // = 2 000 000 bytes = 2MB
    if ($fichier['size'] > $maxFileSize) {

        return false;
    }

    $imageData = getimagesize($fichier['tmp_name']);

    if (!$imageData) {

        return false;
    }

    $mimeType = $imageData['mime'];

    if (!in_array($mimeType, $allowedMimeTypes)) {

        return false;
    }
    $time = round(microtime(true));
    $image = $dossier . 'IMG_' . $time . '.' . str_replace("image/", "", $fichier['type']);

    if (move_uploaded_file($fichier['tmp_name'], '../' . $image)) {

        return $image;
    } else {

        return 7;
    }
}

function CaptchaV2($response_post)
{

    $post_data = "secret=6LfdUvcUAAAAANlk42FQw1EKvXAhj29KaTnvaSUm&response=" . $response_post . "&remoteip=" . $_SERVER['REMOTE_ADDR'];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded; charset=utf-8', 'Content-Length: ' . strlen($post_data)));
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    $googresp = curl_exec($ch);
    $decgoogresp = json_decode($googresp);
    curl_close($ch);

    return $decgoogresp;
}


function VerifieCaptcha($user_response)
{

    $fields_string = '';
    $fields = array(
        'secret' => '6LfdUvcUAAAAANlk42FQw1EKvXAhj29KaTnvaSUm',
        'response' => $user_response
    );
    foreach ($fields as $key => $value)
        $fields_string .= $key . '=' . $value . '&';
    $fields_string = rtrim($fields_string, '&');

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://www.google.com/recaptcha/api/siteverify');
    curl_setopt($ch, CURLOPTtableauPost, count($fields));
    curl_setopt($ch, CURLOPTtableauPostFIELDS, $fields_string);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, True);

    $result = curl_exec($ch);
    curl_close($ch);

    // <div class="g-recaptcha" data-sitekey="__Site_Key__"></div>

    return json_decode($result, true);
}



function ContactMail($tableauPost)
{
    $email = "ouattaradesijeanmarie@gmail.com";
    $headers = 'From:doumgba-marche@doumgba-marche.com' . "\r\n";
    $headers .= "Organization: Sender Organization\r\n";
    $headers .= 'Reply-To: doumgba-marche@doumgba-marche.com' . "\r\n";
    $headers .= "MIME-Version: 1.0" . "\r\n";
    $headers .= 'Content-Type: text/html; charset="utf-8; charset=iso-8859-1" ' . "\r\n";
    $headers .= 'X-Mailer: ' . phpversion() . "\r\n";
    $message = ' <h1><img width=100 src="http://doumgba-marche.com/_files/logo-1.png" alt="logo" alt="doumgba-marche" /> <br> Message d\'un visiteur</h1>' . " \r\n";

    $message .= ' <p>NOM & PRENOM : <b> ' . strip_tags(ucwords($tableauPost['nom'])) . ' </b>' . "</p> \r\n";
    $message .= ' <p>E-MAIL : <b> ' . strip_tags(ucwords($tableauPost['email'])) . ' </b>' . "</p> \r\n";
    $message .= ' <p>CONTACT : <b> ' . strip_tags(ucwords($tableauPost['contact'])) . ' </b>' . "</p>\r\n ";
    $message .= ' <p><br><br> ' . strip_tags(ucfirst($tableauPost['message'])) . ' ' . "</p> \r\n";


    $sujet = ucwords($tableauPost['objet']);

    return mail($email, $sujet, $message, $headers);
}

function DevisMail($tableauPost)
{
    $boundary = md5(uniqid(microtime(), TRUE));

    $facture = $_FILES['facture']['name'];

    move_uploaded_file($_FILES['facture']['tmp_name'], "../files/$facture");

    $email = "ouattaradesijeanmarie@gmail.com";
    $headers = 'From:topchrono@topchrono.com' . "\r\n";
    $headers .= 'Mime-Version: 1.0' . "\r\n";
    $headers .= 'Content-Type: multipart/mixed;boundary=' . $boundary . "\r\n";
    $headers .= "\r\n";
    $msg = 'Texte affiché par des clients mail ne supportant pas le type MIME.' . "\r\n\r\n";

    $message = 'Content-Type: text/html; charset="utf-8"; charset=iso-8859-1;' . "\r\n";

    $message .= "

    <h1><img src='https://cabinetieltc.com/Top/files/logotop.png' width='200px'> <br> Demande de devis </h1>

    <p>NOM & PRENOM : <b> " . strip_tags(ucwords($tableauPost['Nom'])) . ' </b>' . "</p>

    <p>ADRESSE E-MAIL  : <b> " . strip_tags($tableauPost['Email']) . ' </b>' . "</p>

    <p>DIMENSION : <b> " . strip_tags($tableauPost['Dimension']) . ' </b>' . "</p>

    <p>POIDS (KG) : <b> " . strip_tags($tableauPost['Poids']) . ' </b>' . "</p>

    <p>ADRESSE D'ENLEVEMENT: <b> " . strip_tags(ucwords($tableauPost['Adresse'])) . ' </b>' . "</p>

    <p>NATURE DU COLIS : <b> " . strip_tags(ucwords($tableauPost['Colis'])) . ' </b>' . "</p>

    <p>FACTURE D'ACHAT : <b> Pièce jointe </b>" . "</p>";


    $sujet = 'Demande de devis';

    $file_name = "../files/" . $facture;

    if (file_exists($file_name)) {
        $file_type = filetype($file_name);
        $file_size = filesize($file_name);
        $handle = fopen($file_name, 'r') or die('File ' . $file_name . 'can t be open');
        $content = fread($handle, $file_size);
        $content = chunk_split(base64_encode($content));
        $f = fclose($handle);
        $msg .= '--' . $boundary . "\r\n";
        $msg .= 'Content-type:' . $file_type . ';name=' . $file_name . "\r\n";
        $msg .= 'Content-transfer-encoding:base64' . "\r\n\r\n";
        $msg .= $content . "\r\n";
    }


    $msg .= '--' . $boundary . "\r\n " . $message;


    return mail($email, $sujet, $msg, $headers);
}

function AjaxQueryJS($id_form, $load = '')
{

?>
    <script type="text/javascript">
        $('.<?= $id_form ?>').submit(function(e) {


            e.preventDefault();

            var form = $(this).serialize();
            var buttonDefault = $('#<?= $id_form ?>').text();
            var button = $('#<?= $id_form ?>');

            button.attr('disabled', true);
            button.text('Veuillez patienter ...');

            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: form,
                dataType: 'json',
                success: function(result) {

                    button.attr('disabled', false);
                    button.text(buttonDefault);

                    if (result.status == "success") {

                        $('.section-alert').html(result.alert);
                        <?= $load ?>

                    } else {
                        $('.section-alert').html(result.alert);
                    }


                }
            });

        });
    </script>

<?php
}


function AjaxQueryJSFile($id_form, $load = '')
{

?>
    <script type="text/javascript">
        $('.<?= $id_form ?>').submit(function(e) {


            e.preventDefault();

            var form = new FormData($(this)[0]);

            var buttonDefault = $('#<?= $id_form ?>').text();
            var button = $('#<?= $id_form ?>');

            button.attr('disabled', true);
            button.text('Veuillez patienter ...');

            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: form,
                dataType: 'json',
                processData: false,
                contentType: false,
                success: function(result) {

                    button.attr('disabled', false);
                    button.text(buttonDefault);

                    if (result.status == "success") {

                        $('.section-alert').html(result.alert);
                        <?= $load ?>

                    } else {
                        $('.section-alert').html(result.alert);
                    }


                }
            });

        });
    </script>

<?php
}


































function AjaxQueryJSFileSweet($id_form, $load = '')
{

?>
    <script type="text/javascript">
        $(document).on('submit', '.<?= $id_form ?>', function(e) {


            e.preventDefault();

            var $form = $(this);
            console.log('Form submitted:', $form.attr('action'), 'Affectation:', $form.find('input[name="affectation"]').val());

            var form = new FormData($form[0]);

            var button = $form.find('button[type="submit"]');
            var buttonDefault = button.html();

            button.attr('disabled', true);
            button.html('<i class="fa fa-spinner fa-spin"></i> Veuillez patienter ...');

            $.ajax({
                type: 'POST',
                url: $form.attr('action'),
                data: form,
                dataType: 'json',
                processData: false,
                contentType: false,
                success: function(result) {

                    button.attr('disabled', false);
                    button.html(buttonDefault);

                    if (result.status == "success") {

                        swal("Enregistré", result.message, result.status).then(function() {
                            <?= $load ?>
                        });


                    } else {
                        swal("", result.message, result.status);
                    }


                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    console.error('Response:', xhr.responseText);
                    button.attr('disabled', false);
                    button.html(buttonDefault);
                    swal("Erreur", "Une erreur est survenue lors de l'enregistrement", "error");
                }
            });

        });
    </script>

    <!-- <script type="text/javascript">
    $('.<?= $id_form ?>').submit(function(e) {
        e.preventDefault();

        var form = new FormData($(this)[0]);

        var buttonDefault = $('#<?= $id_form ?>').text();
        var button = $('#<?= $id_form ?>');

        button.attr('disabled', true);
        button.text('Veuillez patienter ...');

        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: form,
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function(result) {
                button.attr('disabled', false);
                button.text(buttonDefault);

                if (result.status == "success") {
                    swal({
                        title: "",
                        text: result.message,
                        type: result.status,
                        showCancelButton: false,
                        confirmButtonText: "OK",
                    }).then(function() {
                        // Redirige vers une autre page après avoir appuyé sur "OK"
                        window.location.href = 'votre_page_de_redirection.html';
                    });
                } else {
                    swal("", result.message, result.status);
                }
            }
        });
    });
</script> -->


<?php
}

/**
 * Fonction pour lire un fichier CSV et retourner un tableau de données
 */
function read_csv_file($file_path)
{
    $data = [];

    if (!file_exists($file_path) || !is_readable($file_path)) {
        return false;
    }

    $handle = @fopen($file_path, "r");
    if ($handle === FALSE) {
        return false;
    }

    try {
        // Lire l'en-tête (première ligne) et nettoyer les espaces
        $headers = @fgetcsv($handle, 0, ",", '"', "\\");

        if ($headers === false || empty($headers) || !is_array($headers)) {
            fclose($handle);
            return [];
        }

        // Nettoyer les en-têtes (supprimer BOM, espaces, etc.)
        $headers = array_map(function ($header) {
            // Supprimer BOM UTF-8 si présent
            $header = preg_replace('/^\xEF\xBB\xBF/', '', $header);
            $header = trim($header);
            // Supprimer les caractères de contrôle
            $header = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $header);
            return trim($header);
        }, $headers);

        // Filtrer les en-têtes vides et réindexer
        $headers = array_values(array_filter($headers, function ($h) {
            return !empty(trim($h));
        }));

        if (empty($headers)) {
            fclose($handle);
            return [];
        }

        // Lire les données ligne par ligne
        while (($row = @fgetcsv($handle, 0, ",", '"', "\\")) !== FALSE) {
            // Ignorer les lignes vides
            if (empty(array_filter($row, function ($v) {
                return trim($v) !== '';
            }))) {
                continue;
            }

            // Normaliser le nombre de colonnes (compléter ou tronquer)
            if (count($row) < count($headers)) {
                $row = array_pad($row, count($headers), '');
            } elseif (count($row) > count($headers)) {
                $row = array_slice($row, 0, count($headers));
            }

            if (count($row) === count($headers)) {
                // Nettoyer chaque valeur
                $row = array_map(function ($v) {
                    $v = trim($v);
                    $v = preg_replace('/[\x00-\x08\x0B-\x0C\x0E-\x1F]/', '', $v);
                    return $v;
                }, $row);
                $data[] = array_combine($headers, $row);
            }
        }
    } catch (Exception $e) {
        fclose($handle);
        return false;
    }

    fclose($handle);
    return $data;
}

/**
 * Fonction pour lire un fichier Excel (.xlsx, .xls)
 * Utilise PhpSpreadsheet si disponible
 */
function read_excel_file($file_path)
{
    // Vérifier si PhpSpreadsheet est disponible
    if (class_exists('PhpOffice\PhpSpreadsheet\IOFactory')) {
        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_path);
            $worksheet = $spreadsheet->getActiveSheet();
            $data = [];
            $headers = [];
            $firstRow = true;

            foreach ($worksheet->getRowIterator() as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(false);

                $rowData = [];
                foreach ($cellIterator as $cell) {
                    $value = $cell->getCalculatedValue();
                    if ($firstRow) {
                        $headers[] = $value;
                    } else {
                        $rowData[] = $value;
                    }
                }

                if ($firstRow) {
                    $firstRow = false;
                } else {
                    if (count($rowData) === count($headers)) {
                        $data[] = array_combine($headers, $rowData);
                    }
                }
            }

            return $data;
        } catch (Exception $e) {
            return false;
        }
    }

    return false;
}

/**
 * Fonction pour détecter et lire un fichier (CSV ou Excel)
 */
function read_import_file($file_path)
{
    if (!file_exists($file_path) || !is_readable($file_path)) {
        return false;
    }

    $extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));

    if ($extension === 'csv') {
        return read_csv_file($file_path);
    } elseif (in_array($extension, ['xlsx', 'xls'])) {
        return read_excel_file($file_path);
    }

    // Essayer CSV par défaut si aucune extension
    if (empty($extension)) {
        return read_csv_file($file_path);
    }

    return false;
}

<?php

 define('USER', "u698699576_ecole");
 define('PASSWORD', "Lkmdigital@1234#");
 define('SERVER', "localhost");
 define('DB', "u698699576_ecole");

/*define('USER', "root");
define('PASSWORD', "");
define('SERVER', "localhost");
define('DB', "ecole");*/

date_default_timezone_set('Africa/Abidjan');

try {

    $db = new PDO("mysql:host=" . SERVER . ";dbname=" . DB, USER, PASSWORD);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $db;
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
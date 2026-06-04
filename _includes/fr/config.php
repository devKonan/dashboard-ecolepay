<?php

    define('USER', "mathiasmidmathia");
    define('PASSWORD', "Esso2020");
    define('SERVER', "mathiasmidmathia.mysql.db");
    define('DB', "mathiasmidmathia");

    date_default_timezone_set('Africa/Abidjan');

    try{

        $db = new PDO("mysql:host=".SERVER.";dbname=".DB, USER, PASSWORD);
        $db->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );

        return $db;
    }
    catch (Exception $e){
        die('Erreur : ' . $e->getMessage());
    }


?>
<?php
    session_start();
    include '_class/config.php';
    include "_constantes/constantes.php";
    include "_functions/functions.php";
    
    // Charger l'autoloader Composer pour PhpSpreadsheet et autres dépendances
    if (file_exists(__DIR__ . '/vendor/autoload.php')) {
        require_once __DIR__ . '/vendor/autoload.php';
    }

    spl_autoload_register(function($class){
        include "_class/".$class.".php";
    });

    
    if(isset($_SESSION['lang'])){

        $lang=$_SESSION['lang'];

    }else{

        $lang="fr";    
    }


	if(!isset($_GET['page'])){

		$_GET['page']='accueil';
	}

    HeaderXframe(0);

    // $ppci_users = new ppci_users;

   	$access_super_user = new access_super_user;
   	$access_super_user->as_access($_GET['page']);

	if(isset($_GET['page'])){

    	$page=strtolower($_GET['page']);

		if(is_file(path::path_url($page))){

            if(!in_array($page,$access_super_user->no_include)){
                path::path_include('header');
                path::add_base();
            }

			path::path_view($page);

		}else{

			path::path_view('404');
		}

	}elseif(is_file(path::path_url('accueil'))){

		path::path_view('accueil');
	}
    
    if(!in_array($page,$access_super_user->no_include) && is_file(path::path_url($page))){
        path::path_include('footer');
        path::add_base();
    }

?>

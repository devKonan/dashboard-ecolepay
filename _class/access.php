<?php

class access{

	public $no_include=['login','404','forget-password','sign-in','restore','activation','message-creation','privacy-policy'];
	public $pages_access = [
							'IdUser'=>['accueil','paiement-cantine','echeancier-cantine','settings','notifications','deposit','withdrawal','claim','claim-discution','acheteurs','livreurs','activite','mod-activite'
										]
							];

	public function __construct(){

	}


	public function as_access($page){

		foreach ($this->pages_access as $session_id => $pages) {

			if(isset($_SESSION[$session_id]) && !empty($_SESSION[$session_id])){

				#continue
				$_array=explode('Id', $session_id);
				$class=strtolower($_array[1]);
				global $$class;
 				$$class=$class::find($_SESSION[$session_id]);
			}

			if(in_array($page, $pages)){

				if(isset($_SESSION[$session_id]) && !empty($_SESSION[$session_id])){

					#continue;

				}else{

					header("location:/login");
				}

			}

		}

	}

}

<?php

class access_super_user
{

	public $no_include = ['login', '404', 'dons'];
	public $pages_access = [
		'IdSuper_user' => [
			'echeancier-scolarite',
			'echeancier-scolarite-ecole',
			'echeancier-scolarite-classe',
			'paiement-scolarite',
			'paiement-scolarite-ecole',
			'paiement-scolarite-classe',
			'echeancier-cantine',
			'echeancier-cantine-ecole',
			'echeancier-cantine-classe',
			'paiement-cantine',
			'paiement-cantine-ecole',
			'paiement-cantine-classe',
			'echeancier-transport',
			'echeancier-transport-ecole',
			'echeancier-transport-classe',
			'paiement-transport',
			'paiement-transport-ecole',
			'paiement-transport-classe',
			'liste-classes',
			'edit-classe',
			'liste-ecoles',
			'edit-school-8',
			'settings',
			'super-user',
			'frais-ecolage',
			'extra-scolaire',
			'paiements',
			'paiement-ecole',
			'administrateurs',
			'users',
			'quiz',
			'accueil',
			'horaires-car',
			'edit-horaires-car',
			'cantine-semaine',
			'edit-cantine-semaine',
			'devoirs-classes',
			'conges-classes',
			'emploi-classes',
			'tarifs-classes',
			'notifications',
			'fiche-renseignement',
			'paiements-manuels',
			'echeancier-tranches-globales',
			'super-users',
			'reversements',
			'withdraw'
		]
	];

	public function __construct() {}


	// Pages interdites au rôle "utilisateur" (role == 2)
	public $pages_admin_only = ['super-users', 'reversements', 'withdraw'];

	public function as_access($page)
	{

		foreach ($this->pages_access as $session_id => $pages) {

			if (isset($_SESSION[$session_id]) && !empty($_SESSION[$session_id])) {

				#continue
				$_array = explode('Id', $session_id);
				$class = strtolower($_array[1]);
				global $$class;
				$$class = $class::find($_SESSION[$session_id]);
			}

			if (in_array($page, $pages)) {

				if (isset($_SESSION[$session_id]) && !empty($_SESSION[$session_id])) {

					// Bloquer les pages réservées à l'admin pour le rôle "utilisateur"
					if (in_array($page, $this->pages_admin_only)) {
						$_array = explode('Id', $session_id);
						$class = strtolower($_array[1]);
						global $$class;
						$current_user = $$class ?? $class::find($_SESSION[$session_id]);
						if ($current_user && isset($current_user->role) && $current_user->role != 1) {
							header("location:accueil");
							exit;
						}
					}

				} else {

					header("location:login");
				}
			}
		}
	}
}
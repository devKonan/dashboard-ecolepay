<?php 
  //Genéré par GeneratorClassV4.0.0 le 27-03-2023 à 00:05:50

     class tb_lkmdigital extends spacework {

        public $fields=['id_ecole','matricule','code_famille','nom','prenom','date_naissance','lieu_naissance','classe','telephone','telephone2','affectation'];

        public function __construct(){

            parent::__construct();
        }

        public static function ListeEleves($id_ecole)
        {
            global $db;
            $query = $db->prepare("SELECT * FROM tb_lkmdigital WHERE id_ecole = '$id_ecole' ORDER BY id DESC");
            $query->execute();
            return $query->FetchAll(PDO::FETCH_OBJ);
        }

        /**
         * Recherche un élève par matricule (prioritaire) ou par nom+prenom+date_naissance
         * Retourne l'objet élève ou null si non trouvé
         */
        public static function findByMatriculeOrName($id_ecole, $matricule, $nom, $prenom, $date_naissance)
        {
            global $db;

            // Normaliser la date pour comparaison (accepter les formats d-m-Y ou Y-m-d)
            $date_normalized = $date_naissance;
            if (strpos($date_naissance, '-') !== false) {
                $parts = explode('-', $date_naissance);
                if (count($parts) === 3 && strlen($parts[2]) === 4) {
                    // Format d-m-Y, convertir en Y-m-d pour comparaison
                    $date_normalized = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                }
            }

            // 1. Chercher par matricule si fourni et non vide
            if (!empty($matricule)) {
                $q = $db->prepare("SELECT * FROM tb_lkmdigital WHERE id_ecole = :id_ecole AND matricule = :matricule LIMIT 1");
                $q->execute(['id_ecole' => $id_ecole, 'matricule' => $matricule]);
                $eleve = $q->fetch(PDO::FETCH_OBJ);
                if ($eleve) return $eleve;
            }

            // 2. Chercher par nom + prenom + date_naissance
            // Essayer avec les deux formats de date (d-m-Y ou Y-m-d)
            $q = $db->prepare("SELECT * FROM tb_lkmdigital
                WHERE id_ecole = :id_ecole
                AND LOWER(TRIM(nom)) = LOWER(TRIM(:nom))
                AND LOWER(TRIM(prenom)) = LOWER(TRIM(:prenom))
                AND (date_naissance = :date1 OR date_naissance = :date2)
                LIMIT 1");
            $q->execute([
                'id_ecole' => $id_ecole,
                'nom' => $nom,
                'prenom' => $prenom,
                'date1' => $date_naissance,
                'date2' => $date_normalized
            ]);
            return $q->fetch(PDO::FETCH_OBJ) ?: null;
        }

        /**
         * Met à jour un élève existant avec les nouvelles données
         * Retourne true si succès, false si échec
         */
        public static function updateStudent($id, $data)
        {
            global $db;

            $fields = [];
            $params = ['id' => $id];

            // Mapper les champs possibles
            $mapping = [
                'matricule' => 'matricule',
                'code_famille' => 'code_famille',
                'nom' => 'nom',
                'prenom' => 'prenom',
                'date_naissance' => 'date_naissance',
                'lieu_naissance' => 'lieu_naissance',
                'classe' => 'classe',
                'telephone' => 'telephone',
                'telephone2' => 'telephone2',
                'affectation' => 'affectation'
            ];

            foreach ($mapping as $dbField => $dataKey) {
                if (isset($data[$dataKey])) {
                    $fields[] = "$dbField = :$dbField";
                    $params[$dbField] = $data[$dataKey] !== '' ? $data[$dataKey] : null;
                }
            }

            if (empty($fields)) return false;

            $sql = "UPDATE tb_lkmdigital SET " . implode(', ', $fields) . " WHERE id = :id";
            $stmt = $db->prepare($sql);
            return $stmt->execute($params);
        }
    }
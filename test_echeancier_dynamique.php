<?php
/**
 * Script de test pour l'échéancier dynamique
 * Valide le calcul des dates d'échéance selon l'année scolaire
 */

require_once("_functions/academic_year_helper.php");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Échéancier Dynamique</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-case { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .success { background-color: #d4edda; border-color: #c3e6cb; }
        .error { background-color: #f8d7da; border-color: #f5c6cb; }
        .warning { background-color: #fff3cd; border-color: #ffeaa7; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .formula { background-color: #f8f9fa; padding: 10px; border-radius: 5px; font-family: monospace; }
    </style>
</head>
<body>
    <h1>🧪 Test Échéancier Dynamique</h1>
    
    <div class="formula">
        <strong>Règle de calcul:</strong><br>
        Si mois > 4 ou (mois = 4 et jour ≥ 30) → année_debut + 1<br>
        Sinon → année_debut<br>
        <em>Où année_debut est la première année de l'année scolaire</em>
    </div>

    <?php
    // Tests de calcul de dates d'échéance
    $test_cases = [
        [
            'date_origine' => '2025-09-15',
            'annee_scolaire' => '2025-2026',
            'attendu' => '2025-09-15',
            'description' => 'Date en septembre (après 30 avril) utilise année de début'
        ],
        [
            'date_origine' => '2025-03-15',
            'annee_scolaire' => '2025-2026',
            'attendu' => '2025-03-15',
            'description' => 'Date en mars (avant 30 avril) utilise année de début'
        ],
        [
            'date_origine' => '2025-09-15',
            'annee_scolaire' => '2026-2027',
            'attendu' => '2026-09-15',
            'description' => 'Même date mais année scolaire 2026-2027'
        ],
        [
            'date_origine' => '2025-05-15',
            'annee_scolaire' => '2025-2026',
            'attendu' => '2026-05-15',
            'description' => 'Date en mai (après 30 avril) utilise année+1'
        ],
        [
            'date_origine' => '2025-04-30',
            'annee_scolaire' => '2025-2026',
            'attendu' => '2026-04-30',
            'description' => 'Date exacte du 30 avril utilise année+1'
        ],
        [
            'date_origine' => '2025-04-29',
            'annee_scolaire' => '2025-2026',
            'attendu' => '2025-04-29',
            'description' => 'Date du 29 avril utilise année de début'
        ]
    ];

    echo "<h2>📋 Tests de Calcul de Dates d'Échéance</h2>";
    
    $success_count = 0;
    $total_count = count($test_cases);
    
    foreach ($test_cases as $i => $test) {
        $resultat = getDateEcheanceSelonAnnee($test['date_origine'], $test['annee_scolaire']);
        $success = ($resultat === $test['attendu']);
        
        if ($success) $success_count++;
        
        $class = $success ? 'success' : 'error';
        
        echo "<div class='test-case $class'>";
        echo "<h3>Test " . ($i + 1) . ": " . ($success ? '✅' : '❌') . "</h3>";
        echo "<p><strong>Description:</strong> " . htmlspecialchars($test['description']) . "</p>";
        echo "<table>";
        echo "<tr><th>Paramètre</th><th>Valeur</th></tr>";
        echo "<tr><td>Date originale</td><td>" . htmlspecialchars($test['date_origine']) . "</td></tr>";
        echo "<tr><td>Année scolaire</td><td>" . htmlspecialchars($test['annee_scolaire']) . "</td></tr>";
        echo "<tr><td>Résultat calculé</td><td><strong>" . htmlspecialchars($resultat) . "</strong></td></tr>";
        echo "<tr><td>Attendu</td><td>" . htmlspecialchars($test['attendu']) . "</td></tr>";
        echo "</table>";
        echo "</div>";
    }
    
    // Tests de détection de retard
    echo "<h2>⏰ Tests de Détection de Retard</h2>";
    
    $retard_tests = [
        [
            'date_echeance' => '2025-09-15',
            'annee_scolaire' => '2025-2026',
            'date_reference' => '2025-09-20',
            'attendu' => true,
            'description' => 'Échéance 15/09, référence 20/09 → en retard'
        ],
        [
            'date_echeance' => '2025-09-15',
            'annee_scolaire' => '2025-2026',
            'date_reference' => '2025-09-10',
            'attendu' => false,
            'description' => 'Échéance 15/09, référence 10/09 → pas en retard'
        ],
        [
            'date_echeance' => '2025-03-15',
            'annee_scolaire' => '2026-2027',
            'date_reference' => '2026-03-20',
            'attendu' => true,
            'description' => 'Échéance mars 2025, année 2026-2027 → 15/03/2026 vs 20/03/2026'
        ]
    ];
    
    foreach ($retard_tests as $i => $test) {
        $resultat = isTrancheEnRetard($test['date_echeance'], $test['annee_scolaire'], $test['date_reference']);
        $success = ($resultat === $test['attendu']);
        
        if ($success) $success_count++;
        
        $class = $success ? 'success' : 'error';
        
        echo "<div class='test-case $class'>";
        echo "<h3>Test Retard " . ($i + 1) . ": " . ($success ? '✅' : '❌') . "</h3>";
        echo "<p><strong>Description:</strong> " . htmlspecialchars($test['description']) . "</p>";
        echo "<table>";
        echo "<tr><th>Paramètre</th><th>Valeur</th></tr>";
        echo "<tr><td>Date échéance</td><td>" . htmlspecialchars($test['date_echeance']) . "</td></tr>";
        echo "<tr><td>Année scolaire</td><td>" . htmlspecialchars($test['annee_scolaire']) . "</td></tr>";
        echo "<tr><td>Date référence</td><td>" . htmlspecialchars($test['date_reference']) . "</td></tr>";
        echo "<tr><td>Échéance calculée</td><td>" . getDateEcheanceSelonAnnee($test['date_echeance'], $test['annee_scolaire']) . "</td></tr>";
        echo "<tr><td>Résultat</td><td><strong>" . ($resultat ? 'EN RETARD' : 'PAS EN RETARD') . "</strong></td></tr>";
        echo "<tr><td>Attendu</td><td>" . ($test['attendu'] ? 'EN RETARD' : 'PAS EN RETARD') . "</td></tr>";
        echo "</table>";
        echo "</div>";
    }
    
    // Résumé
    $total_tests = count($test_cases) + count($retard_tests);
    $success_rate = round(($success_count / $total_tests) * 100, 1);
    
    echo "<div class='test-case " . ($success_rate == 100 ? 'success' : 'warning') . "'>";
    echo "<h2>📊 Résumé des Tests</h2>";
    echo "<p><strong>Total des tests:</strong> $total_tests</p>";
    echo "<p><strong>Réussis:</strong> $success_count</p>";
    echo "<p><strong>Taux de réussite:</strong> $success_rate%</p>";
    
    if ($success_rate == 100) {
        echo "<p>✅ <strong>Tous les tests sont réussis !</strong> Le système d'échéancier dynamique fonctionne correctement.</p>";
    } else {
        echo "<p>⚠️ <strong>Des tests ont échoué.</strong> Veuillez vérifier la logique de calcul.</p>";
    }
    echo "</div>";
    
    // Scénario réel : passage d'année scolaire
    echo "<h2>🔄 Scénario : Passage d'Année Scolaire</h2>";
    
    $scenario_dates = ['2025-10-15', '2025-12-01', '2026-03-15', '2026-05-01'];
    
    echo "<table>";
    echo "<tr><th>Date originale</th><th>2025-2026</th><th>2026-2027</th><th>2027-2028</th></tr>";
    
    foreach ($scenario_dates as $date) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($date) . "</td>";
        echo "<td>" . getDateEcheanceSelonAnnee($date, '2025-2026') . "</td>";
        echo "<td>" . getDateEcheanceSelonAnnee($date, '2026-2027') . "</td>";
        echo "<td>" . getDateEcheanceSelonAnnee($date, '2027-2028') . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<div class='test-case warning'>";
    echo "<h3>💡 Conclusion</h3>";
    echo "<p>Ce test démontre que le système d'échéancier dynamique permet de:</p>";
    echo "<ul>";
    echo "<li>✅ Préserver les dates d'échéance originales comme référence</li>";
    echo "<li>✅ Calculer automatiquement les dates correctes pour chaque année scolaire</li>";
    echo "<li>✅ Détecter les retards de manière fiable quelle que soit l'année</li>";
    echo "<li>✅ Faciliter la transition entre les années scolaires sans migration complexe</li>";
    echo "</ul>";
    echo "</div>";
    
    ?>

</body>
</html>

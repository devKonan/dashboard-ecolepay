<?php
/**
 * Script de correction automatique des années scolaires
 * À exécuter une fois pour corriger les données existantes
 */

require_once("_functions/academic_year_helper.php");
require_once("_class/config.php");

session_start();
// Vérifier si l'utilisateur est connecté comme admin
if (!isset($_SESSION['IdSuper_user']) || empty($_SESSION['IdSuper_user'])) {
    die("Accès non autorisé");
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Correction des années scolaires</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .card { border: 1px solid #ddd; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .success { background-color: #d4edda; border-color: #c3e6cb; color: #155724; }
        .warning { background-color: #fff3cd; border-color: #ffeaa7; color: #856404; }
        .error { background-color: #f8d7da; border-color: #f5c6cb; color: #721c24; }
        button { background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .stats { display: flex; gap: 20px; margin: 20px 0; }
        .stat-box { flex: 1; padding: 15px; background: #f8f9fa; border-radius: 8px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Correction automatique des années scolaires</h1>
        
        <div class="card warning">
            <h3>⚠️ Information importante</h3>
            <p>Ce script va corriger automatiquement les années scolaires basées sur la règle :</p>
            <ul>
                <li><strong>Date >= 30 avril</strong> → Année scolaire suivante</li>
                <li><strong>Date < 30 avril</strong> → Année scolaire en cours</li>
            </ul>
            <p>Exemple : Un paiement du 15 mai 2026 sera en 2026-2027, un paiement du 15 avril 2026 sera en 2025-2026</p>
        </div>

        <?php
        if (isset($_POST['action'])) {
            try {
                global $db;
                
                if ($_POST['action'] === 'correct_all') {
                    // Corriger tous les paiements avec année incorrecte
                    $corrected = correctAnneeScolaireByDate();
                    echo "<div class='card success'>";
                    echo "<h3>✅ Correction terminée</h3>";
                    echo "<p>$corrected paiements ont été corrigés</p>";
                    echo "</div>";
                }
                
                if ($_POST['action'] === 'update_null') {
                    // Mettre à jour les paiements sans année scolaire
                    $updated = updateAllPaymentsWithoutAnneeScolaire();
                    echo "<div class='card success'>";
                    echo "<h3>✅ Mise à jour terminée</h3>";
                    echo "<p>$updated paiements sans année scolaire ont été mis à jour</p>";
                    echo "</div>";
                }
                
                // Afficher les statistiques après correction
                echo "<div class='stats'>";
                $stats = $db->query("
                    SELECT annee_scolaire, COUNT(*) as count 
                    FROM payer 
                    WHERE annee_scolaire IS NOT NULL AND annee_scolaire != ''
                    GROUP BY annee_scolaire 
                    ORDER BY annee_scolaire
                ");
                
                while ($stat = $stats->fetch(PDO::FETCH_OBJ)) {
                    echo "<div class='stat-box'>";
                    echo "<h4>$stat->annee_scolaire</h4>";
                    echo "<p>$stat->count paiements</p>";
                    echo "</div>";
                }
                echo "</div>";
                
            } catch (Exception $e) {
                echo "<div class='card error'>";
                echo "<h3>❌ Erreur</h3>";
                echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
                echo "</div>";
            }
        }
        ?>

        <div class="card">
            <h3>📊 Statistiques actuelles</h3>
            <?php
            try {
                global $db;
                
                // Statistiques générales
                $total = $db->query("SELECT COUNT(*) as count FROM payer")->fetch(PDO::FETCH_OBJ)->count;
                $with_year = $db->query("SELECT COUNT(*) as count FROM payer WHERE annee_scolaire IS NOT NULL AND annee_scolaire != ''")->fetch(PDO::FETCH_OBJ)->count;
                $without_year = $total - $with_year;
                
                echo "<div class='stats'>";
                echo "<div class='stat-box'>";
                echo "<h4>Total</h4>";
                echo "<p>$total paiements</p>";
                echo "</div>";
                echo "<div class='stat-box'>";
                echo "<h4>Avec année</h4>";
                echo "<p>$with_year paiements</p>";
                echo "</div>";
                echo "<div class='stat-box'>";
                echo "<h4>Sans année</h4>";
                echo "<p>$without_year paiements</p>";
                echo "</div>";
                echo "</div>";
                
                // Distribution par année
                echo "<h4>Répartition par année scolaire :</h4>";
                $stats = $db->query("
                    SELECT annee_scolaire, COUNT(*) as count 
                    FROM payer 
                    WHERE annee_scolaire IS NOT NULL AND annee_scolaire != ''
                    GROUP BY annee_scolaire 
                    ORDER BY annee_scolaire
                ");
                
                if ($stats->rowCount() > 0) {
                    echo "<table border='1' style='width: 100%; border-collapse: collapse;'>";
                    echo "<tr><th>Année scolaire</th><th>Nombre de paiements</th></tr>";
                    while ($stat = $stats->fetch(PDO::FETCH_OBJ)) {
                        echo "<tr><td>$stat->annee_scolaire</td><td>$stat->count</td></tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p>Aucune année scolaire trouvée</p>";
                }
                
            } catch (Exception $e) {
                echo "<p style='color: red;'>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
            }
            ?>
        </div>

        <div class="card">
            <h3>🔧 Actions de correction</h3>
            <form method="post">
                <button type="submit" name="action" value="update_null">
                    🔄 Mettre à jour les paiements sans année scolaire
                </button>
                <p style="margin-top: 10px; color: #666; font-size: 14px;">
                    Calcule l'année scolaire pour les paiements qui n'en ont pas
                </p>
            </form>
            
            <form method="post" style="margin-top: 20px;">
                <button type="submit" name="action" value="correct_all" 
                        onclick="return confirm('Cette action va corriger toutes les années scolaires incorrectes. Continuer?')">
                    ✨ Corriger toutes les années scolaires incorrectes
                </button>
                <p style="margin-top: 10px; color: #666; font-size: 14px;">
                    Vérifie et corrige toutes les années scolaires basées sur la date de paiement
                </p>
            </form>
        </div>

        <div class="card">
            <h3>🧪 Tests</h3>
            <?php
            // Tests de la fonction getAnneeScolaire
            $test_dates = [
                '2026-04-29' => '2025-2026', // Avant le 30 avril
                '2026-04-30' => '2026-2027', // Le 30 avril
                '2026-05-01' => '2026-2027', // Après le 30 avril
                '2026-03-15' => '2025-2026', // Mars
                '2026-09-01' => '2026-2027', // Septembre
            ];
            
            echo "<table border='1' style='width: 100%; border-collapse: collapse;'>";
            echo "<tr><th>Date</th><th>Année scolaire calculée</th><th>Attendu</th><th>Résultat</th></tr>";
            
            foreach ($test_dates as $date => $expected) {
                $calculated = getAnneeScolaire($date);
                $status = ($calculated === $expected) ? '✅' : '❌';
                echo "<tr>";
                echo "<td>$date</td>";
                echo "<td>$calculated</td>";
                echo "<td>$expected</td>";
                echo "<td>$status</td>";
                echo "</tr>";
            }
            echo "</table>";
            ?>
        </div>

        <div class="card">
            <h3>📝 Notes</h3>
            <ul>
                <li>Ce script utilise la fonction <code>getAnneeScolaire()</code> du helper</li>
                <li>La règle est : date >= 30 avril = année scolaire suivante</li>
                <li>Les paiements existants ne sont pas supprimés, seule l'année scolaire est mise à jour</li>
                <li>Il est recommandé de faire une sauvegarde avant d'exécuter les corrections</li>
            </ul>
        </div>
    </div>
</body>
</html>

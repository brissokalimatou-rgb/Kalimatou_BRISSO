<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste Ventes - Magasin</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: white; color: #333; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #333; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr:hover { background-color: #ddd; }
        .btn { display: inline-block; padding: 10px 15px; background: #333; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px 0 0; }
        .btn-add { background: #28a745; }
        .btn-add:hover { background: #218838; }
        .success { color: green; background: #d4edda; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .error { color: red; background: #f8d7da; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="btn">Accueil</a>
        <a href="vente.php" class="btn btn-add">Nouvelle Vente</a>
        <h2>Liste des Ventes</h2>
        
        <?php 
        include("connexobjet.php");
        $idcom = connexobjet("magasin", "myparam");
        
        if (isset($_GET['success'])) echo '<div class="success">Vente enregistrée avec succès!</div>';
        
$requete = "SELECT c.id_commande AS id_comm, CONCAT(cl.nom, ' ', cl.prenom) AS client_nom, 
                           a.design, l.quantite AS quantite, l.prix_unit, 
                           (l.quantite * l.prix_unit) AS total 
                    FROM commande c 
                    JOIN client cl ON c.id_client = cl.id_client 
                    JOIN ligne l ON l.id_comm = c.id_commande
                    JOIN article a ON a.id_article = l.id_article 
                    ORDER BY c.id_commande DESC";
        
        $result = $idcom->query($requete);
        
        if (!$result) {
            echo '<div class="error">Erreur requête: ' . htmlspecialchars($idcom->error) . '</div>';
        } else {
            $nbventes = $result->num_rows;
            echo "<h4>Il y a $nbventes ventes enregistrées</h4>";
            
            if ($nbventes > 0) {
                echo "<table>";
                echo "<tr><th>ID Vente</th><th>Client</th><th>Article(s)</th><th>Qté</th><th>Prix Unit (€)</th><th>Total (€)</th></tr>";
                
                while ($ligne = $result->fetch_array(MYSQLI_ASSOC)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($ligne['id_comm']) . "</td>";
                    echo "<td>" . htmlspecialchars($ligne['client_nom']) . "</td>";
                    echo "<td>" . htmlspecialchars($ligne['design']) . "</td>";
                    echo "<td>" . $ligne['quantite'] . "</td>";
                    echo "<td>" . number_format($ligne['prix_unit'], 2) . "</td>";
                    echo "<td>" . number_format($ligne['total'], 2) . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>Aucune vente enregistrée pour le moment.</p>";
            }
            $result->free();
        }
        
        $idcom->close();
        ?>
    </div>
</body>
</html>

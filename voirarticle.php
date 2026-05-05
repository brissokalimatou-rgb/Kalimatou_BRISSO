<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Articles - Magasin</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: white; color: #333; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: linear-gradient(145deg, #2196F3, #1976D2); color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr:hover { background-color: #ddd; }
        .btn { display: inline-block; padding: 10px 15px; background: linear-gradient(145deg, #2196F3, #1976D2); color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container">
        <h2>Liste des Articles</h2>
        <a href="index.php" class="btn">Retour Accueil</a>
        <a href="article.php" class="btn"> Ajouter Article</a>
        
        <?php
        include("connexobjet.php");
        $idcom = connexobjet("magasin", "myparam");
        
        $requete = "SELECT id_article, design, prix, categorie FROM article ORDER BY categorie";
        $result = $idcom->query($requete);
        
        if (!$result) {
            echo "<p>Erreur : impossible de lire les articles.</p>";
        } else {
            $nbarticles = $result->num_rows;
            echo "<h4>Il y a $nbarticles articles en stock</h4>";
            echo "<table>";
            echo "<tr><th>ID Article</th><th>Design</th><th>Prix (€)</th><th>Catégorie</th></tr>";
            
            while ($ligne = $result->fetch_array(MYSQLI_ASSOC)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($ligne['id_article']) . "</td>";
                echo "<td>" . htmlspecialchars($ligne['design']) . "</td>";
                echo "<td>" . number_format($ligne['prix'], 2) . "</td>";
                echo "<td>" . htmlspecialchars($ligne['categorie']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        $result->free();
        $idcom->close();
        ?>
    </div>
</body>
</html>

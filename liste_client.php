<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste Clients - Magasin</title>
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
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="btn">← Accueil</a>
        <a href="client.php" class="btn btn-add">➕ Ajouter Client</a>
        <h2>👥 Liste des Clients</h2>
        
        <?php 
        if (isset($_GET['success'])) echo '<div class="success">Client ajouté avec succès!</div>';
        
        include("connexobjet.php");
        $idcom = connexobjet("magasin", "myparam");
        
        $requete = "SELECT id_client, nom, prenom, age, adresse, ville, mail FROM client ORDER BY nom";
        $result = $idcom->query($requete);
        
        if (!$result) {
            echo "<p>Erreur lors de la lecture des clients.</p>";
        } else {
            $nbclients = $result->num_rows;
            echo "<h4>Il y a $nbclients clients enregistrés</h4>";
            echo "<table>";
            echo "<tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Âge</th><th>Adresse</th><th>Ville</th><th>Email</th></tr>";
            
            while ($ligne = $result->fetch_array(MYSQLI_ASSOC)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($ligne['id_client']) . "</td>";
                echo "<td>" . htmlspecialchars($ligne['nom']) . "</td>";
                echo "<td>" . htmlspecialchars($ligne['prenom']) . "</td>";
                echo "<td>" . $ligne['age'] . "</td>";
                echo "<td>" . htmlspecialchars($ligne['adresse']) . "</td>";
                echo "<td>" . htmlspecialchars($ligne['ville']) . "</td>";
                echo "<td>" . htmlspecialchars($ligne['mail']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        if ($result) $result->free();
        $idcom->close();
        ?>

    </div>
</body>
</html>

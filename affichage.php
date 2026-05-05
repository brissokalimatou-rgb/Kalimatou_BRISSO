  <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des articles</title>
    
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Tous nos articles par catégorie</h2>

<?php
include("connexobjet.php");

$idcom = connexobjet("magasin", "myparam");

$requete = "SELECT * FROM article ORDER BY categorie";

$result = $idcom->query($requete);

if (!$result)
{
    echo "Erreur : impossible de lire les articles.";
}
else
{
    $nbarticles = $result->num_rows;
    echo "<h4>Il y a $nbarticles articles en magasin</h4>";

    echo "<table>";
    echo "<tr>
            <th>ID Article</th>
            <th>Description</th>
            <th>Prix</th>
            <th>Catégorie</th>
          </tr>";

    while ($ligne = $result->fetch_array(MYSQLI_NUM))
    {
        echo "<tr>";
        foreach ($ligne as $valeur)
        {
            echo "<td>$valeur</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
}

$result->free();

$idcom->close();
?>

<br>
<a href="article.php">
        <button type="button">Ajouter</button>
 </a>
 <br>
 <a href="index.php">
    <button type="button">Quitter</button>
 </a>
</body>
</html>

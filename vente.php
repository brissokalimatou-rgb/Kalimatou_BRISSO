<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Effectuer une vente</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        label { display: inline-block; width: 120px; margin-bottom: 10px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 250px; padding: 8px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; }
        input[type="submit"] { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin-left: 125px; }
        input[type="submit"]:hover { background: #218838; }
        .btn { display: inline-block; padding: 10px 15px; background: #333; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="liste_vente.php" class="btn">← Retour à la liste</a>
        <h2>Effectuer une vente</h2>
        
        <form method="POST" action="traitement_vente.php">
            <label>ID Client:</label>
            <input type="number" name="id_client" required><br>
            
            <label>ID Article:</label>
            <input type="number" name="id_article" required><br>
            
            <label>Quantité:</label>
            <input type="number" name="quantite" required min="1"><br>
            
            <label>Prix unitaire (€):</label>
            <input type="number" step="0.01" name="prix_unitaire" required><br>
            
            <input type="submit" value="Ajouter la vente">
        </form>
    </div>
</body>
</html>
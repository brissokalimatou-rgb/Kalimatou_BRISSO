<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Client - Magasin</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        label { display: block; margin: 10px 0 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: #333; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        button:hover { background: #555; }
        .btn-back { background: #666; display: inline-block; padding: 10px 20px; text-decoration: none; color: white; border-radius: 4px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="btn-back">← Retour Accueil</a>
        <h2>👥 Ajouter un Nouveau Client</h2>
        
        <form method="POST" action="traitement_client.php">
            <label for="nom">Nom:</label>
            <input type="text" name="nom" id="nom" required>
            
            <label for="prenom">Prénom:</label>
            <input type="text" name="prenom" id="prenom" required>
            
            <label for="age">Âge:</label>
            <input type="number" name="age" id="age" min="16" max="120" required>
            
            <label for="adresse">Adresse:</label>
            <input type="text" name="adresse" id="adresse" required>
            
            <label for="mail">Email:</label>
            <input type="email" name="mail" id="mail" required>
            
            <label for="ville">Ville:</label>
            <select name="ville" id="ville" required>
                <option value="">-- Choisir une ville --</option>
                <option value="Orléans">Orléans</option>
                <option value="Paris">Paris</option>
                <option value="Lille">Lille</option>
                <option value="Versailles">Versailles</option>
                <option value="Lyon">Lyon</option>
                <option value="Chartres">Chartres</option>
                <option value="Nantes">Nantes</option>
            </select>
            
            <button type="submit">Ajouter Client</button>
        </form>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Vente - Magasin</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: white; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        label { display: block; margin: 10px 0 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: linear-gradient(145deg, #2196F3, #1976D2); color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        button:hover { background: #555; }
        .btn-back { background: #666; display: inline-block; padding: 10px 20px; text-decoration: none; color: white; border-radius: 4px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="btn-back">← Retour Accueil</a>
        <h2>💰 Effectuer une Nouvelle Vente</h2>
        
        <?php
        include("connexobjet.php");
        $idcom = connexobjet("magasin", "myparam");
        
        // Clients dropdown
        $clients = $idcom->query("SELECT id_client, nom, prenom FROM client ORDER BY nom");
        $articles = $idcom->query("SELECT id_article, design, prix FROM article ORDER BY design");
        ?>
        
        <form method="POST" action="traitement_vente.php">
            <label for="id_client">Client:</label>
            <select name="id_client" id="id_client" required>
                <option value="">-- Sélectionner un client --</option>
                <?php while ($client = $clients->fetch_array(MYSQLI_ASSOC)): ?>
                    <option value="<?= $client['id_client'] ?>"><?= htmlspecialchars($client['nom'] . ' ' . $client['prenom']) ?></option>
                <?php endwhile; ?>
            </select>
            
            <label for="id_article">Article:</label>
            <select name="id_article" id="id_article" required onchange="updatePrix()">
                <option value="">-- Sélectionner un article --</option>
                <?php while ($art = $articles->fetch_array(MYSQLI_ASSOC)): ?>
                    <option value="<?= $art['id_article'] ?>" data-prix="<?= $art['prix'] ?>"><?= htmlspecialchars($art['design']) ?> (<?= number_format($art['prix'], 2) ?>€)</option>
                <?php endwhile; ?>
            </select>
            
            <label for="quantite">Quantité:</label>
            <input type="number" name="quantite" id="quantite" min="1" required>
            
            <label for="prix_unit">Prix Unitaire (€):</label>
            <input type="number" name="prix_unit" id="prix_unit" step="0.01" readonly>
            
            <button type="submit">Valider la Vente</button>
        </form>
        
        <?php
        $clients->free();
        $articles->free();
        $idcom->close();
        ?>
        
        <script>
        function updatePrix() {
            const articleSelect = document.getElementById('id_article');
            const prixInput = document.getElementById('prix_unit');
            if (articleSelect.value) {
                const selectedOption = articleSelect.options[articleSelect.selectedIndex];
                prixInput.value = selectedOption.getAttribute('data-prix');
            } else {
                prixInput.value = '';
            }
        }
        </script>
    </div>
</body>
</html>

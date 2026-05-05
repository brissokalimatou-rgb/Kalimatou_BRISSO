<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un article</title>
</head>
<body>
 
<h2>Ajouter un article</h2>
 
<form method="POST" action="traitement1.php">
 
    <label>Code article :</label><br>
    <input type="text" name="idarticle"><br><br>
 
    <label>design :</label><br>
    <input type="text" name="design"><br><br>
 
    <label>Prix :</label><br>
    <input type="number" name="prix" step="0.01"><br><br>
 
    <label>Catégorie :</label><br>
    <select name="categorie"> <br><br>
        <option value="">-- Choisir --</option>
        <option value="photo">Photo</option>
        <option value="vidéo">Vidéo</option>
        <option value="informatique">Informatique</option>
        <option value="divers">Divers</option>
    </select><br><br>
 
    <input type="submit" value="Ajouter">
 
</form>
 
</body>
</html>
 
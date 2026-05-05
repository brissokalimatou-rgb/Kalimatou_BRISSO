<?php
// traitement_vente.php - Fixed to use commande + ligne tables
include("connexobjet.php");

$idcom = connexobjet("magasin", "myparam");

// Récupération des données
$id_client = (int)$_POST["id_client"];
$id_article = (int)$_POST["id_article"];
$quantite = (int)$_POST["quantite"];
$prix_unitaire = (float)($_POST["prix_unitaire"] ?? $_POST["prix_unit"] ?? 0);

// Validation
if (!$id_client || !$id_article || !$quantite || !$prix_unitaire) {
    die("Tous les champs sont obligatoires ! <a href='javascript:history.back()'>Retour</a>");
}

// 1. Insert commande
$stmt = $idcom->prepare("INSERT INTO commande (id_client, date) VALUES (?, NOW())");
$stmt->bind_param("i", $id_client);
if (!$stmt->execute()) {
    die("Erreur commande: " . $stmt->error . " <a href='javascript:history.back()'>Retour</a>");
}
$id_comm = $idcom->insert_id;
$stmt->close();

// 2. Insert ligne
$stmt = $idcom->prepare("INSERT INTO ligne (id_comm, id_article, quantite, prix_unit) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiid", $id_comm, $id_article, $quantite, $prix_unitaire);
if (!$stmt->execute()) {
    // Rollback commande if ligne fails (optional)
$idcom->query("DELETE FROM commande WHERE id_commande = $id_comm");
    die("Erreur ligne: " . $stmt->error . " <a href='javascript:history.back()'>Retour</a>");
}
$stmt->close();

$idcom->close();

// Success
header("Location: liste_vente.php?success=1");
exit();
?>

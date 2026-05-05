<?php
include("connexobjet.php");

$idcom = connexobjet("magasin", "myparam");

$idarticle = $_POST["idarticle"];
$design     = $_POST["design"];
$prix       = $_POST["prix"];
$categorie  = $_POST["categorie"];

$requete = "INSERT INTO article (id_article, design, prix, categorie) 
            VALUES ('$idarticle', '$design', '$prix', '$categorie')";

$result = $idcom->query($requete);

if (!$result)
{
    echo "Erreur :" .$idcom ->error;
}
else
{
    echo "L'article a été ajouté avec succès !";
}

$idcom->close();
?>

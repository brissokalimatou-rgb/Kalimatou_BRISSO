<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $adresse = trim($_POST['adresse'] ?? '');
    $mail = trim($_POST['mail'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    
    // Validation
    if (empty($nom) || empty($prenom) || $age < 16 || empty($adresse) || empty($mail) || empty($ville)) {
        die('Erreur: Tous les champs sont requis.');
    }
    
    include("connexobjet.php");
    $idcom = connexobjet("magasin", "myparam");
    
    // Prepared statement secure INSERT client
    $requete = "INSERT INTO client (nom, prenom, age, adresse, ville, mail) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $idcom->prepare($requete);
    $stmt->bind_param("ssisss", $nom, $prenom, $age, $adresse, $ville, $mail);
    
    if ($stmt->execute()) {
        $stmt->close();
        $idcom->close();
        header('Location: liste_client.php?success=1');
        exit();
    } else {
        echo "Erreur: " . $stmt->error;
    }
    
    $stmt->close();
    $idcom->close();
} else {
    header('Location: client.php');
    exit();
}
?>

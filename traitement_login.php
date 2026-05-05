<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail = trim($_POST['mail'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($mail) || empty($password)) {
        die('Erreur: Email et mot de passe requis.');
    }
    
    include("connexobjet.php");
    $idcom = connexobjet("magasin", "myparam");
    
    // Prepared stmt for security (direct match as existing DB)
    $requete = "SELECT id, nom, prenom FROM user WHERE mail = ? AND password = ?";
    $stmt = $idcom->prepare($requete);
    $stmt->bind_param("ss", $mail, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];
        $stmt->close();
        $idcom->close();
        header('Location: index.php');
        exit();
    } else {
        $stmt->close();
        $idcom->close();
        echo "Identifiants incorrects!<br>";
        echo '<a href="formulaire_accueil.php"><button>Réessayer</button></a>';
    }
} else {
    header('Location: formulaire_accueil.php');
    exit();
}
?>

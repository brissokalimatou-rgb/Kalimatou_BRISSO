<?php session_start(); ?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Magasin - Accueil</title>
    <style>
/* Reset & base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    position: relative;
}

/* Animation de fond */
body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.05"><path fill="white" d="M20,20 L80,20 L80,80 L20,80 Z"/><circle cx="50" cy="50" r="10"/></svg>') repeat;
    pointer-events: none;
    z-index: -1;
}

/* Header amélioré */
header { 
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: white; 
    padding: 15px 40px; 
    display: flex; 
    align-items: center; 
    justify-content: space-between; 
    gap: 20px; 
    flex-wrap: wrap;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    backdrop-filter: blur(10px);
    position: sticky;
    top: 0;
    z-index: 100;
}

header img {
    height: 80px;
    width: auto;
    border-radius: 15px;
    transition: transform 0.3s ease;
    object-fit: cover;
}

header img:hover {
    transform: scale(1.05);
}

header h1 {
    margin: 0;
    font-size: 28px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    letter-spacing: 1px;
    font-weight: 600;
    background: linear-gradient(135deg, #fff 0%, #e0e7ff 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Container principal */
body > div {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    gap: 40px;
    flex-wrap: wrap;
    max-width: 1400px;
    margin: 0 auto;
    width: 100%;
}

/* Boutons group */
.button-group { 
    display: flex; 
    flex-direction: column; 
    gap: 20px; 
    min-width: 300px;
    padding: 40px 30px;
    background: rgba(255,255,255,0.95); 
    border-radius: 30px; 
    box-shadow: 0 30px 60px rgba(0,0,0,0.25);
    backdrop-filter: blur(10px);
    animation: slideInLeft 0.6s ease-out;
}

/* Animations */
@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Boutons principaux */
.main-btn { 
    display: block; 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white; 
    text-decoration: none; 
    padding: 18px 40px; 
    border-radius: 15px; 
    text-align: center; 
    font-size: 18px; 
    font-weight: 600; 
    box-shadow: 0 8px 20px rgba(102,126,234,0.3); 
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
    position: relative;
    letter-spacing: 1px;
    overflow: hidden;
    border: none;
    cursor: pointer;
}

.main-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.main-btn:hover::before {
    left: 100%;
}

.main-btn:hover { 
    transform: translateY(-8px) scale(1.02); 
    box-shadow: 0 15px 35px rgba(102,126,234,0.5);
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

.main-btn:active {
    transform: translateY(-4px) scale(0.98);
}

/* Container info */
.container { 
    max-width: 500px;
    background: rgba(255,255,255,0.95); 
    padding: 40px; 
    border-radius: 30px; 
    box-shadow: 0 30px 60px rgba(0,0,0,0.2); 
    text-align: center;
    backdrop-filter: blur(10px);
    animation: slideInRight 0.6s ease-out;
}

.container h2 { 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white; 
    padding: 25px; 
    border-radius: 20px; 
    margin-bottom: 30px; 
    font-size: 28px;
    font-weight: 600;
    letter-spacing: 1px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.container p { 
    font-size: 18px; 
    line-height: 1.7; 
    color: #555;
    margin-bottom: 20px;
}

/* Responsive */
@media (max-width: 768px) {
    header {
        padding: 15px 20px;
        flex-direction: column;
        text-align: center;
    }
    
    header img {
        height: 60px;
    }
    
    header h1 {
        font-size: 22px;
    }
    
    .button-group {
        min-width: 250px;
        padding: 30px 20px;
    }
    
    .main-btn {
        padding: 15px 30px;
        font-size: 16px;
    }
    
    .container {
        padding: 30px 20px;
    }
    
    .container h2 {
        font-size: 24px;
        padding: 20px;
    }
    
    .container p {
        font-size: 16px;
    }
}

@media (max-width: 480px) {
    .main-btn {
        padding: 12px 25px;
        font-size: 14px;
    }
    
    .button-group {
        gap: 15px;
    }
    
    body > div {
        padding: 20px 15px;
        gap: 30px;
    }
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.main-btn:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.5);
}

::-webkit-scrollbar {
    width: 10px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}    </style>
 </head>
<body>

<header>
    <img src="images/téléchargement.png" alt="Logo Gauche" style="height: 100px; width: auto;">
    <h1 style="margin: 0; font-size: 28px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Bienvenue sur ma plateforme</h1>
    <img src="images/téléchargement (1).jfif" alt="Logo Droite" style="height: 100px; width: auto;">
</header>

    <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 20px;">

        <div class="button-group">
        <a href="voirarticle.php" class="main-btn">Article</a>
       
        <a href="liste_vente.php" class="main-btn">Vente</a>
        <a href="vente.php" class="main-btn">Effectuer Vente</a>
        <a href="liste_client.php" class="main-btn">Liste Client</a>
    </div>
    
    <div class="container">
        <h2>Bienvenue dans la gestion du magasin!</h2>
        <p>Utilisez le menu ci-dessus pour naviguer entre les sections: gestion clients, articles et ventes.</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <script>window.location.href = 'formulaire_accueil.php';</script>
        <?php endif; ?>
    </div>
</body>
</html>

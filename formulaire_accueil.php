<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Magasin</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-container { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); max-width: 400px; width: 90%; }
        h2 { text-align: center; color: #333; margin-bottom: 30px; }
        label { display: block; margin: 15px 0 5px; font-weight: bold; color: #555; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 16px; transition: border-color 0.3s; }
        input[type="text"]:focus, input[type="password"]:focus { outline: none; border-color: #2196F3; }
        input[type="submit"] { width: 100%; background: linear-gradient(145deg, #2196F3, #1976D2); color: white; padding: 14px; border: none; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; transition: transform 0.3s; }
        input[type="submit"]:hover { transform: translateY(-2px); }
        .error { color: #f44336; text-align: center; margin: 10px 0; background: #ffebee; padding: 10px; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>🔐 Connexion</h2>
        <form method="POST" action="traitement_login.php">
            <label for="mail">Email:</label>
            <input type="email" id="mail" name="mail" required>
            
            <label for="password">Mot de passe:</label>
            <input type="password" id="password" name="password" required>
            
            <input type="submit" value="Se connecter">
        </form>
    </div>
</body>
</html>


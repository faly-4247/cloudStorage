<!DOCTYPE html>
<html>
<head>
    <title>CloudStorage - Test</title>
    <style>
        body { font-family: Arial; padding: 50px; }
        .login-box { max-width: 400px; margin: 0 auto; padding: 20px; border: 1px solid #ccc; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        button { background: #007bff; color: white; padding: 10px; border: none; width: 100%; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Connexion Test</h2>
        <form method="POST" action="/login">
            <input type="email" name="email" placeholder="Email" value="admin@test.com">
            <input type="password" name="password" placeholder="Mot de passe" value="password">
            <button type="submit">Se connecter</button>
        </form>
        <p style="color:red; text-align:center;">
            Utiliser: admin@test.com / password
        </p>
    </div>
</body>
</html>
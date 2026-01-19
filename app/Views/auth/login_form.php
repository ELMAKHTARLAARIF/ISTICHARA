<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion – Apex Manager</title>
    <link rel="stylesheet" href="/../ISTICHARA/public/assets/style.css">
</head>

<body class="login-page">
    
    <div class="login-card">
        <h2>Connexion</h2>

        <?php if (isset($_GET['success'])): ?>
            <p style="color:green;font-weight:bold;">
                Compte créé avec succès !
            </p>
        <?php endif; ?>

        <?php if ($message): ?>
            <p class="error-message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="post" action="/ISTICHARA/app/Helpers/login.php">
            <input type="text" name="username" placeholder="Username ou Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">Se connecter</button>
        </form>

        <p style="margin-top:15px;">
            Pas de compte ? <a href="sign_up.php" class="signup-link">Créer un compte</a>
        </p>
    </div>

</body>

</html>
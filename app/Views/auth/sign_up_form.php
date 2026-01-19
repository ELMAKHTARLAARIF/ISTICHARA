
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription – Apex Manager</title>
    <link rel="stylesheet" href="../public/assets/style.css">
</head>

<body class="login-page">

    <div class="login-card">
        <h2>Créer un compte</h2>

        <?php if ($message): ?>
            <p class="error-message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="post" action="/app/Helpers/sign_up.php">
            <input type="text" name="name" placeholder="Nom" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">S'inscrire</button>
        </form>
        <p style="margin-top:15px;">
            Déjà inscrit ? <a href="login.php">Se connecter</a>
        </p>
    </div>

</body>

</html>
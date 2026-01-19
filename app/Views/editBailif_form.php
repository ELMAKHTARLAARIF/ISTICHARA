<?php


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../app/Controllers/CityController.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISTICHARA - Dashboard Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="/../ISTICHARA/public/assets/creation.css">
    <script src="/../ISTICHARA/public/assets/main.js" defer></script>

</head>

<body>
    <?php require_once __DIR__ . '/../../public/assets/Admin_Header.php'; ?>
    <main class="admin-main">
        <form class="pro-form" method="POST" action="../Controllers/ProfessionalController.php">

            <h2 class="form-title">Créer un Professionnel</h2>

            <div class="form-grid">

                <div class="form-group">
                    <label>Type de professionnel</label>
                    <select id="typeToggle" name="type">
                        <option value="bailiff">Huissier</option>
                    </select>
                </div>

                <!-- COMMON FIELDS -->
                <div class="form-group">
                    <label>Nom complet</label>
                    <input type="text" name="full_name" required value="<?= $bailiff["full_name"] ?>">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= $bailiff["email"] ?>" required>
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" value="<?= $bailiff["phone_number"] ?>" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" value="<?= $bailiff["password"] ?>" required>
                </div>

                <div class="form-group">
                    <label>Âge</label>
                    <input type="number" name="age" min="18" value="<?= $bailiff["age"] ?>" required>
                </div>

                <div class="form-group">
                    <label>Sexe</label>
                    <select name="sexe" value="<?= $bailiff["sexe"] ?>" required>
                        <option value="male">Masculin</option>
                        <option value="female">Féminin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Années d'expérience</label>
                    <input type="number" name="annes_experience" value="<?= $bailiff["annes_experience"] ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label>Ville</label>
                    <select name="ville_id" required>
                        <?php foreach ($citys as $city): ?>
                            <option value="<?= htmlspecialchars((int)$city['id'])?>">
                                <?= htmlspecialchars($city['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                        </div>

                <!-- HUISSIER ONLY -->
                <div class="form-group huissier-only">
                    <label>Type d'actes</label>
                    <select name="type_actes" value="<?= $bailiff["type_actes"]?>">
                        <option value="signification">Signification</option>
                        <option value="execution">Exécution</option>
                        <option value="constats">Constats</option>
                    </select>
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Créer le professionnel</button>
            </div>

        </form>
    </main>
    <script>
        const typeToggle = document.getElementById('typeToggle');

        const avocatFields = document.querySelectorAll('.avocat-only');
        const huissierFields = document.querySelectorAll('.huissier-only');

        function toggleFields() {
            const isLawyer = typeToggle.value === 'lawyer';

            avocatFields.forEach(f => f.style.display = isLawyer ? 'flex' : 'none');
            huissierFields.forEach(f => f.style.display = isLawyer ? 'none' : 'flex');
        }

        toggleFields();
        typeToggle.addEventListener('change', toggleFields);
    </script>



</body>

</html>
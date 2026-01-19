<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
die('DASHBOARD VIEW LOADED');

require_once __DIR__ . '/../../app/Controllers/BailifController.php';
require_once __DIR__ ."/../../app/Controllers/LawyerController.php";

// var_dump($total);
// var_dump($AllBailifs);

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISTICHARA - Dashboard Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="/../ISTICHARA/public/assets/style.css">
    <script src="/../ISTICHARA/public/assets/main.js" defer></script>

</head>

<body>
    <?php require_once __DIR__ . '/../../public/assets/Admin_Header.php'; ?>

    <div class="main">
        <h1>Dashboard Admin</h1>
        <div class="widgets">
            <div class="widget">
                <h3>Total Avocats</h3>
                <p><?= $totalLawyers ?></p>
            </div>
            <div class="widget">
                <h3>Total Huissiers</h3>
                <p><?= $totalBailif ?></p>
            </div>
            <div class="widget">
                <h3>Top Avocat</h3>
                <p><?= $TopLawyer["full_name"] ?> With <?= $TopLawyer["annes_experience"] ?> Years Experience </p>
            </div>
        </div>

        <div class="table-container">
            <h3>Liste des Professionnels</h3>

            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Ville</th>
                        <th>Sexe</th>
                        <th>Expérience</th>
                        <th>Détail</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- LAWYERS -->
                    <?php foreach ($Lawyers as $lawyer): ?>
                        <tr>
                            <td><?= htmlspecialchars($lawyer['full_name']) ?></td>
                            <td>Avocat</td>
                            <td><?= htmlspecialchars($lawyer['ville']) ?></td>
                            <td><?= htmlspecialchars($lawyer['sexe']) ?></td>
                            <td><?= (int)$lawyer['annes_experience'] ?> ans</td>
                            <td>
                                <?= htmlspecialchars($lawyer['specialite']) ?> |
                                <?= $lawyer['consult_en_ligne'] === 'yes' ? 'En ligne' : 'Présentiel' ?>
                            </td>
                            <td>
                                <a href="../Controllers/LawyerController.php?action=edit&id=<?= $lawyer['id'] ?>">
                                    <button>Modifier</button>
                                </a>
                                <a href="../Controllers/LawyerController.php?action=delete&id=<?= $lawyer['id'] ?>">
                                    <button>Supprimer</button>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>


                    <!-- BAILIFFS -->
                    <?php foreach ($Bailiffs as $bailiff): ?>
                        <tr>
                            <td><?= htmlspecialchars($bailiff['full_name']) ?></td>
                            <td>Huissier</td>
                            <td><?= htmlspecialchars($bailiff['ville']) ?></td>
                            <td><?= htmlspecialchars($bailiff['sexe']) ?></td>
                            <td><?= (int)$bailiff['annes_experience'] ?> ans</td>
                            <td>
                                <?= htmlspecialchars($bailiff['type_actes']) ?>
                            </td>
                            <td>
                                <a href="../Controllers/BailifController.php?action=edit&id=<?= $bailiff['id'] ?>"><button>Modifier</button></a>
                                <a href="../Controllers/BailifController.php?action=delete&id=<?= $bailiff['id'] ?>"><button>Supprimer</button></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($Lawyers) && empty($Bailiffs)): ?>
                        <tr>
                            <td colspan="7" style="text-align:center;">
                                Aucun professionnel trouvé
                            </td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>



        <!-- Graphiques (Chart.js) -->
        <canvas id="professionChart" width="400" height="200"></canvas>
    </div>

    <!-- Chart.js CDN -->


</body>

</html>
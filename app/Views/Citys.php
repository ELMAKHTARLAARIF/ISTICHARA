<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../../app/Controllers/CityController.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/../ISTICHARA/public/assets/style.css">
    <!-- <script src="/../ISTICHARA/public/assets/main.js" defer></script> -->
</head>
<body>
    
    <?php
     require_once __DIR__ . '/../../public/assets/Admin_Header.php'; ?>

<div class="city-cards-container">

<?php
foreach ($citys as $city):

?>
  <div class="city-card">
    <h3><?= htmlspecialchars($city['name']) ?></h3>
    <p><strong>Région:</strong> <?= htmlspecialchars($city['region']) ?></p>
    <p><strong>Code postal:</strong> <?= htmlspecialchars($city['code_postale']) ?></p>
  </div>
<?php
endforeach;
?>

  <!-- Add more cards as needed -->
</div>

</body>
</html>
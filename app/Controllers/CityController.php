<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Helpers\Database;
use App\Repositories\CityR;

$pdo = Database::getInstance()->getConnection();
    $citys = CityR::getAllCities($pdo);
    // include_once __DIR__ . '/../../app/Views/Creation_form.php';
    // require_once __DIR__ . '/../../app/Views/Citys.php';

?>
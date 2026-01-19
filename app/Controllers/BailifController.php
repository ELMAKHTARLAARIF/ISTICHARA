<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Helpers\Database;
use App\Repositories\BailiffR;

$pdo = Database::getInstance()->getConnection();
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    BailiffR::deleteBailiff($pdo, $id);
    header("Location: /");
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $bailiff = BailiffR::getBailiffById($pdo, $id); 
    include __DIR__ . '/../Views/editBailif_form.php';
    exit;
}

$totalBailif = BailiffR::getTotalBailifs($pdo);
$Bailiffs = BailiffR::getAllBailiffs($pdo);

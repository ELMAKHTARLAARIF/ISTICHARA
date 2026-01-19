<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Helpers\Database;

use App\Repositories\LawyerR;

$pdo = Database::getInstance()->getConnection();

$pdo = Database::getInstance()->getConnection();
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    LawyerR::deleteAvocate($pdo, $id);
    header("Location: /"); // routes to public/index.php
    exit;
}
$totalLawyers = LawyerR::getTotalLawyer($pdo);
$Lawyers = LawyerR::getAllLawyers($pdo);
$TopLawyer = LawyerR::getTopLawyer($pdo);

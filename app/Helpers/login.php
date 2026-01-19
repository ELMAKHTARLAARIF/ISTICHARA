<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require __DIR__ . '/../../vendor/autoload.php'; // adjust path to vendor/autoload.php

use App\Helpers\Database;
session_start();
$pdo = Database::getInstance()->getConnection();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare(
        "SELECT * FROM user WHERE  email = ?"
    );
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {

        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
        ];


        if ($user['role'] === 'admin') {
            header("Location: ../Views/Dashboard_Admin.php");
        } elseif ($user['role'] === 'user') {
            header("Location: ../Views/Dashboard_Admin.php");
        } else {
            header("Location: ../Views/Dashboard_Admin.php");
        }
        exit;
    } else {
        $message = "Identifiants incorrects.";
    }
}
?>

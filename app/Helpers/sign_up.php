

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
use App\Helpers\Database;
$pdo = Database::getInstance()->getConnection();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $name = trim($_POST['name']);

    if (strlen($password) < 6) {
        $message = "Mot de passe minimum 6 caractères.";
    } else {

        $stmt = $pdo->prepare(
            "SELECT id FROM user WHERE email = ?"
        );
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $message = "Utilisateur ou email déjà existant.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO user (username, email, password_hash)
            VALUES (?, ?, ?)"
            );
            $stmt->execute([$name, $email, $hash]);

            header("Location: login.php?success=1");
            exit;
        }
    }
}
?>

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require __DIR__ . '/../../vendor/autoload.php';

use App\Helpers\Database;
use App\Models\Bailiff;
use App\Models\Lawyer;
use App\Repositories\BailiffR;
use App\Repositories\LawyerR;


if (isset($_POST) && $_SERVER['REQUEST_METHOD'] == "POST") {
    $isCreated = false;
    $type = trim($_POST['type']);
    $name = trim($_POST['full_name']);
    $phoneNumber = $_POST['telephone'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $ville_id = (int)$_POST['ville_id'];
    $anees_experience = $_POST['annes_experience'];
    $sexe = $_POST['sexe'];
    $specialite = $_POST['specialite'];
    $consult_en_ligne = $_POST['consult_en_ligne'];
    $password = $_POST['password'];
    $type_actes = $_POST['type_actes'];
    $pdo = Database::getInstance()->getConnection();
    if ($type == "lawyer") {
        $Lawyer = new Lawyer(
            $name,
            $email,
            $age,
            $phoneNumber,
            $password,
            $sexe,
            $anees_experience,
            $ville_id,
            $specialite,
            $consult_en_ligne,
        );
        $create_lawyer = LawyerR::createLawyer($pdo, $Lawyer);
        if ($create_lawyer)
            $isCreated = true;
    } elseif ($type == "bailiff") {
        $Bailiff = new Bailiff(
            $name,
            $email,
            $age,
            $phoneNumber,
            $password,
            $sexe,
            (int)$anees_experience,
            $ville_id,
            $type_actes,
        );
        $create_bailiff = BailiffR::createBailiff($pdo, $Bailiff);
        if ($create_bailiff)
            $isCreated = true;
    }
    if ($isCreated) {
        header("Location : /../Views/Creation_form.php");
        exit;
    } else {
        $php_errormsg = "Feiled create that person";
        header("Location : /../Views/Creation_form.php?errormsg = <?= $php_errormsg ?>");
    };
}

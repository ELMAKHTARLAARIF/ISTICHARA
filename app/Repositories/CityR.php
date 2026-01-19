<?php
namespace App\Repositories;

class CityR
{

    public static function getAllCities($pdo)
    {
        $stmt = $pdo->prepare("SELECT * FROM villes");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
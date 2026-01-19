<?php

namespace App\Repositories;

use App\Models\Bailiff;
use PDO;

class BailiffR
{

    public static function createBailiff($pdo, Bailiff $Bailiff)
    {
        $stmt = $pdo->prepare("INSERT INTO huissiers (full_name,password,age,annes_experience,sexe,email,phone_number,type_actes,ville_id) Values(?,?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $Bailiff->getName(),
            $Bailiff->getPassword(),
            $Bailiff->getAge(),
            $Bailiff->getExperience(),
            $Bailiff->getSexe(),
            $Bailiff->getEmail(),
            $Bailiff->getPhoneNumber(),
            $Bailiff->getTypeActes(),
            $Bailiff->getCity_id(),
        ]);
    }

    public static function getAllBailiffs($pdo)
    {
        $stmt = $pdo->prepare("SELECT huissiers.id, huissiers.full_name, huissiers.age, huissiers.annes_experience, huissiers.sexe, huissiers.email, huissiers.phone_number, huissiers.type_actes, villes.name AS ville
         FROM huissiers 
         JOIN villes ON huissiers.ville_id = villes.id");
        $stmt->execute();
       return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function deleteBailiff($pdo, $Bailiff_id)
    {
        $stmt = $pdo->prepare("DELETE FROM huissiers WHERE id = ?");
        $stmt->execute([
            $Bailiff_id
        ]);
    }

    public static function updateBailiff($pdo, $bailiff)
    {
        $stmt = $pdo->prepare("UPDATE huissiers SET full_name = ? , email = ? , age = ? ,
          sexe = ? , annes_experience =? , type_actes =? ");
        $stmt->execute([
            $bailiff->getName(),
            $bailiff->getEmail(),
            $bailiff->getCity(),
            $bailiff->getCity(),
            $bailiff->getExperience(),
            $bailiff->getDomain(),
            $bailiff->getConsultOnline(),
        ]);
    }
    public static function getTotalBailifs($pdo)
    {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM huissiers");
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
    public static function getBailiffById($pdo, $bailiff_id)
    {
        $stmt = $pdo->prepare("SELECT * FROM huissiers WHERE id = ?");
        $stmt->execute([$bailiff_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

<?php

namespace App\Repositories;

use App\Models\Lawyer;
use App\Models\Professional;
use PDO;

class LawyerR extends Professional
{

    public static function createLawyer($pdo, Lawyer $lawyer)
    {
        $stmt = $pdo->prepare("INSERT INTO avocats (full_name,email,age,sexe,password,phone_number,annes_experience,ville_id,specialite,consult_en_ligne) Values(?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $lawyer->getName(),
            $lawyer->getEmail(),
            $lawyer->getAge(),
            $lawyer->getSexe(),
            $lawyer->getPassword(),
            $lawyer->getPhoneNumber(),
            $lawyer->getExperience(),
            $lawyer->getCity_id(),
            $lawyer->getSpecialite(),
            $lawyer->getConsultEnLigne(),

        ]);
    }

    public static function getAllLawyers($pdo)
    {
        $stmt = $pdo->prepare("
        SELECT 
            avocats.id,
            avocats.full_name,
            avocats.email,
            avocats.age,
            avocats.sexe,
            avocats.annes_experience,
            avocats.specialite,
            avocats.consult_en_ligne,
            villes.name AS ville
        FROM avocats
        JOIN villes ON villes.id = avocats.ville_id
    ");

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function deleteAvocate($pdo, $Avocat_id)
    {
        $stmt = $pdo->prepare("DELETE FROM avocats WHERE id = ?");
        $stmt->execute([
            $Avocat_id
        ]);
    }

    public function updateAvocat($pdo, $lawyer)
    {
        $stmt = $pdo->prepare("UPDATE avocats SET full_name = ?, email = ? , age = ? ,
          sexe = ? , annes_experience =? , specialite =? , consult_en_ligne =?, city_id =? ");
        $stmt->execute([
            $lawyer->getName(),
            $lawyer->getEmail(),
            $lawyer->getAge(),
            $lawyer->getSexe(),
            $lawyer->getCity_id(),
            $lawyer->getExperience(),
            $lawyer->getSpecialite(),
            $lawyer->getConsultEnLigne(),
        ]);
    }
    public static function getTotalLawyer($pdo)
    {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM avocats");
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
    public function getLawyerById($pdo, $lawyer_id)
    {
        $stmt = $pdo->prepare("SELECT * FROM avocats WHERE id = ?");
        $stmt->execute([$lawyer_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public static function getTopLawyer($pdo)
    {
        $stmt = $pdo->prepare("
        SELECT full_name, annes_experience
        FROM avocats
        ORDER BY annes_experience DESC
        LIMIT 1
    ");
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

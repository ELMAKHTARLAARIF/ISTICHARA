<?php
namespace App\Models;
use App\Models\Professional;

class Lawyer extends Professional
{

    private string $consult_en_ligne;
    private string $specialite;

    public function __construct(string $name, string $email, int $age, string $phoneNumber, string $password, string $sexe,int $annes_experience,int $city_id,
      string $specialite, string $consult_en_ligne, )
    {

        $this->consult_en_ligne = $consult_en_ligne;
        $this->specialite = $specialite;


        parent::__construct($name, $email, $city_id,$password, $age,  $sexe,$phoneNumber, $annes_experience);
    }
    // public function getName()
    // {
    //     return parent::getName();
    // }
    // public function getEmail()
    // {
    //     return parent::getEmail();
    // }
    // public function getAge(){
    //     return parent::getAge();
    // }
    // public function getSexe(){
    //     return parent::getSexe();
    // }
    // public function getCity_id(){
    //     return parent::getCity_id();
    // }
    // public function getExperience(){
    //     return parent::getExperience();
    // }
    public function getSpecialite(){
        return $this->specialite;
    }
    public function getConsultEnLigne(){
        return $this->consult_en_ligne;
    }
    // public function getPhoneNumber(){
    //     return parent::getPhoneNumber();
    // }   
}

<?php
namespace App\Models;
class Professional{
    private string $name;
    private string $email;
    private int $age;
    private string $sexe;
    private string $phoneNumber;
    private int $annes_experience;
    private int $ville_id;
    private string $password;
    

    public function __construct(string $name,string $email,int $age,string $phoneNumber,string $password,  string $sexe , int $annes_experience,int $ville_id)
    {
        $this->name = $name;
        $this->ville_id = $ville_id;
        $this->email = $email;
        $this->password = $password;
        $this->age = $age;
        $this->sexe = $sexe;
        $this->phoneNumber = $phoneNumber;
        $this->annes_experience = $annes_experience;
    }
    public function getName()
    {
        return $this->name;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getCity_id(){
        return $this->ville_id;
    }
    public function getPassword(){
        return $this->password;
    } 
    public function getAge(){
        return $this->age;  
    }
    public function getSexe(){
        return $this->sexe;
    }
    public function getPhoneNumber(){
        return $this->phoneNumber;
    }
    public function getExperience(){
        return $this->annes_experience;
    }

}
?>     
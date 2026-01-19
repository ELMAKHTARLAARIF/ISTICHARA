<?php
namespace App\Models;

class City
{
    private int $id;
    private string $name;
    private string $region;
    private string $code_postal;

    public function __construct($id, $name, $region, $code_postal)
    {
        $this->id = $id;
        $this->name = $name;
        $this->region = $region;
        $this->code_postal = $code_postal;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }
    public function getRegion()
    {
        return $this->region;
    }
    public function getCodePostal()
    {
        return $this->code_postal;
    }
}

?>
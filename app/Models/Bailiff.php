<?php

namespace App\Models;

use App\Models\Professional;

class Bailiff extends Professional
{

    private string $type_actes;

    public function __construct(
        string $name,
        string $email,
        int $age,
        string $phoneNumber,
        string $password,
        string $sexe,
        int $annes_experience,
        int $ville_id,
        string $type_actes,
    ) {
        $this->type_actes = $type_actes;
        parent::__construct(
            $name,
            $email,
            $age,
            $phoneNumber,
            $password,
            $sexe,
            $annes_experience,
            $ville_id,
            $type_actes,
        );
    }

    public function getTypeActes()
    {
        return $this->type_actes;
    }
}

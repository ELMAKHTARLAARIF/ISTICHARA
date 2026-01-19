<?php

namespace App\Helpers;

use PDO;

class Database
{
    private ?PDO $pdo;
    private static ?Database $instance = null;

    private function __construct()
    {
        $this->pdo = new PDO(
            'mysql:host=localhost;dbname=IsticharaDb;charset=utf8',
            "root",
            "laarif+osb2002",
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    public static function getInstance(): Database
    {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}

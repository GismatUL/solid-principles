<?php

namespace App\Dip\Bad;

class MySQLDatabase
{
    public function connect(): void
    {
        // Connect to MySQL.
    }
}

class PasswordService
{
    private MySQLDatabase $database;

    public function __construct()
    {
        $this->database = new MySQLDatabase();
    }

    public function savePassword(string $password): void
    {
        $this->database->connect();
        // Save password.
    }
}

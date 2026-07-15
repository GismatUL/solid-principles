<?php

namespace App\Dip\Good;

interface Database
{
    public function connect(): void;
}

class MySQLDatabase implements Database
{
    public function connect(): void
    {
        // Connect to MySQL.
    }
}

class PasswordService
{
    private Database $database;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function savePassword(string $password): void
    {
        $this->database->connect();
        // Save password.
    }
}

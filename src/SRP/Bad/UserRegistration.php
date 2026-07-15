<?php

namespace App\Srp\Bad;

class UserRegistration
{
    public function register(array $data): void
    {
        $this->validate($data);
        $this->saveToDatabase($data);
        $this->sendWelcomeEmail($data['email'] ?? '');
        $this->generateReport($data);
    }

    private function validate(array $data): void
    {
        if (empty($data['email'])) {
            throw new \InvalidArgumentException('Email is required.');
        }
    }

    private function saveToDatabase(array $data): void
    {
        // Persist user to the database.
    }

    private function sendWelcomeEmail(string $email): void
    {
        // Send welcome message.
    }

    private function generateReport(array $data): void
    {
        // Generate report for analytics.
    }
}

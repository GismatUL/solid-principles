<?php

namespace App\Lsp\Bad;

class Bird
{
    public function fly(): void
    {
        // Bird flies.
    }
}

class Penguin extends Bird
{
    public function fly(): void
    {
        throw new \RuntimeException('Penguins cannot fly.');
    }
}

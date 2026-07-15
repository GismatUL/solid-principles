<?php

namespace App\Lsp\Good;

interface Bird
{
    public function move(): void;
}

class Sparrow implements Bird
{
    public function move(): void
    {
        // Sparrow flies.
    }
}

class Penguin implements Bird
{
    public function move(): void
    {
        // Penguin swims.
    }
}

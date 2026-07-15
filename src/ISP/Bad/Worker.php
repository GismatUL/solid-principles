<?php

namespace App\Isp\Bad;

interface Worker
{
    public function work(): void;
    public function eat(): void;
    public function sleep(): void;
}

class HumanWorker implements Worker
{
    public function work(): void {}
    public function eat(): void {}
    public function sleep(): void {}
}

class RobotWorker implements Worker
{
    public function work(): void {}
    public function eat(): void {}
    public function sleep(): void {}
}

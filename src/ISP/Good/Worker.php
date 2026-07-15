<?php

namespace App\Isp\Good;

interface Workable
{
    public function work(): void;
}

interface Eatable
{
    public function eat(): void;
}

interface Sleepable
{
    public function sleep(): void;
}

class HumanWorker implements Workable, Eatable, Sleepable
{
    public function work(): void {}
    public function eat(): void {}
    public function sleep(): void {}
}

class RobotWorker implements Workable
{
    public function work(): void {}
}

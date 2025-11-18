<?php
declare(strict_types=1);

namespace App\Domain\Policies;

use App\Domain\TollPolicy;

final class BusPolicy implements TollPolicy
{
    public function calculate(float $baseRate, int $axles): float
    {
        $extra = max(0, $axles - 2) * 0.75;
        return $baseRate + 2.50 + $extra; // taxa fixa + extra por eixo
    }
}

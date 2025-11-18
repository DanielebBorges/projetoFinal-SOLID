<?php
declare(strict_types=1);

namespace App\Domain\Policies;

use App\Domain\TollPolicy;

final class MotorcyclePolicy implements TollPolicy
{
    public function calculate(float $baseRate, int $axles): float
    {
        return $baseRate * 0.5; // 50% desconto, eixos irrelevantes
    }
}

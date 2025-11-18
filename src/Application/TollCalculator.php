<?php

namespace Application;

use Domain\Policies\PricingPolicy;

class TollCalculator
{
    public function calculate(string $entry, string $exit, string $type): float
    {
        $inicio = strtotime($entry);
        $fim    = strtotime($exit);

        // horas arredondadas para cima
        $horas = ceil(($fim - $inicio) / 3600);

        $tarifa = PricingPolicy::priceByVehicleType($type);

        return $horas * $tarifa;
    }
}




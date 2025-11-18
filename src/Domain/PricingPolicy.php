<?php

namespace App\Domain;

class PricingPolicy implements TollPolicy
{
    private $prices = [
        "carro" => 5,
        "moto" => 3,
        "caminhao" => 10
    ];

    public function calcularValor($entryAt, $exitAt, $vehicleType)
    {
        $entrada = new \DateTime($entryAt);
        $saida = new \DateTime($exitAt);

        $diff = $entrada->diff($saida);
        $horas = ($diff->days * 24) + $diff->h + ($diff->i > 0 ? 1 : 0);

        return $horas * $this->prices[$vehicleType];
    }
}

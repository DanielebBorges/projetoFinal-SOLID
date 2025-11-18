<?php
declare(strict_types=1);

namespace App\Domain;

final class TollCalculator
{
    private array $policies;

    public function __construct(array $policies)
    {
        $this->policies = $policies;
    }

    public function calculate(string $entry, string $exit, string $type, int $axles = 2): float
    {
        $typeMap = [
            'car' => 'carro',
            'truck' => 'caminhao',
            'bus' => 'onibus',
            'carro' => 'carro',
            'caminhao' => 'caminhao',
            'onibus' => 'onibus',
            'moto' => 'moto'
        ];

        $typeKey = $typeMap[strtolower($type)] ?? null;

        if (!$typeKey || !isset($this->policies[$typeKey])) {
            throw new \Exception("Tipo de veículo inválido: $type");
        }

        $entryDt = new \DateTimeImmutable($entry);
        $exitDt = new \DateTimeImmutable($exit);

        $hours = (int) ceil(($exitDt->getTimestamp() - $entryDt->getTimestamp()) / 3600);

        $baseRate = match($typeKey) {
            'carro' => 5.0,
            'moto' => 3.0,
            'caminhao' => 10.0,
            'onibus' => 7.0,
            default => 0.0
        };

        return $this->policies[$typeKey]->calculate($baseRate, $axles) * $hours;
    }
}

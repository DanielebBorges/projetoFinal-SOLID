<?php
declare(strict_types=1);

namespace App\Application;

use App\Domain\TollCalculator;
use App\Infra\SqlitePassageRepository;

final class PassageService
{
    private TollCalculator $calculator;
    private SqlitePassageRepository $repo;

    public function __construct(TollCalculator $calculator, SqlitePassageRepository $repo)
    {
        $this->calculator = $calculator;
        $this->repo = $repo;
    }

    public function create(string $plate, string $vehicleType, string $entryAt, string $exitAt, int $axles = 2)
    {
        $amount = $this->calculator->calculate($entryAt, $exitAt, $vehicleType, $axles);

        $passage = new \App\Domain\Passage(
            id: null,
            plate: $plate,
            vehicleType: $vehicleType,
            entryAt: $entryAt,
            exitAt: $exitAt,
            amount: $amount
        );

        return $this->repo->create($passage);
    }
}

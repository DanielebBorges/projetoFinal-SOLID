<?php
declare(strict_types=1);

namespace App\Application;

use App\Domain\PassageRepository;

final class ReportService
{
    private PassageRepository $repo;

    public function __construct(PassageRepository $repo)
    {
        $this->repo = $repo;
    }

    public function gerar(): array
    {
        $passagens = $this->repo->all();
        $resultado = [];

        foreach ($passagens as $p) {
            $tipo = strtolower($p->vehicleType());
            $amount = $p->amount();

            if (!isset($resultado[$tipo])) {
                $resultado[$tipo] = ['qtd' => 0, 'total' => 0];
            }

            $resultado[$tipo]['qtd']++;
            $resultado[$tipo]['total'] += $amount;
        }

        return $resultado;
    }
}

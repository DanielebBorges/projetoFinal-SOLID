<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Domain\Policies\CarPolicy;
use App\Domain\Policies\MotorcyclePolicy;
use App\Domain\Policies\TruckPolicy;
use App\Domain\Policies\BusPolicy;
use App\Domain\TollCalculator;
use App\Infra\SqlitePassageRepository;
use App\Application\PassageService;
use App\Application\ReportService;

$pdo = new PDO("sqlite:" . __DIR__ . "/../storage/database.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$repo = new SqlitePassageRepository($pdo);

$policies = [
    'carro' => new CarPolicy(),
    'moto' => new MotorcyclePolicy(),
    'caminhao' => new TruckPolicy(),
    'onibus' => new BusPolicy()
];

$calculator = new TollCalculator($policies);

$passageService = new PassageService($calculator, $repo);
$reportService = new ReportService($repo);

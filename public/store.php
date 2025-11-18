<?php
require_once __DIR__ . '/_bootstrap.php';

$placa = $_POST['plate'] ?? '';
$tipo = $_POST['vehicle_type'] ?? '';
$entrada = $_POST['entry_at'] ?? '';
$saida = $_POST['exit_at'] ?? '';

if ($placa && $tipo && $entrada && $saida) {
    $passageService->create($placa, $tipo, $entrada, $saida, 0);
}

header('Location: index.php');
exit;

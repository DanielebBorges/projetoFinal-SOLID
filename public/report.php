<?php
require __DIR__ . '/_bootstrap.php';

use App\Application\ReportService;

$service = new ReportService($repo);
$dados = $service->gerar();

function traduzTipo($tipo) {
    return [
        'car' => 'Carro',
        'motorcycle' => 'Moto',
        'truck' => 'Caminhão',
        'bus' => 'Ônibus'
    ][$tipo] ?? $tipo;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Relatório</title>
</head>
<body>

<h1>Relatório de Veículos</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>Tipo</th>
        <th>Quantidade</th>
        <th>Faturamento (R$)</th>
    </tr>

    <?php foreach ($dados as $tipo => $info): ?>
        <tr>
            <td><?= traduzTipo($tipo) ?></td>
            <td><?= $info["qtd"] ?></td>
            <td><?= number_format($info["total"], 2, ',', '.') ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

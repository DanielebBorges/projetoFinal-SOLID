<?php
require_once __DIR__ . '/_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $placa = $_POST['plate'] ?? '';
    $tipo = $_POST['vehicle_type'] ?? '';
    $entrada = $_POST['entry_at'] ?? '';
    $saida = $_POST['exit_at'] ?? '';

    if ($placa && $tipo && $entrada && $saida) {
        $passageService->create($placa, $tipo, $entrada, $saida, 0);
    }
}

$relatorio = $reportService->gerar();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Controle de Passagens</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center p-6">
    <h1 class="text-3xl font-bold mb-6">Controle de Passagens</h1>

    <form method="post" class="bg-white shadow-md rounded-lg p-6 w-full max-w-md mb-8">
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-1">Placa</label>
            <input type="text" name="plate" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-1">Tipo</label>
            <select name="vehicle_type" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="carro">Carro</option>
                <option value="moto">Moto</option>
                <option value="caminhao">Caminhão</option>
                <option value="onibus">Ônibus</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-1">Entrada</label>
            <input type="datetime-local" name="entry_at" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-1">Saída</label>
            <input type="datetime-local" name="exit_at" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <button type="submit" class="bg-blue-500 text-white font-semibold px-4 py-2 rounded hover:bg-blue-600 transition">Adicionar Passagem</button>
    </form>

    <h2 class="text-2xl font-bold mb-4">Relatório de Faturamento</h2>
    <div class="overflow-x-auto w-full max-w-3xl">
        <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
            <thead class="bg-blue-500 text-white">
                <tr>
                    <th class="py-3 px-4 text-left">Tipo</th>
                    <th class="py-3 px-4 text-left">Quantidade</th>
                    <th class="py-3 px-4 text-left">Faturamento</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($relatorio as $tipo => $data): ?>
                <tr class="border-b last:border-b-0">
                    <td class="py-2 px-4"><?= ucfirst($tipo) ?></td>
                    <td class="py-2 px-4"><?= $data['qtd'] ?></td>
                    <td class="py-2 px-4">R$ <?= number_format($data['total'], 2, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

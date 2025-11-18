<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Veículo</title>
</head>
<body>

<h1>Cadastrar Entrada e Saída</h1>

<form action="store.php" method="POST">

    <label>Placa:</label><br>
    <input type="text" name="plate" required><br><br>

    <label>Tipo:</label><br>
    <select name="vehicle_type" required>
        <option value="car">Carro</option>
        <option value="motorcycle">Moto</option>
        <option value="truck">Caminhão</option>
        <option value="bus">Ônibus</option>
    </select>
    <br><br>

    <label>Entrada:</label><br>
    <input type="datetime-local" name="entry_at" required><br><br>

    <label>Saída:</label><br>
    <input type="datetime-local" name="exit_at" required><br><br>

    <button type="submit">Salvar</button>
</form>

<br>
<a href="index.php">Voltar</a>

</body>
</html>

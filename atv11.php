<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de IMC</title>
</head>
<body>

    <h2>Calculadora de IMC</h2>
    <form method="post" action="">
        <label>Peso (kg):</label>
        <input type="number" step="0.01" name="peso" required><br><br>

        <label>Altura (m):</label>
        <input type="number" step="0.01" name="altura" required><br><br>

        <button type="submit" name="calcular">Calcular IMC</button>
    </form>

    <?php
    if (isset($_POST['calcular'])) {
        $peso = (float) $_POST['peso'];
        $altura = (float) $_POST['altura'];

        if ($altura > 0) {
            $imc = $peso / ($altura * $altura);
            echo "<h3>Seu IMC é: " . round($imc, 2) . "</h3>";
        } else {
            echo "<h3>Altura inválida</h3>";
        }
    }
    ?>

</body>
</html>
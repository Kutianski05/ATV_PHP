<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora</title>
</head>
<body>

    <h2>Calculadora</h2>
    <form method="post" action="">
        <label>Número 1:</label>
        <input type="number" name="numero1" required><br><br>

        <label>Número 2:</label>
        <input type="number" name="numero2" required><br><br>

        <label>Operação:</label>
        <select name="operacao">
            <option value="+">Somar</option>
            <option value="-">Subtrair</option>
            <option value="*">Multiplicar</option>
            <option value="/">Dividir</option>
        </select><br><br>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_POST) {
        $numero1 = $_POST['numero1'];
        $numero2 = $_POST['numero2'];
        $operacao = $_POST['operacao'];

        if ($operacao == "+") {
            $resultado = $numero1 + $numero2;
        } elseif ($operacao == "-") {
            $resultado = $numero1 - $numero2;
        } elseif ($operacao == "*") {
            $resultado = $numero1 * $numero2;
        } elseif ($operacao == "/") {
            $resultado = $numero1 / $numero2;
        }

        echo "<h3>Resultado: $resultado</h3>";
    }
    ?>

</body>
</html>
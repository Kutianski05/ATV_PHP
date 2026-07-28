<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
</head>
<body>

    <h2>Formulário de Cadastro</h2>
    <form method="post" action="">
        <label>Nome:</label>
        <input type="text" name="nome"><br><br>

        <label>Email:</label>
        <input type="text" name="email"><br><br>

        <label>Telefone:</label>
        <input type="text" name="telefone"><br><br>

        <label>Data de Nascimento:</label>
        <input type="date" name="nascimento"><br><br>

        <label>Cidade:</label>
        <input type="text" name="cidade"><br><br>

        <label>Estado:</label>
        <input type="text" name="estado"><br><br>

        <label>Sexo:</label>
        <select name="sexo">
            <option value="Masculino">Masculino</option>
            <option value="Feminino">Feminino</option>
            <option value="Outro">Outro</option>
        </select><br><br>

        <label>Curso:</label>
        <input type="text" name="curso"><br><br>

        <label>Observações:</label><br>
        <textarea name="observacoes"></textarea><br><br>

        <button type="submit">Enviar</button>
    </form>

    <?php
    if ($_POST) {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $telefone = $_POST['telefone'];
        $nascimento = $_POST['nascimento'];
        $cidade = $_POST['cidade'];
        $estado = $_POST['estado'];
        $sexo = $_POST['sexo'];
        $curso = $_POST['curso'];
        $observacoes = $_POST['observacoes'];
        ?>

        <h3>Cartão de Cadastro</h3>
        <p>Nome: <?php echo $nome; ?></p>
        <p>Email: <?php echo $email; ?></p>
        <p>Telefone: <?php echo $telefone; ?></p>
        <p>Data de Nascimento: <?php echo $nascimento; ?></p>
        <p>Cidade: <?php echo $cidade; ?></p>
        <p>Estado: <?php echo $estado; ?></p>
        <p>Sexo: <?php echo $sexo; ?></p>
        <p>Curso: <?php echo $curso; ?></p>
        <p>Observações: <?php echo $observacoes; ?></p>

        <?php
    }
    ?>

</body>
</html>
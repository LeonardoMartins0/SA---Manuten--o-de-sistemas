<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');

    // verifica se os campos foram preenchidos
    if ($nome === '' || $cpf === '') {
        $erro = "Nome e CPF são obrigatórios.";
    } else {
        // usa comando preparado para evitar problemas no banco
        $stmt = mysqli_prepare($conn, "INSERT INTO clientes (nome, cpf) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $nome, $cpf);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cadastrar Cliente</title>
</head>
<body>
  <h1>Cadastrar Cliente</h1>
  <?php if (!empty($erro)) echo '<p style="color:red;">' . htmlspecialchars($erro) . '</p>'; ?>
  <form method="post">
    <label>Nome:<br><input type="text" name="nome" value="<?php echo htmlspecialchars($_POST['nome'] ?? ''); ?>"></label><br><br>
    <label>CPF:<br><input type="text" name="cpf" value="<?php echo htmlspecialchars($_POST['cpf'] ?? ''); ?>"></label><br><br>
    <button type="submit">Salvar</button>
  </form>
  <p><a href="index.php">Voltar</a></p>
</body>
</html>

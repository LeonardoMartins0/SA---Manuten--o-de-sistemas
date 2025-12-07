<?php
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    die('ID não informado');
}

$id = intval($_GET['id']);

// busca o cliente pelo id
$stmt = mysqli_prepare($conn, "SELECT id, nome, cpf FROM clientes WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$row) {
    die('Cliente não encontrado');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');

    // verifica se os dados foram preenchidos
    if ($nome === '' || $cpf === '') {
        $erro = "Nome e CPF são obrigatórios.";
    } else {
        // atualiza o cliente no banco
        $stmt = mysqli_prepare($conn, "UPDATE clientes SET nome = ?, cpf = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $nome, $cpf, $id);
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
  <title>Editar Cliente</title>
</head>
<body>
  <h1>Editar Cliente</h1>
  <?php if (!empty($erro)) echo '<p style="color:red;">' . htmlspecialchars($erro) . '</p>'; ?>
  <form method="post">
    <label>Nome:<br><input type="text" name="nome" value="<?php echo htmlspecialchars($row['nome']); ?>"></label><br><br>
    <label>CPF:<br><input type="text" name="cpf" value="<?php echo htmlspecialchars($row['cpf']); ?>"></label><br><br>
    <button type="submit">Atualizar</button>
  </form>
  <p><a href="index.php">Voltar</a></p>
</body>
</html>

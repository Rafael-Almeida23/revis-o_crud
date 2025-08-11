<?php
include("conexao.php");

$id = $_GET["id"] ?? null;
if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    die("ID inválido.");
}

$stmt = mysqli_prepare($conn, "SELECT nome, email FROM usuarios WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$dado = mysqli_fetch_assoc($result);

if (!$dado) {
    die("Usuário não encontrado.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"] ?? '');
    $email = trim($_POST["email"] ?? '');
    if (empty($nome) || empty($email)) {
        $mensagem = "Preencha todos os campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = "E-mail inválido.";
    } else {
        $update = mysqli_prepare($conn, "UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
        mysqli_stmt_bind_param($update, "ssi", $nome, $email, $id);
        if (mysqli_stmt_execute($update)) {
            header("Location: index.php");
            exit;
        } else {
            $mensagem = "Erro ao atualizar.";
        }
        mysqli_stmt_close($update);
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Editar</title></head>
<body>
<h1>Editar Usuário</h1>
<?php if (!empty($mensagem)): ?><p><?= htmlspecialchars($mensagem) ?></p><?php endif; ?>
<form method="POST">
    Nome: <input type="text" name="nome" value="<?= htmlspecialchars($dado['nome']) ?>" required><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($dado['email']) ?>" required><br>
    <input type="submit" value="Salvar">
</form>
<a href="index.php">Voltar</a>
</body>
</html>

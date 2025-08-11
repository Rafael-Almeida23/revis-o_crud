<?php
include("conexao.php");
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"] ?? '');
    $email = trim($_POST["email"] ?? '');

    if (empty($nome) || empty($email)) {
        $mensagem = "Preencha todos os campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = "E-mail inválido.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO usuarios (nome, email) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $nome, $email);
        if (mysqli_stmt_execute($stmt)) {
            $mensagem = "Usuário cadastrado com sucesso!";
        } else {
            $mensagem = "Erro ao cadastrar: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Cadastrar</title></head>
<body>
<h1>Cadastrar Usuário</h1>
<?php if ($mensagem): ?><p><?= htmlspecialchars($mensagem) ?></p><?php endif; ?>
<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    Email: <input type="email" name="email" required><br>
    <input type="submit" value="Cadastrar">
</form>
<a href="index.php">Voltar</a>
</body>
</html>

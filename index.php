<?php
include("conexao.php");

$sql = "SELECT * FROM usuarios";
$resultado = mysqli_query($conn, $sql);

if (!$resultado) {
    die("Erro na consulta: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuários</title>
</head>
<body>
    <h1>Lista de Usuários</h1>
    <?php if (mysqli_num_rows($resultado) > 0): ?>
        <?php while ($linha = mysqli_fetch_assoc($resultado)): ?>
            <p>
                <strong>Nome:</strong> <?= htmlspecialchars($linha['nome']) ?><br>
                <strong>Email:</strong> <?= htmlspecialchars($linha['email']) ?>
            </p>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Nenhum usuário encontrado.</p>
    <?php endif; ?>
    <a href="cadastrar.php">Cadastrar novo</a>
</body>
</html>
<?php mysqli_close($conn); ?>

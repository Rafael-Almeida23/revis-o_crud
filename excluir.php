<?php
include("conexao.php");

$id = $_GET["id"] ?? null;
if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    die("ID inválido.");
}

$stmt = mysqli_prepare($conn, "SELECT id FROM usuarios WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    die("Usuário não encontrado.");
}
mysqli_stmt_close($stmt);

$delete = mysqli_prepare($conn, "DELETE FROM usuarios WHERE id = ?");
mysqli_stmt_bind_param($delete, "i", $id);
if (mysqli_stmt_execute($delete)) {
    header("Location: index.php?msg=excluido");
    exit;
} else {
    echo "Erro ao excluir: " . mysqli_error($conn);
}
mysqli_stmt_close($delete);
mysqli_close($conn);
?>

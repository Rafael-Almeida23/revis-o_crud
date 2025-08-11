<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "crud_exemplo";

$conn = mysqli_connect($host, $user, $password, $db);

if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>

<?php
// dados para conectar no banco e já deixar com charset
$host = "localhost";
$user = "root";
$pass = "root";
$db   = "manutencao";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Erro ao conectar: " . mysqli_connect_error());
}

// coloca o charset certo para não dar erro em acentos
mysqli_set_charset($conn, 'utf8mb4');
?>

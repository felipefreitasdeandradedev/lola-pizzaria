<?php
$servername = 60e84a14-1cc9-4d94-810a-f339d2324a3c
$username  = "admin";
$password = "Sasori11!";
$dbname = "pizzaria"; // aqui você escolhe o banco principal que vai usar

$conn = new mysqli($servername $username, $password, $dbname);

// Verifica conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>

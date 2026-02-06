<?php

$host="sql101.ezyro.com";
$dbname = "ezyro_41093035_sistema_de_tarefas";
$port  = 3306;
$user = "ezyro_41093035";
$pass = "cb544a4d57f3";

try {
    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Erro na conexão com o banco: " . $e->getMessage());
}

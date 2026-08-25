<?php

$host = "localhost";
$dbname = "nfc_presence";
$user = "root";
$pass = "";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->exec("SET time_zone = '-03:00'");

} catch (PDOException $e) {

    die("Erro na conexão com o banco de dados.");
}
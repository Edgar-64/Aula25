<?php

session_start();

require "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Método inválido.");
}

$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if (empty($email) || empty($senha)) {
    die("Preencha todos os campos.");
}

$sql = "
    SELECT *
    FROM usuarios
    WHERE email = :email
    LIMIT 1
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":email" => $email
]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {

    die("E-mail ou senha incorretos.");
}

if (!password_verify($senha, $usuario["senha"])) {

    die("E-mail ou senha incorretos.");
}

$_SESSION["usuario_id"] = $usuario["id"];
$_SESSION["nome"] = $usuario["nome"];
$_SESSION["email"] = $usuario["email"];

header("Location: ../painel.php");
exit;
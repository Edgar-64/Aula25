<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Método inválido.");
}

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";
$tag_nfc = trim($_POST["tag_nfc"] ?? "");

if (
    empty($nome) ||
    empty($email) ||
    empty($senha) ||
    empty($tag_nfc)
) {
    die("Preencha todos os campos.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("E-mail inválido.");
}

if (strlen($senha) < 6) {
    die("A senha deve possuir pelo menos 6 caracteres.");
}

try {

    $senha_hash = password_hash(
        $senha,
        PASSWORD_DEFAULT
    );

    $sql = "
        INSERT INTO usuarios
        (nome, email, senha, tag_nfc)
        VALUES
        (:nome, :email, :senha, :tag_nfc)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":nome" => $nome,
        ":email" => $email,
        ":senha" => $senha_hash,
        ":tag_nfc" => $tag_nfc
    ]);

    echo "
        <script>
            alert('Cadastro realizado com sucesso!');
            window.location.href='../login.php';
        </script>
    ";

} catch (PDOException $e) {

    if ($e->getCode() == 23000) {

        echo "
            <script>
                alert('E-mail ou tag NFC já cadastrados.');
                history.back();
            </script>
        ";

    } else {

        echo "Erro ao cadastrar usuário.";
    }
}
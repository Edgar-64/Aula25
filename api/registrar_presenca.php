<?php

session_start();

header("Content-Type: application/json; charset=utf-8");

require "conexao.php";

date_default_timezone_set("America/Sao_Paulo");

// Verifica se está logado
if (!isset($_SESSION["usuario_id"])) {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Usuário não autenticado."
    ]);

    exit;
}

// Recebe os dados enviados pelo JavaScript
$dados = json_decode(
    file_get_contents("php://input"),
    true
);

$tag_nfc = trim(
    $dados["tag_nfc"] ?? ""
);

if (empty($tag_nfc)) {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Tag NFC não identificada."
    ]);

    exit;
}

// Procura a sala pela tag NFC
$sql = "
    SELECT id, nome
    FROM salas
    WHERE tag_nfc = :tag_nfc
    LIMIT 1
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":tag_nfc" => $tag_nfc
]);

$sala = $stmt->fetch(PDO::FETCH_ASSOC);

// Se a tag não pertence a nenhuma sala
if (!$sala) {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Essa tag NFC não está cadastrada como sala."
    ]);

    exit;
}

// Registra a presença
$sql = "
    INSERT INTO presencas
    (usuario_id, tag_nfc, sala_id)
    VALUES
    (:usuario_id, :tag_nfc, :sala_id)
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":usuario_id" => $_SESSION["usuario_id"],
    ":tag_nfc" => $tag_nfc,
    ":sala_id" => $sala["id"]
]);

echo json_encode([
    "sucesso" => true,
    "mensagem" =>
        "Presença registrada na " .
        $sala["nome"] .
        "!"
]);
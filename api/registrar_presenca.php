<?php

session_start();

header(
    "Content-Type: application/json; charset=utf-8"
);

require "conexao.php";

if (!isset($_SESSION["usuario_id"])) {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Usuário não autenticado."
    ]);

    exit;
}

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

$sql = "
    SELECT id, nome
    FROM usuarios
    WHERE id = :usuario_id
    AND tag_nfc = :tag_nfc
    LIMIT 1
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":usuario_id" => $_SESSION["usuario_id"],
    ":tag_nfc" => $tag_nfc
]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Essa tag não pertence ao usuário."
    ]);

    exit;
}

$sql = "
    INSERT INTO presencas
    (usuario_id, tag_nfc)
    VALUES
    (:usuario_id, :tag_nfc)
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":usuario_id" => $usuario["id"],
    ":tag_nfc" => $tag_nfc
]);

echo json_encode([
    "sucesso" => true,
    "mensagem" =>
        "Presença registrada com sucesso!"
]);
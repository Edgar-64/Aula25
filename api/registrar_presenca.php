<?php
session_start();
require 'conexao.php';

header('Content-Type: application/json; charset=utf-8');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Usuário não está logado.'
    ]);
    exit;
}

// Recebe a tag NFC da sala
$dados = json_decode(file_get_contents('php://input'), true);

if (!isset($dados['tag_nfc']) || empty($dados['tag_nfc'])) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Tag NFC não informada.'
    ]);
    exit;
}

$tag_nfc = trim($dados['tag_nfc']);
$usuario_id = $_SESSION['usuario_id'];

try {

    // Procura a sala pela tag NFC
    $stmt = $pdo->prepare("
        SELECT id, nome
        FROM salas
        WHERE tag_nfc = ?
        LIMIT 1
    ");

    $stmt->execute([$tag_nfc]);

    $sala = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$sala) {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Tag não pertence a nenhuma sala cadastrada.'
        ]);
        exit;
    }

    // Verifica se o aluno já registrou presença nessa sala hoje
    $stmt = $pdo->prepare("
        SELECT id
        FROM presencas
        WHERE usuario_id = ?
        AND sala_id = ?
        AND DATE(data_hora) = CURDATE()
        LIMIT 1
    ");

    $stmt->execute([
        $usuario_id,
        $sala['id']
    ]);

    if ($stmt->fetch()) {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Sua presença já foi registrada nesta sala hoje.'
        ]);
        exit;
    }

    // Registra a presença
    $stmt = $pdo->prepare("
        INSERT INTO presencas (usuario_id, sala_id)
        VALUES (?, ?)
    ");

    $stmt->execute([
        $usuario_id,
        $sala['id']
    ]);

    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Presença registrada com sucesso!',
        'sala' => $sala['nome']
    ]);

} catch (PDOException $e) {

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro ao registrar presença.'
    ]);
}
?>
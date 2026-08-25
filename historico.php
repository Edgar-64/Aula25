<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require "api/conexao.php";

try {

    $stmt = $pdo->prepare("
        SELECT
            u.nome AS usuario,
            s.nome AS sala,
            p.data_hora
        FROM presencas p
        INNER JOIN usuarios u
            ON p.usuario_id = u.id
        INNER JOIN salas s
            ON p.sala_id = s.id
        WHERE p.usuario_id = ?
        ORDER BY p.data_hora DESC
    ");

    $stmt->execute([$_SESSION["usuario_id"]]);

    $presencas = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Erro ao buscar histórico: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Histórico de Presença</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Histórico de Presença</h1>

        <?php if (count($presencas) > 0): ?>

            <table>

                <thead>

                    <tr>
                        <th>Usuário</th>
                        <th>Sala</th>
                        <th>Data</th>
                        <th>Horário</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($presencas as $presenca): ?>

                        <?php
                        $data = date(
                            "d/m/Y",
                            strtotime($presenca["data_hora"])
                        );

                        $hora = date(
                            "H:i:s",
                            strtotime($presenca["data_hora"])
                        );
                        ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($presenca["usuario"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($presenca["sala"]) ?>
                            </td>

                            <td>
                                <?= $data ?>
                            </td>

                            <td>
                                <?= $hora ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <p>Nenhuma presença registrada ainda.</p>

        <?php endif; ?>

        <br>

        <a href="painel.php" class="btn">
            Voltar ao painel
        </a>

    </div>

</div>

</body>

</html>
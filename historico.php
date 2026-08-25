<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {

    header("Location: login.php");
    exit;
}

require "api/conexao.php";

$sql = "
    SELECT
        data_hora
    FROM presencas
    WHERE usuario_id = :usuario_id
    ORDER BY data_hora DESC
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":usuario_id" => $_SESSION["usuario_id"]
]);

$presencas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Histórico</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Histórico</h1>

        <?php if (empty($presencas)): ?>

            <p>
                Nenhuma presença registrada.
            </p>

        <?php else: ?>

            <?php foreach ($presencas as $presenca): ?>

                <div class="registro">

                    <strong>Presença registrada</strong>

                    <span>
                        <?= date(
                            "d/m/Y H:i:s",
                            strtotime(
                                $presenca["data_hora"]
                            )
                        ) ?>
                    </span>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

        <a href="painel.php" class="btn">
            Voltar
        </a>

    </div>

</div>

</body>

</html>
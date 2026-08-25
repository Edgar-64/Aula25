<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {

    header("Location: login.php");
    exit;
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

    <title>Painel</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Olá, <?= htmlspecialchars($_SESSION["nome"]) ?></h1>

        <p>Registro de presença</p>

        <div class="nfc-box">

            <h2>📱 NFC</h2>

            <p>
                Aproxime sua tag NFC do celular.
            </p>

            <button
                class="btn"
                onclick="registrarPresenca()"
            >
                Registrar presença
            </button>

            <p id="resultado">Aguardando...</p>

        </div>

        <a href="historico.php" class="btn">
            Ver histórico
        </a>

        <a href="logout.php">
            Sair
        </a>

    </div>

</div>

<script src="js/nfc.js"></script>
<script>

function registrarPresenca() {

    alert("O botão está funcionando!");

}

</script>

</body>

</html>
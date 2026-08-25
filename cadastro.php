<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Cadastro</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Criar conta</h1>

        <form action="api/cadastrar.php" method="POST">

            <label>Nome</label>

            <input
                type="text"
                name="nome"
                required
            >

            <label>E-mail</label>

            <input
                type="email"
                name="email"
                required
            >

            <label>Senha</label>

            <input
                type="password"
                name="senha"
                required
            >

            <label>ID da Tag NFC</label>

            <input
                type="text"
                name="tag_nfc"
                id="tag_nfc"
                placeholder="Aproxime a tag"
                required
            >

            <button
                type="button"
                class="btn"
                onclick="lerNFC()"
            >
                Ler Tag NFC
            </button>

            <button
                type="submit"
                class="btn"
            >
                Cadastrar
            </button>

        </form>

        <a href="login.php">
            Já tenho uma conta
        </a>

    </div>

</div>

<script src="js/nfc.js"></script>

</body>

</html>
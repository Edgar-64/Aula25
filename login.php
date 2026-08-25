<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Login</h1>

        <form action="api/autenticar.php" method="POST">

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

            <button
                type="submit"
                class="btn"
            >
                Entrar
            </button>

        </form>

        <a href="cadastro.php">
            Criar uma conta
        </a>

    </div>

</div>

</body>

</html>
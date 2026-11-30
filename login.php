--Sebastian--

<?php
session_start();
require_once 'config/conexao.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $busca = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
    $busca->execute([$email]);
    $usuario = $busca->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_perfil'] = $usuario['perfil'];
        $_SESSION['unidade_id'] = $usuario['unidade_id'];

        if ($usuario['perfil'] == 'admin') {
            header('Location: admin/dashboard.php');
        } elseif ($usuario['perfil'] == 'professor') {
            header('Location: professor/dashboard.php');
        } else {
            header('Location: pages/demandas.php');
        }
        exit;
    } else {
        $mensagem = 'E-mail ou senha incorretos.';
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | GP 8</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

    <main class="cartao">
        <h1>Entrar</h1>

        <?php if ($mensagem != ''): ?>
            <p class="mensagem"><?= $mensagem ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>E-mail</label>
            <input type="email" name="email">

            <label>Senha</label>
            <input type="password" name="senha">

            <button type="submit" class="botao">Entrar</button>
        </form>

        <p>Não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    </main>

</body>
</html>
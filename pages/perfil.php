--Sebastian--

<?php
session_start();
require_once '../config/conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

$id = $_SESSION['usuario_id'];
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $novoNome = $_POST['nome'];

    if ($novoNome == '') {
        $mensagem = 'O nome não pode ficar vazio.';
    } else {
        $atualizar = $pdo->prepare('UPDATE usuarios SET nome = ? WHERE id = ?');
        $atualizar->execute([$novoNome, $id]);

        $_SESSION['usuario_nome'] = $novoNome;
        $mensagem = 'Nome atualizado com sucesso!';
    }
}

$busca = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
$busca->execute([$id]);
$usuario = $busca->fetch();

$buscaUnidade = $pdo->prepare('SELECT nome FROM unidades WHERE id = ?');
$buscaUnidade->execute([$usuario['unidade_id']]);
$unidade = $buscaUnidade->fetch();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu perfil | GP 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <main class="cartao">
        <h1>Meu perfil</h1>

        <?php if ($mensagem != ''): ?>
            <p class="mensagem"><?= $mensagem ?></p>
        <?php endif; ?>

        <p><strong>E-mail:</strong> <?= $usuario['email'] ?></p>
        <p><strong>Perfil:</strong> <?= $usuario['perfil'] ?></p>
        <p><strong>Unidade:</strong> <?= $unidade ? $unidade['nome'] : 'Não informada' ?></p>

        <form method="POST">
            <label>Nome</label>
            <input type="text" name="nome" value="<?= $usuario['nome'] ?>">

            <button type="submit" class="botao">Salvar</button>
        </form>

        <p><a href="../logout.php">Sair</a></p>
    </main>

</body>
</html>
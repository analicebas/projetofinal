--Sebastian--
<?php
require_once 'config/conexao.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $unidade = $_POST['unidade_id'];
    $senha = $_POST['senha'];
    $confirmar = $_POST['confirmar_senha'];

    if ($nome == '' || $email == '' || $unidade == '' || $senha == '') {
        $mensagem = 'Preencha todos os campos.';
    } elseif ($senha != $confirmar) {
        $mensagem = 'As senhas não são iguais.';
    } else {
        $busca = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $busca->execute([$email]);

        if ($busca->fetch()) {
            $mensagem = 'Este e-mail já está cadastrado.';
        } else {
            $senhaSegura = password_hash($senha, PASSWORD_DEFAULT);

            $inserir = $pdo->prepare('INSERT INTO usuarios (nome, email, senha, perfil, unidade_id) VALUES (?, ?, ?, ?, ?)');
            $inserir->execute([$nome, $email, $senhaSegura, 'aluno', $unidade]);

            $mensagem = 'Cadastro feito com sucesso!';
        }
    }
}

$unidades = $pdo->query('SELECT id, nome FROM unidades')->fetchAll();
?>
 
 <!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | GP 8</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

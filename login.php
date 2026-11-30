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

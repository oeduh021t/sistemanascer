<?php
session_start();
include '../conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :user");
    $stmt->execute([':user' => $usuario]);
    $user = $stmt->fetch();

    // password_verify é a função nativa do PHP que valida o hash BCRYPT
    if ($user && password_verify($senha, $user['senha'])) {
        $_SESSION['logado'] = true;
        $_SESSION['id'] = $user['id'];
        $_SESSION['nome'] = $user['nome'];
        $_SESSION['perfil'] = $user['perfil'];

        header("Location: ../index.php");
        exit;
    } else {
        header("Location: ../login.php?erro=1");
        exit;
    }
}

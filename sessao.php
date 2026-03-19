<?php
session_start();
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit;
}

// Agora, no seu index.php, você substitui aquela variável estática por esta:
$perfil_usuario = $_SESSION['perfil'];
$nome_usuario = $_SESSION['nome'];
?>

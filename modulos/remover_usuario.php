<?php
session_start();
include '../conexao.php';

// 1. Verificação de Segurança: Apenas admins podem deletar
if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'admin') {
    die("Erro de TI: Acesso negado para esta operação.");
}

if (isset($_GET['id'])) {
    $id_para_remover = (int)$_GET['id'];
    $id_logado = $_SESSION['id'];

    // 2. Trava de Autodeleção: Impede que o admin se exclua
    if ($id_para_remover === $id_logado) {
        header("Location: ../index.php?p=usuarios&erro=autoexclusao");
        exit;
    }

    try {
        // 3. Executa a remoção
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id_para_remover]);

        // 4. Redireciona com mensagem de sucesso
        header("Location: ../index.php?p=usuarios&msg=removido");
        exit;

    } catch (PDOException $e) {
        die("Erro ao remover usuário: " . $e->getMessage());
    }
} else {
    header("Location: ../index.php?p=usuarios");
    exit;
}

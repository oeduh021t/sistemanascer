<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $procura_id = $_POST['id'];
    $mensagem = trim($_POST['nova_anotacao']);

    if (!empty($mensagem)) {
        $sql = "INSERT INTO historico_atendimentos (procura_id, mensagem) VALUES (:procura_id, :mensagem)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':procura_id' => $procura_id,
            ':mensagem'   => $mensagem
        ]);
        
        header("Location: detalhes_procura.php?id=$procura_id&msg=anotado");
    } else {
        header("Location: detalhes_procura.php?id=$procura_id");
    }
}

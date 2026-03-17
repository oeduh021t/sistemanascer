<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nova_anotacao = $_POST['nova_anotacao'];
    $data_hoje = date('d/m/Y H:i');

    // 1. Buscar o histórico atual
    $stmt = $pdo->prepare("SELECT historico_conversa FROM procuras WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $atual = $stmt->fetchColumn();

    // 2. Concatenar: Antigo + Linha + Nova Anotação
    $historico_atualizado = $atual . "\n\n--- Atualização em $data_hoje ---\n" . $nova_anotacao;

    // 3. Salvar de volta
    $update = $pdo->prepare("UPDATE procuras SET historico_conversa = :h WHERE id = :id");
    $update->execute([':h' => $historico_atualizado, ':id' => $id]);

    header("Location: detalhes_procura.php?id=$id");
    exit;
}

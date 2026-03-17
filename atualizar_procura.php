<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    
    $sql = "UPDATE procuras SET 
            nome_paciente = :nome, 
            telefone = :tel, 
            semanas_gestacao = :sem, 
            medico_prenatal = :medico,
            origem_contato = :origem,
            status_negocio = :status,
            estado_civil = :ec,
            profissao = :prof,
            rg = :rg,
            endereco = :end
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome' => $_POST['nome_paciente'],
        ':tel' => $_POST['telefone'],
        ':sem' => $_POST['semanas_gestacao'],
        ':medico' => $_POST['medico_prenatal'],
        ':origem' => $_POST['origem_contato'],
        ':status' => $_POST['status_negocio'],
        ':ec' => $_POST['estado_civil'],
        ':prof' => $_POST['profissao'],
        ':rg' => $_POST['rg'],
        ':end' => $_POST['endereco'],
        ':id' => $id
    ]);

    header("Location: detalhes_procura.php?id=$id");
}

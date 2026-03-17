<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    // Adicionei :cpf e :data_ret na query SQL
    $sql = "UPDATE procuras SET
            nome_paciente = :nome,
            cpf = :cpf,
            telefone = :tel,
            semanas_gestacao = :sem,
            medico_prenatal = :medico,
            origem_contato = :origem,
            status_negocio = :status,
            data_retorno = :data_ret,
            estado_civil = :ec,
            profissao = :prof,
            rg = :rg,
            endereco = :end
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    
    // Mapeando todos os campos, incluindo os novos
    $stmt->execute([
        ':nome'     => $_POST['nome_paciente'],
        ':cpf'      => $_POST['cpf'], // Novo
        ':tel'      => $_POST['telefone'],
        ':sem'      => $_POST['semanas_gestacao'],
        ':medico'   => $_POST['medico_prenatal'],
        ':origem'   => $_POST['origem_contato'],
        ':status'   => $_POST['status_negocio'],
        ':data_ret' => $_POST['data_retorno'], // Novo
        ':ec'       => $_POST['estado_civil'],
        ':prof'     => $_POST['profissao'],
        ':rg'       => $_POST['rg'],
        ':end'      => $_POST['endereco'],
        ':id'       => $id
    ]);

    // Redireciona de volta com um parâmetro de sucesso para feedback visual
    header("Location: detalhes_procura.php?id=$id&msg=atualizado");
    exit;
}

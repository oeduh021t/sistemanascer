<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    // --- TRATAMENTO DE TI ANALYST PARA CAMPOS NUMÉRICOS ---
    // Se vier vazio, salva como NULL (ou 0 se você preferir)
    $semanas = !empty($_POST['semanas_gestacao']) ? $_POST['semanas_gestacao'] : null;
    $qtd_parcelas = !empty($_POST['qtd_parcelas']) ? $_POST['qtd_parcelas'] : 1;
    // -----------------------------------------------------

    $sql = "UPDATE procuras SET
            nome_paciente = :nome,
            cpf = :cpf,
            telefone = :tel,
            semanas_gestacao = :sem, -- Usaremos a variável tratada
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
    
    $stmt->execute([
        ':nome'     => $_POST['nome_paciente'],
        ':cpf'      => $_POST['cpf'],
        ':tel'      => $_POST['telefone'],
        ':sem'      => $semanas, // <--- Variável tratada aqui
        ':medico'   => $_POST['medico_prenatal'],
        ':origem'   => $_POST['origem_contato'],
        ':status'   => $_POST['status_negocio'],
        ':data_ret' => !empty($_POST['data_retorno']) ? $_POST['data_retorno'] : null, // Também tratamos a data
        ':ec'       => $_POST['estado_civil'],
        ':prof'     => $_POST['profissao'],
        ':rg'       => $_POST['rg'],
        ':end'      => $_POST['endereco'],
        ':id'       => $id
    ]);

    header("Location: detalhes_procura.php?id=$id&msg=atualizado");
    exit;
}

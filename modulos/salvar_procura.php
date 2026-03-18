<?php
// 1. Ajuste de caminho: sobe um nível para achar a conexão
include '../conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Coleta de dados do formulário
    $nome   = $_POST['nome_paciente'];
    $tel    = $_POST['telefone'];
    $cpf    = $_POST['cpf'] ?? null;
    $medico = $_POST['medico_prenatal'] ?? '';
    $origem = $_POST['origem_contato'] ?? '';
    $sem    = $_POST['semanas_gestacao'] ?? 0;
    $status = $_POST['status_negocio'] ?? 'Em Aberto';
    $relato = $_POST['historico_conversa'] ?? '';
    $ec     = $_POST['estado_civil'] ?? '';
    $prof   = $_POST['profissao'] ?? '';
    $rg     = $_POST['rg'] ?? '';
    $end    = $_POST['endereco'] ?? '';

    // CAMPOS DA AGENDA (Captura se vierem do modal da Agenda)
    $data_retorno = !empty($_POST['data_retorno']) ? $_POST['data_retorno'] : null;
    $hora_retorno = !empty($_POST['hora_retorno']) ? $_POST['hora_retorno'] : null;
    
    // Identificador de onde o usuário estava (Agenda ou Procuras)
    $origem_sistema = $_POST['origem'] ?? 'procuras'; 

    $sql = "INSERT INTO procuras (
                nome_paciente, telefone, cpf, medico_prenatal, origem_contato, 
                semanas_gestacao, status_negocio, historico_conversa, 
                estado_civil, profissao, rg, endereco, data_retorno, hora_retorno
            ) VALUES (
                :nome, :tel, :cpf, :medico, :origem, 
                :sem, :status, :relato, 
                :ec, :prof, :rg, :end, :data_ret, :hora_ret
            )";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome'     => $nome,
            ':tel'      => $tel,
            ':cpf'      => $cpf,
            ':medico'   => $medico,
            ':origem'   => $origem,
            ':sem'      => $sem,
            ':status'   => $status,
            ':relato'   => $relato,
            ':ec'       => $ec,
            ':prof'     => $prof,
            ':rg'       => $rg,
            ':end'      => $end,
            ':data_ret' => $data_retorno,
            ':hora_ret' => $hora_retorno
        ]);

        // Redirecionamento Inteligente (Sobe um nível para o index.php)
        if ($origem_sistema == 'agenda') {
            header("Location: ../index.php?p=agenda&msg=agendado");
        } else {
            header("Location: ../index.php?p=procuras&msg=sucesso");
        }
        exit;

    } catch (PDOException $e) {
        die("Erro Crítico de TI ao salvar: " . $e->getMessage());
    }
}

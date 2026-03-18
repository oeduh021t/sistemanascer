<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome_paciente'];
    $tel = $_POST['telefone'];
    $cpf = $_POST['cpf']; // CAPTURA O CPF AQUI
    $medico = $_POST['medico_prenatal'];
    $origem = $_POST['origem_contato'];
    $sem = $_POST['semanas_gestacao'];
    $status = $_POST['status_negocio'];
    $relato = $_POST['historico_conversa'];
    $ec = $_POST['estado_civil'];
    $prof = $_POST['profissao'];
    $rg = $_POST['rg'];
    $end = $_POST['endereco'];

    $sql = "INSERT INTO procuras (nome_paciente, telefone, cpf, medico_prenatal, origem_contato, semanas_gestacao, status_negocio, historico_conversa, estado_civil, profissao, rg, endereco) 
            VALUES (:nome, :tel, :cpf, :medico, :origem, :sem, :status, :relato, :ec, :prof, :rg, :end)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':tel' => $tel,
            ':cpf' => $cpf, // ENVIA PARA O BANCO
            ':medico' => $medico,
            ':origem' => $origem,
            ':sem' => $sem,
            ':status' => $status,
            ':relato' => $relato,
            ':ec' => $ec,
            ':prof' => $prof,
            ':rg' => $rg,
            ':end' => $end
        ]);

        header("Location: procuras.php?msg=sucesso");
    } catch (PDOException $e) {
        die("Erro ao salvar: " . $e->getMessage());
    }
}

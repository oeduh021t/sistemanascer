<?php
session_start();
include '../conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $procura_id = $_POST['procura_id'];
    $conteudo   = $_POST['conteudo_contrato']; // HTML vindo do CKEditor
    $valor      = str_replace(',', '.', $_POST['valor_total']); // Ajusta decimal
    $parcelas   = (int)$_POST['qtd_parcelas'];
    $usuario    = $_SESSION['nome'];

    try {
        $sql = "INSERT INTO contratos_gerados (procura_id, conteudo_personalizado, valor_total, qtd_parcelas, usuario_nome) 
                VALUES (:pid, :conteudo, :valor, :parcelas, :usuario)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':pid'      => $procura_id,
            ':conteudo' => $conteudo,
            ':valor'    => $valor,
            ':parcelas' => $parcelas,
            ':usuario'  => $usuario
        ]);

        // Redireciona de volta para a paciente com aviso de sucesso
        header("Location: ../index.php?p=detalhes_paciente&id=$procura_id&msg=contrato_salvo");
        exit;

    } catch (PDOException $e) {
        die("Erro Crítico ao salvar contrato: " . $e->getMessage());
    }
}

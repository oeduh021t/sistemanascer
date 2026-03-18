<?php
// 1. Ajuste de caminho para a conexão (sobe um nível)
include '../conexao.php';

// 2. Verifica se os parâmetros necessários chegaram via GET
if (isset($_GET['id']) && isset($_GET['data'])) {
    $id = (int)$_GET['id'];
    $data = $_GET['data'];

    try {
        // Inicia uma transação para garantir que ambos os inserts funcionem ou nenhum
        $pdo->beginTransaction();

        // 3. Atualiza a data de retorno na ficha da paciente
        $sql_update = "UPDATE procuras SET data_retorno = :data WHERE id = :id";
        $stmt_up = $pdo->prepare($sql_update);
        $stmt_up->execute([
            ':data' => $data,
            ':id'   => $id
        ]);

        // 4. Cria uma anotação automática na Linha do Tempo (histórico)
        // Assim o Eduardo sabe quem agendou e quando foi
        $data_formatada = date('d/m/Y', strtotime($data));
        $msg_historico = "📅 AGENDAMENTO AUTOMÁTICO: Retorno marcado via Calendário para o dia " . $data_formatada;
        
        $sql_hist = "INSERT INTO historico_atendimentos (procura_id, mensagem) VALUES (:id, :msg)";
        $stmt_hist = $pdo->prepare($sql_hist);
        $stmt_hist->execute([
            ':id'  => $id,
            ':msg' => $msg_historico
        ]);

        // Finaliza a transação com sucesso
        $pdo->commit();

        // 5. Redireciona de volta para a Agenda com flag de sucesso
        header("Location: ../index.php?p=agenda&msg=agendado");
        exit;

    } catch (Exception $e) {
        // Se algo der errado (ex: banco fora), desfaz as alterações
        $pdo->rollBack();
        die("Erro Crítico de TI: " . $e->getMessage());
    }

} else {
    // Se tentarem acessar o arquivo direto sem parâmetros, volta para a agenda
    header("Location: ../index.php?p=agenda");
    exit;
}

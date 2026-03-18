<?php
// Ajuste de TI: Como o arquivo está em /modulos, voltamos um nível para achar a conexão
include '../conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $procura_id = $_POST['id'];
    $mensagem = trim($_POST['nova_anotacao']);

    if (!empty($mensagem)) {
        try {
            $sql = "INSERT INTO historico_atendimentos (procura_id, mensagem) VALUES (:procura_id, :mensagem)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':procura_id' => $procura_id,
                ':mensagem'   => $mensagem
            ]);

            // Redireciona via index.php para manter a moldura do sistema (Sidebar)
            header("Location: ../index.php?p=detalhes_procura&id=$procura_id&msg=anotado");
            exit;
        } catch (PDOException $e) {
            die("Erro ao salvar histórico: " . $e->getMessage());
        }
    } else {
        // Volta sem mensagem se estiver vazio
        header("Location: ../index.php?p=detalhes_procura&id=$procura_id");
        exit;
    }
}

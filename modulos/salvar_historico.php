<?php
session_start(); // Inicia a sessão para pegarmos o nome do usuário logado
include '../conexao.php'; // Sobe um nível para achar a conexão

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Captura os dados do formulário
    $procura_id = isset($_POST['procura_id']) ? (int)$_POST['procura_id'] : 0;
    $mensagem = trim($_POST['mensagem']);
    
    // Rastreabilidade Automática: Pegamos o nome direto da sessão
    // Se por algum motivo não houver nome na sessão, usamos 'Sistema'
    $usuario_nome = isset($_SESSION['nome']) ? $_SESSION['nome'] : 'Sistema';

    // Validação simples
    if ($procura_id == 0 || empty($mensagem)) {
        header("Location: ../index.php?p=detalhes_paciente&id=$procura_id&erro=vazio");
        exit;
    }

    try {
        // Prepara a inserção na tabela que você já tem (historico_atendimentos)
        $sql = "INSERT INTO historico_atendimentos (procura_id, usuario_nome, mensagem) 
                VALUES (:pid, :usuario, :msg)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':pid'     => $procura_id,
            ':usuario' => $usuario_nome,
            ':msg'     => $mensagem
        ]);

        // Redireciona de volta para a aba de histórico com âncora (#historico)
        header("Location: ../index.php?p=detalhes_paciente&id=$procura_id&msg=hist_ok#historico");
        exit;

    } catch (PDOException $e) {
        // Log de erro para o desenvolvedor
        die("Erro de Banco de Dados: " . $e->getMessage());
    }
} else {
    // Se tentarem acessar o arquivo direto via URL, manda de volta
header("Location: ../index.php?p=dashboard");
exit;  
}

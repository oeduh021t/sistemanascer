<?php
// 1. Inclui a conexão subindo um nível (pois este arquivo está em /modulos)
include '../conexao.php';

// 2. Verifica se os dados foram enviados via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Captura e limpa inputs básicos
    $nome = trim($_POST['nome']);
    $usuario = trim($_POST['usuario']);
    $perfil = $_POST['perfil'];
    
    // 3. Segurança: Criptografia de Senha
    // O password_hash gera um hash seguro. Nunca use MD5 ou texto puro!
    $senha_plana = $_POST['senha'];
    $senha_hash = password_hash($senha_plana, PASSWORD_DEFAULT);

    try {
        // 4. Prepara a Query SQL
        $sql = "INSERT INTO usuarios (nome, usuario, senha, perfil) 
                VALUES (:nome, :usuario, :senha, :perfil)";
        
        $stmt = $pdo->prepare($sql);
        
        // 5. Executa a inserção
        $stmt->execute([
            ':nome'    => $nome,
            ':usuario' => $usuario,
            ':senha'   => $senha_hash,
            ':perfil'  => $perfil
        ]);

        // 6. Redireciona de volta com mensagem de sucesso
        header("Location: ../index.php?p=usuarios&msg=sucesso");
        exit;

    } catch (PDOException $e) {
        // Tratamento de erro (ex: usuário duplicado)
        if ($e->getCode() == 23000) {
            die("<script>alert('Erro: Este login já existe no sistema.'); history.back();</script>");
        } else {
            die("Erro de TI: " . $e->getMessage());
        }
    }
} else {
    // Se tentarem acessar o arquivo direto, manda pro index
    header("Location: ../index.php");
    exit;
}

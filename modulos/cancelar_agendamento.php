<?php
// 1. Sobe um nível para achar a conexão, já que estamos dentro de /modulos
include '../conexao.php';

// 2. Verifica se o ID foi enviado
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    try {
        // 3. Em vez de DELETE, fazemos um UPDATE limpando a agenda
        // Isso mantém a paciente cadastrada no sistema (procuras)
        $sql = "UPDATE procuras SET 
                data_retorno = NULL, 
                hora_retorno = NULL 
                WHERE id = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        // 4. Redireciona de volta para a agenda com uma flag de cancelado
        header("Location: ../index.php?p=agenda&msg=cancelado");
        exit;

    } catch (PDOException $e) {
        die("Erro Crítico de TI ao cancelar: " . $e->getMessage());
    }
} else {
    // Se acessar sem ID, volta para a agenda sem fazer nada
    header("Location: ../index.php?p=agenda");
    exit;
}

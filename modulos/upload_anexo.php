<?php
include '../conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['arquivo'])) {
    $procura_id = $_POST['procura_id'];
    $tipo = $_POST['tipo_documento'];
    $file = $_FILES['arquivo'];

    // Define diretório (Crie a pasta 'uploads/anexos' na raiz e dê permissão 775)
    $diretorio = "../uploads/anexos/";
    
    $extensao = pathinfo($file['name'], PATHINFO_EXTENSION);
    $novoNome = $procura_id . "_" . $tipo . "_" . date("Ymd_His") . "." . $extensao;

    if (move_uploaded_file($file['tmp_name'], $diretorio . $novoNome)) {
        $sql = "INSERT INTO anexos_pacientes (procura_id, tipo_documento, caminho_arquivo) VALUES (:pid, :tipo, :caminho)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':pid' => $procura_id, ':tipo' => $tipo, ':caminho' => $novoNome]);

        header("Location: ../index.php?p=detalhes_paciente&id=$procura_id&msg=upload_ok#anexos");
    } else {
        die("Erro ao mover arquivo. Verifique permissões da pasta uploads.");
    }
}

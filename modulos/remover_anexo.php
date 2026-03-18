<?php
include '../conexao.php';

if (isset($_GET['id'])) {
    $idAnexo = $_GET['id'];
    $idPaciente = $_GET['paciente'];

    // Busca o nome do arquivo para deletar do HD
    $stmt = $pdo->prepare("SELECT caminho_arquivo FROM anexos_pacientes WHERE id = ?");
    $stmt->execute([$idAnexo]);
    $arquivo = $stmt->fetchColumn();

    if ($arquivo) {
        $caminhoCompleto = "../uploads/anexos/" . $arquivo;
        if (file_exists($caminhoCompleto)) { unlink($caminhoCompleto); } // Deleta arquivo real
        
        $pdo->prepare("DELETE FROM anexos_pacientes WHERE id = ?")->execute([$idAnexo]);
    }

    header("Location: ../index.php?p=detalhes_paciente&id=$idPaciente&msg=removido#anexos");
}

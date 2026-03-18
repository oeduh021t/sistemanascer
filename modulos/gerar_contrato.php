<?php
// Habilita exibição de erros para debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'conexao.php';

$id_procura = isset($_GET['id']) ? $_GET['id'] : 0;

// 1. Busca dados da paciente
$stmt = $pdo->prepare("SELECT * FROM procuras WHERE id = :id");
$stmt->execute([':id' => $id_procura]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) {
    die("Erro: Paciente ID $id_procura não encontrada no banco de dados.");
}

// 2. Definição da função de tratamento
function campo($valor) {
    return !empty($valor) ? $valor : "____________________";
}

// 3. Carregamento do Template
$caminho_template = 'templates/contrato_nascer.html';

if (file_exists($caminho_template)) {
    $texto_padrao = file_get_contents($caminho_template);
} else {
    die("Erro Crítico: Modelo de contrato não encontrado.");
}

// 4. Lógica de substituição
$texto_final = str_replace(
    ['{{NOME}}', '{{NACIONALIDADE}}', '{{PROFISSAO}}', '{{ESTADO_CIVIL}}', '{{CPF}}', '{{RG}}', '{{ENDERECO}}', '{{SEMANAS}}'],
    [
        campo($p['nome_paciente']),
        campo($p['nacionalidade']),
        campo($p['profissao']),
        campo($p['estado_civil']),
        campo($p['cpf']),
        campo($p['rg']),
        campo($p['endereco']),
        campo($p['semanas_gestacao'])
    ],
    $texto_padrao
);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerar Contrato - <?= htmlspecialchars($p['nome_paciente']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <style>
        /* Estilos da Tela */
        body { display: flex; background-color: #f4f7f6; min-height: 100vh; margin:0; }
        .sidebar { width: 250px; background: #2c3e50; color: white; position: fixed; height: 100%; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; }
        .content { flex: 1; margin-left: 250px; padding: 30px; width: calc(100% - 250px); }
        .ck-editor__editable { min-height: 600px; background: white !important; font-family: "Times New Roman", Times, serif; }

        /* MÁGICA DA IMPRESSÃO */
        @media print {
            .sidebar, .btn, .form-label, .row.g-3, h2, hr, .card-header {
                display: none !important;
            }
            body { background-color: white !important; }
            .content { margin-left: 0 !important; padding: 0 !important; width: 100% !important; }
            .card { border: none !important; box-shadow: none !important; }
            .ck.ck-toolbar { display: none !important; }
            .ck.ck-editor__main>.ck-editor__editable { border: none !important; padding: 0 !important; }
        }
    </style>
</head>
<body>

<div class="sidebar shadow d-print-none">
    <div class="p-4 text-center"><h4>HMDL</h4></div>
    <hr>
    <a href="detalhes_procura.php?id=<?= $id_procura ?>"><i class="bi bi-arrow-left"></i> Voltar</a>
</div>

<div class="content">
    <h2 class="d-print-none">Redação de Contrato</h2>
    <div class="card shadow-sm p-4">
        <form action="salvar_contrato.php" method="POST">
            <input type="hidden" name="procura_id" value="<?= $id_procura ?>">

            <div class="mb-4">
                <textarea name="conteudo_contrato" id="editor"><?= $texto_final ?></textarea>
            </div>

            <div class="row g-3 bg-light p-3 border rounded d-print-none">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Valor Total (R$)</label>
                    <input type="text" name="valor_total" class="form-control" placeholder="0.00" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Parcelas</label>
                    <input type="number" name="qtd_parcelas" class="form-control" value="1" required>
                </div>
                <div class="col-md-7 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-success btn-lg flex-grow-1">
                        <i class="bi bi-save"></i> Salvar no Banco
                    </button>
                    <button type="button" onclick="window.print();" class="btn btn-secondary btn-lg">
                        <i class="bi bi-printer"></i> Imprimir
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    ClassicEditor.create(document.querySelector('#editor')).catch(error => { console.error(error); });
</script>
</body>
</html>

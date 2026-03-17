<?php 
include 'conexao.php'; 

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$sql = "SELECT * FROM procuras WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) {
    die("Registro não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Detalhes - <?= htmlspecialchars($p['nome_paciente']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { display: flex; min-height: 100vh; background-color: #f4f7f6; margin: 0; }
        .sidebar { width: 250px; background: #2c3e50; color: white; position: fixed; height: 100%; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; }
        .content { flex: 1; margin-left: 250px; padding: 30px; }
        .historico-box { background: white; padding: 20px; border-radius: 8px; border-left: 5px solid #3498db; }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="p-4 text-center">
        <h4>HMDL</h4>
        <small>Sistema Maternidade</small>
    </div>
    <hr>
    <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="procuras.php" class="active"><i class="bi bi-person-search"></i> Registro de Procuras</a>
    <a href="#"><i class="bi bi-file-earmark-text"></i> Contratos</a>
</div>

<div class="content">
    <div class="mb-4">
        <a href="procuras.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Voltar para Lista</a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">Dados da Paciente</div>
                <div class="card-body">
                    <p><strong>Nome:</strong> <?= $p['nome_paciente'] ?></p>
                    <p><strong>Telefone:</strong> <?= $p['telefone'] ?></p>
                    <p><strong>Semanas:</strong> <?= $p['semanas_gestacao'] ?> sem.</p>
                    <p><strong>Médico:</strong> <?= $p['medico_prenatal'] ?></p>
                    <p><strong>Origem:</strong> <?= $p['origem_contato'] ?></p>
                    <hr>
                    <p><strong>Status Atual:</strong> 
                        <span class="badge bg-<?= ($p['status_negocio'] == 'Fechado') ? 'success' : 'warning text-dark' ?>">
                            <?= $p['status_negocio'] ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Histórico do Atendimento</div>
                <div class="card-body">
                    <div class="historico-box shadow-sm">
                        <h6><i class="bi bi-clock-history"></i> Registrado em: <?= date('d/m/Y H:i', strtotime($p['data_registro'])) ?></h6>
                        <hr>
                        <p style="white-space: pre-wrap; line-height: 1.6; font-size: 1.1rem;">
                            <?= htmlspecialchars($p['historico_conversa']) ?>
                        </p>
                    </div>
                </div>
            </div>
            
<div class="card shadow-sm mt-4">
    <div class="card-header bg-secondary text-white">
        <i class="bi bi-plus-circle"></i> Registrar Nova Interação (Ligação, WhatsApp, Visita)
    </div>
    <div class="card-body">
        <form action="adicionar_historico.php" method="POST">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <div class="mb-3">
                <textarea name="nova_anotacao" class="form-control" rows="3" placeholder="Ex: Ligou perguntando sobre a disponibilidade de anestesia para o mês de Maio..." required></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-primary">Adicionar ao Histórico</button>
            </div>
        </form>
    </div>
</div>
 
            <div class="mt-4 text-end">
		 <a href="editar_procura.php?id=<?= $p['id'] ?>" class="btn btn-warning"><i class="bi bi-pencil"></i> Editar Informações</a>
                <a href="gerar_contrato.php?id=<?= $p['id'] ?>" class="btn btn-success">Fechar Contrato</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>

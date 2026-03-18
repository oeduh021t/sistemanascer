<?php
include 'conexao.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$sql = "SELECT * FROM procuras WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) { die("Registro não encontrado."); }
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
</div>

<div class="content">
    <div class="mb-4 d-flex justify-content-between">
        <a href="procuras.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Voltar</a>
        <div class="gap-2 d-flex">
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditar">
                <i class="bi bi-pencil-square"></i> Editar Informações
            </button>
            <a href="gerar_contrato.php?id=<?= $p['id'] ?>" class="btn btn-success btn-sm">Fechar Contrato</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">Dados da Paciente</div>
                <div class="card-body">
                    <p><strong>Nome:</strong> <?= $p['nome_paciente'] ?></p>
                    <p><strong>CPF:</strong> <?= $p['cpf'] ?></p>
                    <p><strong>Telefone:</strong> <?= $p['telefone'] ?></p>
                    <p><strong>Semanas:</strong> <?= $p['semanas_gestacao'] ?> sem.</p>
                    <hr>
                    <p><strong>Follow-up:</strong> <?= $p['data_retorno'] ? date('d/m/Y', strtotime($p['data_retorno'])) : 'Não agendado' ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Histórico</div>
                <div class="card-body">
                    <div class="historico-box">
                         <?= nl2br(htmlspecialchars($p['historico_conversa'])) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square"></i> Editar Cadastro Completo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="atualizar_procura.php" method="POST">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Nome da Paciente</label>
                            <input type="text" name="nome_paciente" class="form-control" value="<?= $p['nome_paciente'] ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">CPF</label>
                            <input type="text" name="cpf" class="form-control" value="<?= $p['cpf'] ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Telefone</label>
                            <input type="text" name="telefone" class="form-control" value="<?= $p['telefone'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Médico Pré-Natal</label>
                            <input type="text" name="medico_prenatal" class="form-control" value="<?= $p['medico_prenatal'] ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status_negocio" class="form-select">
                                <option value="Em Aberto" <?= $p['status_negocio'] == 'Em Aberto' ? 'selected' : '' ?>>Em Aberto</option>
                                <option value="Fechado" <?= $p['status_negocio'] == 'Fechado' ? 'selected' : '' ?>>Fechado</option>
                                <option value="Perdido" <?= $p['status_negocio'] == 'Perdido' ? 'selected' : '' ?>>Perdido</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Semanas</label>
                            <input type="number" name="semanas_gestacao" class="form-control" value="<?= $p['semanas_gestacao'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-danger">Data Retorno</label>
                            <input type="date" name="data_retorno" class="form-control" value="<?= $p['data_retorno'] ?>">
                        </div>

                        <hr>
                        <h6 class="text-primary">Dados do Contrato</h6>

                        <div class="col-md-4">
                            <label class="form-label">Estado Civil</label>
                            <input type="text" name="estado_civil" class="form-control" value="<?= $p['estado_civil'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Profissão</label>
                            <input type="text" name="profissao" class="form-control" value="<?= $p['profissao'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">RG</label>
                            <input type="text" name="rg" class="form-control" value="<?= $p['rg'] ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Endereço Completo</label>
                            <textarea name="endereco" class="form-control" rows="2"><?= $p['endereco'] ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning fw-bold">Atualizar Informações</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

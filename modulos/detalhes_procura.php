<?php
include 'conexao.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// 1. Busca dados da paciente
$sql = "SELECT * FROM procuras WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) { die("Registro não encontrado."); }

// 2. BUSCA O HISTÓRICO NA TABELA NOVA
$sql_hist = "SELECT * FROM historico_atendimentos WHERE procura_id = :id ORDER BY data_registro DESC";
$stmt_hist = $pdo->prepare($sql_hist);
$stmt_hist->execute([':id' => $id]);
$historicos = $stmt_hist->fetchAll(PDO::FETCH_ASSOC);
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
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; border-left: 4px solid #3498db; }
        .content { flex: 1; margin-left: 250px; padding: 30px; width: calc(100% - 250px); }
        .card-header { font-weight: bold; }
        .historico-timeline { max-height: 400px; overflow-y: auto; padding-right: 10px; }
        /* Scrollbar estilizada para TI Analyst */
        .historico-timeline::-webkit-scrollbar { width: 6px; }
        .historico-timeline::-webkit-scrollbar-thumb { background-color: #3498db; border-radius: 10px; }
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
   <a href="agenda.php"><i class="bi bi-calendar-event"></i> Agenda do Dia</a>
</div>

<div class="content">
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'atualizado'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>Sucesso!</strong> As informações foram atualizadas.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <a href="procuras.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Voltar para Lista</a>
        <div class="gap-2 d-flex">
            <button class="btn btn-warning btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditar">
                <i class="bi bi-pencil-square"></i> Editar Informações
            </button>
            <a href="gerar_contrato.php?id=<?= $p['id'] ?>" class="btn btn-success btn-sm fw-bold shadow-sm">
                <i class="bi bi-file-earmark-check"></i> Fechar Contrato
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">Dados da Paciente</div>
                <div class="card-body">
                    <p class="mb-2"><strong>Nome:</strong> <?= $p['nome_paciente'] ?></p>
                    <p class="mb-2"><strong>CPF:</strong> <?= $p['cpf'] ?: '---' ?></p>
                    <p class="mb-2"><strong>Telefone:</strong> <?= $p['telefone'] ?></p>
                    <p class="mb-2"><strong>Status:</strong>
                        <span class="badge bg-<?= ($p['status_negocio'] == 'Fechado') ? 'success' : 'warning text-dark' ?>">
                            <?= $p['status_negocio'] ?>
                        </span>
                    </p>
                    <hr>
                    <p class="mb-0 text-danger fw-bold">
                        <i class="bi bi-calendar-event"></i> Follow-up:
                        <?= $p['data_retorno'] ? date('d/m/Y', strtotime($p['data_retorno'])) : 'Não agendado' ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-chat-left-text me-2"></i> Linha do Tempo de Atendimento
                </div>
                <div class="card-body">
                    <div class="historico-timeline">
                        <?php if (empty($historicos)): ?>
                            <p class="text-muted italic text-center py-3">Nenhuma interação registrada.</p>
                        <?php else: ?>
                            <?php foreach ($historicos as $h): ?>
                                <div class="mb-3 p-3 border-start border-4 border-primary bg-light rounded shadow-sm">
                                    <div class="d-flex justify-content-between mb-1">
                                        <small class="text-primary fw-bold">
                                            <i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($h['data_registro'])) ?>
                                        </small>
                                        <small class="text-muted">
                                            <i class="bi bi-clock"></i> <?= date('H:i', strtotime($h['data_registro'])) ?>
                                        </small>
                                    </div>
                                    <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($h['mensagem']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <hr>
                    <form action="adicionar_historico.php" method="POST">
                         <input type="hidden" name="id" value="<?= $p['id'] ?>">
                         <textarea name="nova_anotacao" class="form-control mb-2" rows="3" required placeholder="Registrar nova interação (Ligação, WhatsApp, Visita)..."></textarea>
                         <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-sm px-4">Salvar Anotação</button>
                         </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square"></i> Editar Cadastro Integral</h5>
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
                            <label class="form-label fw-bold">Médico Pré-Natal</label>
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
                            <label class="form-label fw-bold text-danger">Data Retorno (Follow-up)</label>
                            <input type="date" name="data_retorno" class="form-control" value="<?= $p['data_retorno'] ?>">
                        </div>
                        <hr>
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
                            <input type="text" name="endereco" class="form-control" value="<?= $p['endereco'] ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning fw-bold px-4">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

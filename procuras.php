<?php 
include 'conexao.php'; 

// Lógica de Busca
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';
$sql = "SELECT * FROM procuras WHERE nome_paciente LIKE :busca OR telefone LIKE :busca ORDER BY data_registro DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':busca' => "%$busca%"]);
$resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>HMDL - Registro de Procuras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { display: flex; min-height: 100vh; background-color: #f4f7f6; margin: 0; }
        .sidebar { width: 250px; background: #2c3e50; color: white; position: fixed; height: 100%; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; border-left: 4px solid #3498db; }
        .content { flex: 1; margin-left: 250px; padding: 30px; width: calc(100% - 250px); }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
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
    <a href="#"><i class="bi bi-currency-dollar"></i> Financeiro</a>
    <hr>
    <a href="#"><i class="bi bi-gear"></i> Configurações</a>
</div>

<div class="content">
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'sucesso'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" id="success-alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>Sucesso!</strong> Cadastro realizado com sucesso.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-person-lines-fill"></i> Atendimentos e Procuras</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNovo">
            <i class="bi bi-plus-lg"></i> Novo Registro
        </button>
    </div>

    <div class="card p-4 mb-4">
        <form method="GET" class="row g-2">
            <div class="col-md-10">
                <input type="text" name="busca" class="form-control" placeholder="Buscar por nome ou telefone..." value="<?= htmlspecialchars($busca) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search"></i> Filtrar</button>
            </div>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Data</th>
                        <th>Paciente</th>
                        <th>Contato</th>
                        <th>Status</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados as $row): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($row['data_registro'])) ?></td>
                        <td><strong><?= $row['nome_paciente'] ?></strong></td>
                        <td><?= $row['telefone'] ?></td>
                        <td>
                            <?php $cor = ($row['status_negocio'] == 'Fechado') ? 'success' : (($row['status_negocio'] == 'Perdido') ? 'danger' : 'warning text-dark'); ?>
                            <span class="badge bg-<?= $cor ?>"><?= $row['status_negocio'] ?></span>
                        </td>
                        <td class="text-center">
                          <a href="detalhes_procura.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i> Detalhes
                          </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalNovo" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Novo Registro de Procura</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="salvar_procura.php" method="POST">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Nome da Paciente</label>
                            <input type="text" name="nome_paciente" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Telefone</label>
                            <input type="text" name="telefone" class="form-control" required>
                        </div>

			<div class="col-md-4">
    <label class="form-label fw-bold">Telefone</label>
    <input type="text" name="telefone" class="form-control" required placeholder="(21) 99999-9999">
</div>
<div class="col-md-4">
    <label class="form-label fw-bold">CPF</label>
    <input type="text" name="cpf" class="form-control" placeholder="000.000.000-00">
</div>

                        <div class="col-md-6">
                            <label class="form-label">Médico Pré-Natal</label>
                            <input type="text" name="medico_prenatal" class="form-control" placeholder="Ex: Dr. Silva">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Como nos conheceu? (Origem)</label>
                            <select name="origem_contato" class="form-control">
                                <option value="">Selecione...</option>
                                <option value="Instagram">Instagram</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Indicação">Indicação</option>
                                <option value="Balcão">Passante / Balcão</option>
                                <option value="Outros">Outros</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Semanas de Gestação</label>
                            <input type="number" name="semanas_gestacao" class="form-control">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Status Inicial</label>
                            <select name="status_negocio" class="form-control">
                                <option value="Em Aberto">Em Aberto / Interessada</option>
                                <option value="Fechado">Contrato Fechado</option>
                                <option value="Perdido">Desistiu / Perda</option>
                            </select>
                        </div>

                        <hr class="my-3">
                        <h6 class="text-primary fw-bold">Dados Complementares (Para o Contrato)</h6>

                        <div class="col-md-4">
                            <label class="form-label">Estado Civil</label>
                            <select name="estado_civil" class="form-control">
                                <option value="">Selecione...</option>
                                <option value="Solteira">Solteira</option>
                                <option value="Casada">Casada</option>
                                <option value="União Estável">União Estável</option>
                                <option value="Divorciada">Divorciada</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Profissão</label>
                            <input type="text" name="profissao" class="form-control" placeholder="Ex: Enfermeira">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">RG</label>
                            <input type="text" name="rg" class="form-control">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Endereço Completo</label>
                            <input type="text" name="endereco" class="form-control" placeholder="Rua, número, bairro, cidade...">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Relato do Atendimento (Histórico)</label>
                            <textarea name="historico_conversa" class="form-control" rows="4" placeholder="Ex: Chorou desconto para manter valor de 2025..."></textarea>
                        </div>

<div class="mb-3">
    <label class="form-label fw-bold">Data para Próximo Contato (Follow-up)</label>
    <input type="date" name="data_retorno" class="form-control">
</div>
                    </div> </div> <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success px-4">Salvar Atendimento</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Fecha o alerta automaticamente após 4 segundos
    setTimeout(function() {
        let alertNode = document.getElementById('success-alert');
        if (alertNode) {
            let bsAlert = new bootstrap.Alert(alertNode);
            bsAlert.close();
        }
    }, 4000);
</script>

</body>
</html>

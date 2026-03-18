<?php
// Lógica de Busca
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';
$sql = "SELECT * FROM procuras WHERE nome_paciente LIKE :busca OR telefone LIKE :busca ORDER BY data_registro DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':busca' => "%$busca%"]);
$resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
    .modal-dialog-scrollable .modal-content { max-height: 95vh; }
    .modal-body { overflow-y: auto !important; padding: 20px; }
    /* Realce para o campo preenchido automaticamente via Agenda */
    .field-highlight { background-color: #fff3cd !important; border-color: #ffc107 !important; font-weight: bold; }
</style>

<div class="container-fluid">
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
       <form method="GET" action="index.php" class="row g-2">
            <input type="hidden" name="p" value="procuras">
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
                        <th>Data Registro</th>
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
                        <td><strong><?= htmlspecialchars($row['nome_paciente']) ?></strong></td>
                        <td><?= htmlspecialchars($row['telefone']) ?></td>
                        <td>
                            <?php $cor = ($row['status_negocio'] == 'Fechado') ? 'success' : (($row['status_negocio'] == 'Perdido') ? 'danger' : 'warning text-dark'); ?>
                            <span class="badge bg-<?= $cor ?>"><?= $row['status_negocio'] ?></span>
                        </td>
                        <td class="text-center">
                            <?php 
                            // FLUXO DE AGENDAMENTO RÁPIDO (Vindo da Agenda)
                            if (isset($_GET['acao']) && $_GET['acao'] == 'agendar' && isset($_GET['data'])): 
                                $dataAgendar = $_GET['data'];
                            ?>
                                <a href="modulos/agendar_rapido.php?id=<?= $row['id'] ?>&data=<?= $dataAgendar ?>" class="btn btn-sm btn-success fw-bold shadow-sm">
                                    <i class="bi bi-calendar-plus"></i> Confirmar para <?= date('d/m', strtotime($dataAgendar)) ?>
                                </a>
                            <?php else: ?>
                                <a href="index.php?p=detalhes_procura&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i> Detalhes
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($resultados)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Nenhum registro encontrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalNovo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Novo Registro de Procura</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="salvar_procura.php" method="POST">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Nome da Paciente</label>
                            <input type="text" name="nome_paciente" class="form-control" placeholder="Nome completo" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Telefone</label>
                            <input type="text" name="telefone" id="tel_mask" class="form-control" placeholder="(21) 99999-9999" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">CPF</label>
                            <input type="text" name="cpf" id="cpf_mask" class="form-control" placeholder="000.000.000-00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Médico Pré-Natal</label>
                            <input type="text" name="medico_prenatal" class="form-control" placeholder="Ex: Dr. Silva">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Origem</label>
                            <select name="origem_contato" class="form-select">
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
                            <select name="status_negocio" class="form-select">
                                <option value="Em Aberto">Em Aberto / Interessada</option>
                                <option value="Fechado">Contrato Fechado</option>
                                <option value="Perdido">Desistiu / Perda</option>
                            </select>
                        </div>
                        <hr class="my-2">
                        <div class="col-md-4">
                            <label class="form-label">Estado Civil</label>
                            <select name="estado_civil" class="form-select">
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
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-danger">Data de Próximo Contato (Follow-up)</label>
                            <input type="date" name="data_retorno" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Relato Inicial</label>
                            <textarea name="historico_conversa" class="form-control" rows="3" placeholder="Resumo do primeiro contato..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success px-4">Salvar Atendimento</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Fechar alerta automaticamente
    setTimeout(function() {
        let alertNode = document.getElementById('success-alert');
        if (alertNode) {
            let bsAlert = new bootstrap.Alert(alertNode);
            bsAlert.close();
        }
    }, 4000);

    // MÁSCARAS EM TEMPO REAL
    const aplicarMascaraLocal = (id, regex, pattern) => {
        const field = document.getElementById(id);
        if(field) {
            field.addEventListener('input', (e) => {
                let x = e.target.value.replace(/\D/g, '').match(regex);
                if (x) {
                    e.target.value = !x[2] ? x[1] : pattern(x);
                }
            });
        }
    };

    aplicarMascaraLocal('tel_mask', /(\d{0,2})(\d{0,5})(\d{0,4})/, x => `(${x[1]}) ${x[2]}${x[3] ? '-' + x[3] : ''}`);
    aplicarMascaraLocal('cpf_mask', /(\d{0,3})(\d{0,3})(\d{0,3})(\d{0,2})/, x => x[1] + (x[2] ? '.' + x[2] : '') + (x[3] ? '.' + x[3] : '') + (x[4] ? '-' + x[4] : ''));
</script>

<?php if (isset($_GET['acao']) && $_GET['acao'] == 'novo' && isset($_GET['data'])): ?>
<script>
    window.addEventListener('load', function() {
        var modalElem = document.getElementById('modalNovo');
        if (modalElem) {
            var modalCadastro = new bootstrap.Modal(modalElem);
            modalCadastro.show();

            const dataVinda = "<?= $_GET['data'] ?>";
            const campoData = document.querySelector('input[name="data_retorno"]');
            if (campoData) {
                campoData.value = dataVinda;
                campoData.classList.add('field-highlight');
            }
        }
    });
</script>
<?php endif; ?>

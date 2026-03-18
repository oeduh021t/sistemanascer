<?php
// Captura o ID da URL e busca no banco
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM procuras WHERE id = :id");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) {
    echo "<div class='alert alert-danger'>Paciente não encontrada no sistema HMDL.</div>";
    exit;
}

// Função auxiliar para exibir campos vazios com elegância
function exibir($valor) {
    return !empty($valor) ? htmlspecialchars($valor) : '<span class="text-muted italic">Não informado</span>';
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0"><i class="bi bi-person-bounding-box text-primary"></i> <?= htmlspecialchars($p['nome_paciente']) ?></h2>
            <small class="text-muted">Registrada em: <?= date('d/m/Y H:i', strtotime($p['data_registro'])) ?></small>
        </div>
        <div class="text-end">
            <span class="badge p-2 px-3 bg-<?= ($p['status_negocio'] == 'Fechado') ? 'success' : (($p['status_negocio'] == 'Perdido') ? 'danger' : 'warning text-dark') ?>">
                Status: <?= $p['status_negocio'] ?>
            </span>
            <div class="mt-2">
                <a href="index.php?p=pacientes" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Voltar</a>
            </div>
        </div>
    </div>

    <ul class="nav nav-tabs mb-4 border-0 shadow-sm bg-white p-2 rounded" id="pacienteTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active fw-bold" id="dados-tab" data-bs-toggle="tab" data-bs-target="#dados" type="button"><i class="bi bi-card-text"></i> Dados Completos</button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-bold" id="historico-tab" data-bs-toggle="tab" data-bs-target="#historico" type="button"><i class="bi bi-chat-dots"></i> Histórico</button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-bold text-danger" id="anexos-tab" data-bs-toggle="tab" data-bs-target="#anexos" type="button"><i class="bi bi-paperclip"></i> Documentos</button>
        </li>
    </ul>

    <div class="tab-content card shadow-sm border-0 p-4" id="pacienteTabContent">

        <div class="tab-pane fade show active" id="dados" role="tabpanel">
            <h5 class="text-primary mb-3"><i class="bi bi-person-vcard"></i> Identificação e Profissional</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label text-muted small d-block mb-0">Nome Completo</label>
                    <span class="fw-bold"><?= htmlspecialchars($p['nome_paciente']) ?></span>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-muted small d-block mb-0">CPF</label>
                    <span><?= exibir($p['cpf']) ?></span>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-muted small d-block mb-0">RG</label>
                    <span><?= exibir($p['rg']) ?></span>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-muted small d-block mb-0">Nacionalidade</label>
                    <span><?= exibir($p['nacionalidade']) ?></span>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-muted small d-block mb-0">Estado Civil</label>
                    <span><?= exibir($p['estado_civil']) ?></span>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small d-block mb-0">Profissão</label>
                    <span><?= exibir($p['profissao']) ?></span>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small d-block mb-0">Atendente Responsável</label>
                    <span class="badge bg-light text-dark border"><?= exibir($p['atendente_responsavel']) ?></span>
                </div>
            </div>

            <h5 class="text-primary mb-3"><i class="bi bi-heart-pulse"></i> Contato e Saúde</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label text-muted small d-block mb-0">Telefone / WhatsApp</label>
                    <span class="fw-bold text-success"><i class="bi bi-whatsapp"></i> <?= exibir($p['telefone']) ?></span>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small d-block mb-0">E-mail</label>
                    <span><?= exibir($p['email']) ?></span>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-muted small d-block mb-0">Semanas de Gestação</label>
                    <span class="badge bg-info text-dark fs-6"><?= $p['semanas_gestacao'] ?> semanas</span>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-muted small d-block mb-0">Médico Pré-Natal</label>
                    <span><?= exibir($p['medico_prenatal']) ?></span>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-muted small d-block mb-0">Origem do Contato</label>
                    <span><?= exibir($p['origem_contato']) ?></span>
                </div>
            </div>

            <h5 class="text-primary mb-3"><i class="bi bi-geo-alt"></i> Localização</h5>
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="form-label text-muted small d-block mb-0">CEP</label>
                    <span><?= exibir($p['cep']) ?></span>
                </div>
                <div class="col-md-10">
                    <label class="form-label text-muted small d-block mb-0">Endereço Completo</label>
                    <span><?= exibir($p['endereco']) ?></span>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="historico" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 text-primary"><i class="bi bi-clock-history"></i> Linha do Tempo de Atendimento</h5>
                <button class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNovoHistorico">
                    <i class="bi bi-plus-lg"></i> Novo Registro
                </button>
            </div>

            <div class="timeline-scroll p-2" style="max-height: 600px; overflow-y: auto;">
                <?php
                $stmtHist = $pdo->prepare("SELECT * FROM historico_atendimentos WHERE procura_id = :pid ORDER BY data_registro DESC");
                $stmtHist->execute([':pid' => $id]);
                $historicos = $stmtHist->fetchAll(PDO::FETCH_ASSOC);

                if ($historicos):
                    foreach ($historicos as $h):
                ?>
                    <div class="card mb-3 border-0 shadow-sm border-start border-4 border-primary">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-dark">
                                    <i class="bi bi-person-badge me-1"></i> <?= htmlspecialchars($h['usuario_nome'] ?? 'Sistema') ?>
                                </span>
                                <div class="text-end">
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($h['data_registro'])) ?>
                                    </span>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-clock"></i> <?= date('H:i', strtotime($h['data_registro'])) ?>
                                    </span>
                                </div>
                            </div>
                            <p class="mb-0 text-secondary" style="white-space: pre-wrap;"><?= htmlspecialchars($h['mensagem']) ?></p>
                        </div>
                    </div>
                <?php
                    endforeach;
                else:
                    echo '<div class="text-center py-5 text-muted">
                            <i class="bi bi-chat-left-dots fs-1 d-block mb-2"></i>
                            Ainda não há registros no prontuário desta paciente.
                          </div>';
                endif;
                ?>
            </div>
        </div>

        <div class="tab-pane fade" id="anexos" role="tabpanel">
            <h5 class="border-bottom pb-3 mb-4 text-danger"><i class="bi bi-file-earmark-pdf"></i> Gerenciamento de Documentos</h5>
            
            <div class="row g-4">
                <?php 
                $tipos_docs = [
                    'Contrato' => 'Contrato Assinado',
                    'Identidade' => 'RG / CNH',
                    'Residencia' => 'Comp. de Residência',
                    'Exames' => 'Exames / Laudos'
                ];

                foreach($tipos_docs as $chave => $label): 
                    $stmtAnexo = $pdo->prepare("SELECT * FROM anexos_pacientes WHERE procura_id = :pid AND tipo_documento = :tipo LIMIT 1");
                    $stmtAnexo->execute([':pid' => $id, ':tipo' => $chave]);
                    $anexo = $stmtAnexo->fetch(PDO::FETCH_ASSOC);
                ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-<?= $anexo ? 'success' : 'light' ?>">
                            <div class="card-body text-center d-flex flex-column">
                                <h6 class="fw-bold mb-3"><?= $label ?></h6>
                                
                                <?php if($anexo): ?>
                                    <div class="my-auto">
                                        <i class="bi bi-file-check-fill text-success fs-1"></i>
                                        <p class="small text-muted text-truncate mt-2" title="<?= $anexo['caminho_arquivo'] ?>"><?= $anexo['caminho_arquivo'] ?></p>
                                    </div>
                                    <div class="mt-3 d-grid gap-2">
                                        <a href="uploads/anexos/<?= $anexo['caminho_arquivo'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Abrir
                                        </a>
                                        <button onclick="removerAnexo(<?= $anexo['id'] ?>, '<?= $id ?>')" class="btn btn-sm btn-link text-danger p-0">Excluir</button>
                                    </div>
                                <?php else: ?>
                                    <div class="my-auto">
                                        <i class="bi bi-cloud-upload text-muted fs-1"></i>
                                        <p class="small text-muted mt-2">Pendente</p>
                                    </div>
                                    <form action="modulos/upload_anexo.php" method="POST" enctype="multipart/form-data" class="mt-3">
                                        <input type="hidden" name="procura_id" value="<?= $id ?>">
                                        <input type="hidden" name="tipo_documento" value="<?= $chave ?>">
                                        <div class="mb-2">
                                            <input type="file" name="arquivo" class="form-control form-control-sm" required>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-primary w-100">Anexar</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="modalNovoHistorico" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form action="modulos/salvar_historico.php" method="POST">
                <input type="hidden" name="procura_id" value="<?= $id ?>">
                
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i> Registrar Atendimento</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Registrado por:</label>
                        <div class="p-2 bg-light border rounded d-flex align-items-center">
                            <i class="bi bi-person-check-fill me-2 text-primary fs-5"></i>
                            <span class="fw-bold text-dark"><?= $_SESSION['nome'] ?></span>
                        </div>
                        <input type="hidden" name="usuario_nome" value="<?= $_SESSION['nome'] ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Descrição da Interação</label>
                        <textarea 
                            name="mensagem" 
                            class="form-control border-primary-subtle" 
                            rows="5" 
                            required 
                            placeholder="Descreva detalhadamente o que foi conversado ou realizado com a paciente..."
                        ></textarea>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                        <i class="bi bi-save me-1"></i> Salvar no Prontuário
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function removerAnexo(idAnexo, idPaciente) {
    if(confirm("Deseja realmente excluir este documento?")) {
        window.location.href = `modulos/remover_anexo.php?id=${idAnexo}&paciente=${idPaciente}`;
    }
}
</script>

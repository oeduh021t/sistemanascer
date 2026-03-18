<?php
// 1. Busca TODAS as pacientes e tenta encontrar um contrato vinculado (LEFT JOIN)
$sql = "SELECT 
            p.id AS procura_id, 
            p.nome_paciente, 
            p.status_negocio, 
            p.data_registro,
            c.id AS contrato_id,
            c.data_geracao,
            c.valor_total,
            c.qtd_parcelas,
            c.usuario_nome
        FROM procuras p
        LEFT JOIN contratos_gerados c ON p.id = c.procura_id
        WHERE p.status_negocio != 'Perdido' 
        ORDER BY p.data_registro DESC";

$todos_registros = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// 2. Separação por status de negócio (A regra de ouro da HMDL)
$fechados = array_filter($todos_registros, fn($r) => $r['status_negocio'] == 'Fechado');
$em_aberto = array_filter($todos_registros, fn($r) => $r['status_negocio'] != 'Fechado');
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0 text-dark"><i class="bi bi-file-earmark-medical text-primary"></i> Gestão de Contratos</h2>
            <small class="text-muted">Listagem proativa de todas as pacientes em negociação</small>
        </div>
    </div>

    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-aberto">
                <i class="bi bi-clock-history me-1"></i> Em Aberto 
                <span class="badge bg-warning text-dark ms-1"><?= count($em_aberto) ?></span>
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-fechados">
                <i class="bi bi-check-circle-fill me-1"></i> Fechados 
                <span class="badge bg-success ms-1"><?= count($fechados) ?></span>
            </button>
        </li>
    </ul>

    <div class="tab-content card shadow-sm p-3 border-0">
        <div class="tab-pane fade show active" id="tab-aberto">
            <?php renderTabelaContratos($em_aberto); ?>
        </div>

        <div class="tab-pane fade" id="tab-fechados">
            <?php renderTabelaContratos($fechados); ?>
        </div>
    </div>
</div>

<?php
/**
 * Função auxiliar para renderizar a tabela de contratos com lógica de geração
 */
function renderTabelaContratos($lista) {
    if (empty($lista)) {
        echo '<div class="text-center py-5 text-muted">
                <i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>
                Nenhuma paciente encontrada nesta categoria.
              </div>';
        return;
    }
    ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Paciente</th>
                    <th>Status Documento</th>
                    <th>Data Geração</th>
                    <th>Valor do Plano</th>
                    <th>Atendente</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lista as $c): ?>
                <tr>
                    <td>
                        <span class="d-block fw-bold text-dark"><?= htmlspecialchars($c['nome_paciente']) ?></span>
                        <small class="text-muted" style="font-size: 0.75rem;">Cadastrada: <?= date('d/m/Y', strtotime($c['data_registro'])) ?></small>
                    </td>
                    <td>
                        <?php if ($c['contrato_id']): ?>
                            <span class="badge bg-info text-dark border-info"><i class="bi bi-file-earmark-check"></i> Redigido</span>
                        <?php else: ?>
                            <span class="badge bg-light text-muted border"><i class="bi bi-file-earmark-plus"></i> Não Iniciado</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($c['data_geracao']): ?>
                            <i class="bi bi-calendar3 small me-1"></i> <?= date('d/m/Y', strtotime($c['data_geracao'])) ?><br>
                            <small class="text-muted"><?= date('H:i', strtotime($c['data_geracao'])) ?></small>
                        <?php else: ?>
                            <span class="text-muted small">---</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="fw-bold <?= $c['valor_total'] ? 'text-primary' : 'text-muted' ?>">
                            <?= $c['valor_total'] ? 'R$ ' . number_format($c['valor_total'], 2, ',', '.') : 'A definir' ?>
                        </span>
                        <?php if($c['qtd_parcelas']): ?>
                            <br><small class="text-muted"><?= $c['qtd_parcelas'] ?>x parcelas</small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <small class="fw-bold"><i class="bi bi-person-fill small"></i> <?= htmlspecialchars($c['usuario_nome'] ?? 'Aguardando') ?></small>
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <?php if ($c['contrato_id']): ?>
                                <a href="modulos/gerar_contrato.php?id=<?= $c['procura_id'] ?>" class="btn btn-sm btn-primary" title="Editar Contrato">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </a>
                            <?php else: ?>
                                <a href="modulos/gerar_contrato.php?id=<?= $c['procura_id'] ?>" class="btn btn-sm btn-outline-success" title="Gerar Contrato Agora">
                                    <i class="bi bi-plus-lg"></i> Gerar
                                </a>
                            <?php endif; ?>
                            
                            <a href="index.php?p=detalhes_paciente&id=<?= $c['procura_id'] ?>" class="btn btn-sm btn-outline-secondary" title="Ver Prontuário">
                                <i class="bi bi-person-vcard"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php } ?>

<?php
// Não precisa de include conexao aqui porque o index.php já incluiu
// LÓGICA DE DADOS DO DASHBOARD
$stmtP = $pdo->query("SELECT COUNT(*) FROM procuras WHERE MONTH(data_registro) = MONTH(NOW()) AND YEAR(data_registro) = YEAR(NOW())");
$procurasMes = $stmtP->fetchColumn();

$stmtC = $pdo->query("SELECT COUNT(*) FROM procuras WHERE status_negocio = 'Fechado' AND MONTH(data_registro) = MONTH(NOW())");
$contratosFechados = $stmtC->fetchColumn();

$stmtF = $pdo->query("SELECT COUNT(*) FROM procuras WHERE status_negocio = 'Em Aberto' AND data_retorno <= CURDATE()");
$followUps = $stmtF->fetchColumn();

$stmtListaFollow = $pdo->query("SELECT id, nome_paciente, telefone, data_retorno
                                FROM procuras
                                WHERE status_negocio = 'Em Aberto'
                                AND data_retorno <= CURDATE()
                                ORDER BY data_retorno ASC
                                LIMIT 5");
$listaFollow = $stmtListaFollow->fetchAll(PDO::FETCH_ASSOC);
?>

<header class="d-flex justify-content-between align-items-center mb-4">
    <h2>Bem-vindo, Eduardo</h2>
    <span class="badge bg-white text-dark shadow-sm p-2"><?php echo date('d/m/Y'); ?></span>
</header>

<div class="row">
    <div class="col-md-4">
        <div class="card bg-primary text-white mb-4 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6>Procuras do Mês</h6>
                    <h3><?= str_pad($procurasMes, 2, "0", STR_PAD_LEFT); ?></h3>
                </div>
                <i class="bi bi-graph-up-arrow fs-1 opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success text-white mb-4 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6>Contratos Fechados</h6>
                    <h3><?= str_pad($contratosFechados, 2, "0", STR_PAD_LEFT); ?></h3>
                </div>
                <i class="bi bi-check-circle fs-1 opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning text-dark mb-4 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6>Follow-ups (Pendente)</h6>
                    <h3><?= str_pad($followUps, 2, "0", STR_PAD_LEFT); ?></h3>
                </div>
                <i class="bi bi-bell fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row mt-2">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary"><i class="bi bi-telephone-outbound me-2"></i> Contatos Prioritários para Hoje</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Paciente</th>
                                <th>Contato</th>
                                <th>Data Programada</th>
                                <th class="text-end">Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($listaFollow) > 0): ?>
                                <?php foreach ($listaFollow as $f): ?>
                                <tr>
                                    <td><strong><?= $f['nome_paciente'] ?></strong></td>
                                    <td><?= $f['telefone'] ?></td>
                                    <td>
                                        <span class="badge bg-danger">
                                            <?= date('d/m/Y', strtotime($f['data_retorno'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        
				    <a href="index.php?p=detalhes_procura&id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-primary">
                                       Ver Detalhes
                                    </a>                                   
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-emoji-smile fs-1 d-block mb-2"></i>
                                        Nenhum follow-up pendente para hoje!
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

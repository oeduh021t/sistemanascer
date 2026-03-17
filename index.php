<?php 
include 'conexao.php'; 

// --- LÓGICA DE DADOS ---

// 1. Total de Procuras no mês atual
$stmtP = $pdo->query("SELECT COUNT(*) FROM procuras WHERE MONTH(data_registro) = MONTH(NOW()) AND YEAR(data_registro) = YEAR(NOW())");
$procurasMes = $stmtP->fetchColumn();

// 2. Contratos Fechados no mês
$stmtC = $pdo->query("SELECT COUNT(*) FROM procuras WHERE status_negocio = 'Fechado' AND MONTH(data_registro) = MONTH(NOW())");
$contratosFechados = $stmtC->fetchColumn();

// 3. Follow-ups (Total pendente hoje ou atrasado)
$stmtF = $pdo->query("SELECT COUNT(*) FROM procuras WHERE status_negocio = 'Em Aberto' AND data_retorno <= CURDATE()");
$followUps = $stmtF->fetchColumn();

// 4. Busca a lista detalhada para a tabela (Limite de 5 para não poluir a home)
$stmtListaFollow = $pdo->query("SELECT id, nome_paciente, telefone, data_retorno 
                                FROM procuras 
                                WHERE status_negocio = 'Em Aberto' 
                                AND data_retorno <= CURDATE() 
                                ORDER BY data_retorno ASC 
                                LIMIT 5");
$listaFollow = $stmtListaFollow->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Maternidade - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { display: flex; min-height: 100vh; background-color: #f4f7f6; margin: 0; }
        .sidebar { width: 250px; background: #2c3e50; color: white; position: fixed; height: 100%; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; border-left: 4px solid #3498db; }
        .content { flex: 1; margin-left: 250px; padding: 30px; width: calc(100% - 250px); }
        .card { border: none; transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="p-4 text-center">
        <h4>HMDL</h4>
        <small>Sistema Maternidade</small>
    </div>
    <hr>
    <a href="index.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="procuras.php"><i class="bi bi-person-search"></i> Registro de Procuras</a>
    <a href="#"><i class="bi bi-file-earmark-text"></i> Contratos</a>
    <a href="#"><i class="bi bi-currency-dollar"></i> Financeiro</a>
    <hr>
    <a href="#"><i class="bi bi-gear"></i> Configurações</a>
</div>

<div class="content">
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
                                            <a href="detalhes_procura.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-primary">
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

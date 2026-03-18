<?php
// Lógica de Busca para o módulo de Pacientes
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';
$sql = "SELECT * FROM procuras 
        WHERE (nome_paciente LIKE :busca OR cpf LIKE :busca) 
        ORDER BY nome_paciente ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':busca' => "%$busca%"]);
$pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people-fill text-primary"></i> Gestão de Pacientes</h2>
    </div>

    <div class="card p-3 mb-4 shadow-sm border-0">
        <form method="GET" action="index.php" class="row g-2">
            <input type="hidden" name="p" value="pacientes">
            <div class="col-md-10">
                <input type="text" name="busca" class="form-control" placeholder="Buscar por nome ou CPF..." value="<?= htmlspecialchars($busca) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filtrar</button>
            </div>
        </form>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nome da Paciente</th>
                        <th>CPF</th>
                        <th>Telefone</th>
                        <th>Status Contratual</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pacientes as $row): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['nome_paciente']) ?></strong></td>
                        <td><?= htmlspecialchars($row['cpf'] ?: '---') ?></td>
                        <td><?= htmlspecialchars($row['telefone']) ?></td>
                        <td>
                            <?php 
                                $status = $row['status_negocio'];
                                $cor = ($status == 'Fechado') ? 'success' : (($status == 'Perdido') ? 'danger' : 'info');
                            ?>
                            <span class="badge bg-<?= $cor ?>"><?= $status ?></span>
                        </td>
                        <td class="text-center">
                            <a href="index.php?p=detalhes_paciente&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-folder2-open"></i> Abrir Prontuário
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($pacientes)): ?>
                        <tr><td colspan="5" class="text-center py-4">Nenhuma paciente encontrada.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

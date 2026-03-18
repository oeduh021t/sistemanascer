<?php 
include 'conexao.php'; 

// Lógica de Busca
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';

$sql = "SELECT * FROM procuras 
        WHERE nome_paciente LIKE :busca 
        OR telefone LIKE :busca 
        ORDER BY data_registro DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':busca' => "%$busca%"]);
$resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Maternidade - Lista de Procuras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Maternidade - Gestão de Atendimento</a>
        <a href="index.php" class="btn btn-light btn-sm">Novo Registro</a>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-4">Procuras Registradas</h4>

            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-10">
                    <input type="text" name="busca" class="form-control" placeholder="Buscar por nome ou telefone..." value="<?php echo htmlspecialchars($busca); ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">Buscar</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Data</th>
                            <th>Paciente</th>
                            <th>Contato</th>
                            <th>Semanas</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($resultados) > 0): ?>
                            <?php foreach ($resultados as $row): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($row['data_registro'])); ?></td>
                                    <td><strong><?php echo $row['nome_paciente']; ?></strong></td>
                                    <td><?php echo $row['telefone']; ?></td>
                                    <td><?php echo $row['semanas_gestacao']; ?> sem.</td>
                                    <td>
                                        <?php 
                                            $classe = $row['status_negocio'] == 'Fechado' ? 'bg-success' : ($row['status_negocio'] == 'Perdido' ? 'bg-danger' : 'bg-warning text-dark');
                                        ?>
                                        <span class="badge <?php echo $classe; ?>"><?php echo $row['status_negocio']; ?></span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info text-white" title="<?php echo htmlspecialchars($row['historico_conversa']); ?>" onclick="alert('Histórico: <?php echo addslashes($row['historico_conversa']); ?>')">
                                            <i class="bi bi-chat-left-dots"></i> Ver Relato
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Nenhum registro encontrado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<?php include 'conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistama Maternidade - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { display: flex; min-height: 100vh; background-color: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; transition: all 0.3s; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; border-left: 4px solid #3498db; }
        .content { flex: 1; padding: 20px; }
        .card-header { font-weight: bold; }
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
        <span class="badge bg-secondary"><?php echo date('d/m/Y'); ?></span>
    </header>

    <div class="row">
        <div class="col-md-4">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Procuras do Mês</h6>
                        <h3>24</h3>
                    </div>
                    <i class="bi bi-graph-up-arrow fs-1"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white mb-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Contratos Fechados</h6>
                        <h3>12</h3>
                    </div>
                    <i class="bi bi-check-circle fs-1"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark mb-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Follow-ups (Hoje)</h6>
                        <h3>05</h3>
                    </div>
                    <i class="bi bi-bell fs-1"></i>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

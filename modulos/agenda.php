<?php
include 'conexao.php';

// Busca agendamentos de hoje em diante
$sql = "SELECT a.*, p.nome_paciente, p.telefone 
        FROM agenda a 
        JOIN procuras p ON a.procura_id = p.id 
        WHERE a.status = 'Pendente' 
        ORDER BY a.data_agendamento ASC";
$stmt = $pdo->query($sql);
$agendamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agenda HMDL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { display: flex; background-color: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; position: fixed; height: 100%; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; }
        .content { flex: 1; margin-left: 250px; padding: 30px; }
        .card-agendamento { border-left: 5px solid #e74c3c; }
        .hoje { border-left-color: #2ecc71 !important; background-color: #f0fff4; }
    </style>
</head>
<body>
    <div class="content">
        <h2 class="mb-4"><i class="bi bi-calendar-check text-primary"></i> Próximos Compromissos</h2>
        
        <div class="row">
            <?php if(empty($agendamentos)): ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-calendar-x fs-1 text-muted"></i>
                    <p class="text-muted">Nenhum compromisso agendado no momento.</p>
                </div>
            <?php endif; ?>

            <?php foreach($agendamentos as $ag): 
                $data_formatada = date('d/m/Y', strtotime($ag['data_agendamento']));
                $hora_formatada = date('H:i', strtotime($ag['data_agendamento']));
                $is_hoje = ($data_formatada == date('d/m/Y')) ? 'hoje' : '';
            ?>
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm card-agendamento <?= $is_hoje ?>">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5 class="card-title mb-1"><?= $ag['nome_paciente'] ?></h5>
                                <span class="badge <?= $is_hoje ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= $data_formatada ?> às <?= $hora_formatada ?>
                                </span>
                            </div>
                            <p class="card-text text-primary fw-bold mb-1"><?= $ag['titulo'] ?></p>
                            <p class="card-text small text-muted"><?= $ag['descricao'] ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <a href="https://wa.me/55<?= preg_replace('/\D/', '', $ag['telefone']) ?>" target="_blank" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-whatsapp"></i> Lembrar
                                </a>
                                <div>
                                    <a href="detalhes_procura.php?id=<?= $ag['procura_id'] ?>" class="btn btn-sm btn-outline-info">Ver Prontuário</a>
                                    <button class="btn btn-sm btn-success">Concluir</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>

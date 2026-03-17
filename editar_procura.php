<?php 
include 'conexao.php'; 

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM procuras WHERE id = :id");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) { die("Registro não encontrado."); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Cadastro - <?= $p['nome_paciente'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { display: flex; background-color: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; position: fixed; height: 100%; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; }
        .content { flex: 1; margin-left: 250px; padding: 30px; }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="p-4 text-center"><h4>HMDL</h4></div>
    <hr>
    <a href="procuras.php"><i class="bi bi-arrow-left"></i> Voltar</a>
</div>

<div class="content">
    <h2><i class="bi bi-pencil-square"></i> Editar Cadastro da Paciente</h2>
    <hr>
    
    <div class="card shadow-sm p-4">
        <form action="atualizar_procura.php" method="POST">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nome da Paciente</label>
                    <input type="text" name="nome_paciente" class="form-control" value="<?= $p['nome_paciente'] ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="telefone" class="form-control" value="<?= $p['telefone'] ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Semanas</label>
                    <input type="number" name="semanas_gestacao" class="form-control" value="<?= $p['semanas_gestacao'] ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Médico Pré-Natal</label>
                    <input type="text" name="medico_prenatal" class="form-control" value="<?= $p['medico_prenatal'] ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Origem do Contato</label>
                    <select name="origem_contato" class="form-control">
                        <option value="Instagram" <?= $p['origem_contato'] == 'Instagram' ? 'selected' : '' ?>>Instagram</option>
                        <option value="Indicação" <?= $p['origem_contato'] == 'Indicação' ? 'selected' : '' ?>>Indicação</option>
                        <option value="Balcão" <?= $p['origem_contato'] == 'Balcão' ? 'selected' : '' ?>>Balcão</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status_negocio" class="form-control">
                        <option value="Em Aberto" <?= $p['status_negocio'] == 'Em Aberto' ? 'selected' : '' ?>>Em Aberto</option>
                        <option value="Fechado" <?= $p['status_negocio'] == 'Fechado' ? 'selected' : '' ?>>Fechado</option>
                        <option value="Perdido" <?= $p['status_negocio'] == 'Perdido' ? 'selected' : '' ?>>Perdido</option>
                    </select>
                </div>

                <hr>
                <h5>Dados para o Contrato</h5>
                
                <div class="col-md-4">
                    <label class="form-label">Estado Civil</label>
                    <input type="text" name="estado_civil" class="form-control" value="<?= $p['estado_civil'] ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Profissão</label>
                    <input type="text" name="profissao" class="form-control" value="<?= $p['profissao'] ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">RG</label>
                    <input type="text" name="rg" class="form-control" value="<?= $p['rg'] ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Endereço Completo</label>
                    <textarea name="endereco" class="form-control" rows="2"><?= $p['endereco'] ?></textarea>
                </div>

                <div class="col-12 text-end mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Atualizar Dados</button>
                </div>
            </div>
        </form>
    </div>
</div>

</body>
</html>

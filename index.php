<?php
session_start(); // Inicia a sessão para verificar o login

// 1. Verificação de Segurança: Se não houver sessão, vai para o login
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit;
}

include 'conexao.php';

// 2. Captura os dados reais da sessão
$perfil_usuario = $_SESSION['perfil'];
$nome_usuario = $_SESSION['nome'];

// Captura a página. Se não houver, padrão é dashboard
$p = isset($_GET['p']) ? $_GET['p'] : 'dashboard';

// Bloqueio de segurança: Se tentar acessar 'usuarios' via URL sem ser admin
if ($p == 'usuarios' && $perfil_usuario != 'admin') {
    $p = 'dashboard';
}

$arquivo = "modulos/{$p}.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>NASCER - <?= ucfirst($p) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { display: flex; min-height: 100vh; background-color: #f4f7f6; margin: 0; }
        .sidebar { width: 250px; background: #2c3e50; color: white; position: fixed; height: 100%; display: flex; flex-direction: column; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; border-left: 4px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; border-left: 4px solid #3498db; }
        .content { flex: 1; margin-left: 250px; padding: 30px; width: calc(100% - 250px); }
        .sidebar hr { border-color: rgba(255,255,255,0.1); }
        .user-info { background: rgba(0,0,0,0.2); padding: 15px; margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="p-4 text-center">
        <img src="img/Nascer.jpg" alt="Plano Nascer" class="img-fluid rounded shadow-sm" style="width: 100%; object-fit: contain;">
        <div class="mt-3">
            <h6 class="text-white mb-0" style="font-size: 0.9rem;">NASCER</h6>
        </div>
    </div>

    <hr>

    <a href="index.php?p=dashboard" class="<?= $p == 'dashboard' ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="index.php?p=agenda" class="<?= $p == 'agenda' ? 'active' : '' ?>"><i class="bi bi-calendar-event"></i> Agenda</a>
    <a href="index.php?p=procuras" class="<?= $p == 'procuras' ? 'active' : '' ?>"><i class="bi bi-info-circle-fill"></i> Informativo</a>
    <a href="index.php?p=pacientes" class="<?= ($p == 'pacientes' || $p == 'detalhes_paciente') ? 'active' : '' ?>"><i class="bi bi-people-fill"></i> Pacientes</a>
    <a href="index.php?p=contratos" class="<?= $p == 'contratos' ? 'active' : '' ?>"> <i class="bi bi-file-earmark-text"></i> Contratos</a>   


    <?php if ($perfil_usuario == 'admin'): ?>
        <hr>
        <div class="px-4 mb-2 small text-uppercase text-muted" style="font-size: 0.65rem; letter-spacing: 1px;">Configurações</div>
        <a href="index.php?p=usuarios" class="<?= $p == 'usuarios' ? 'active' : '' ?>">
            <i class="bi bi-shield-lock-fill text-warning"></i> Usuários
        </a>
    <?php endif; ?>

    <div class="user-info">
        <div class="d-flex align-items-center">
            <i class="bi bi-person-circle fs-4 me-2"></i>
            <div class="text-truncate">
                <span class="d-block small text-white fw-bold"><?= explode(' ', $nome_usuario)[0] ?></span>
                <span class="badge bg-<?= $perfil_usuario == 'admin' ? 'danger' : 'success' ?>" style="font-size: 0.6rem;">
                    <?= strtoupper($perfil_usuario) ?>
                </span>
            </div>
            <a href="modulos/logout.php" class="ms-auto text-danger" title="Sair">
                <i class="bi bi-power fs-5"></i>
            </a>
        </div>
    </div>
</div>

<div class="content">
    <?php
    if (file_exists($arquivo)) {
        include $arquivo;
    } else {
        echo "<div class='alert alert-danger'>Módulo <b>{$p}</b> não encontrado em /modulos/</div>";
    }
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Verifica se existe uma âncora na URL (ex: #historico)
    var hash = window.location.hash;
    
    if (hash) {
        // 2. Tenta encontrar o botão da tab que aponta para esse ID
        var targetTab = document.querySelector('[data-bs-target="' + hash + '"]');
        
        if (targetTab) {
            // 3. Usa a API do Bootstrap para mostrar a aba
            var tab = new bootstrap.Tab(targetTab);
            tab.show();
        }
    }
});
</script>

</body>
</html>

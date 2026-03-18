<?php
// O index.php já incluiu a conexão e definiu a variável $perfil_usuario

// Proteção de TI: Ajustado para usar a variável correta vinda do index
if (!isset($perfil_usuario) || $perfil_usuario != 'admin') {
    echo "<div class='container-fluid'><div class='alert alert-danger shadow-sm'>
            <i class='bi bi-shield-lock-fill me-2'></i> 
            <strong>Acesso Negado:</strong> Esta área é restrita a administradores.
          </div></div>";
    exit;
}

// Busca os usuários cadastrados
$usuarios = $pdo->query("SELECT id, nome, usuario, perfil FROM usuarios ORDER BY nome ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people-fill text-primary"></i> Usuários do Sistema</h2>
<?php if (isset($_GET['erro']) && $_GET['erro'] == 'autoexclusao'): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-octagon-fill"></i> <strong>Ação bloqueada:</strong> Você não pode remover seu próprio usuário logado.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'removido'): ?>
    <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-trash-fill text-danger"></i> Usuário removido do sistema com sucesso.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNovoUsuario">
            <i class="bi bi-person-plus"></i> Novo Usuário
        </button>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'sucesso'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            Usuário cadastrado com sucesso!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nome Completo</th>
                        <th>Login (Acesso)</th>
                        <th>Perfil</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($usuarios as $u): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($u['nome']) ?></strong></td>
                        <td><code class="text-primary"><?= htmlspecialchars($u['usuario']) ?></code></td>
                        <td>
                            <span class="badge bg-<?= $u['perfil'] == 'admin' ? 'danger' : 'info text-dark' ?>">
                                <?= strtoupper($u['perfil']) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-danger border-0" onclick="removerUsuario(<?= $u['id'] ?>)" title="Remover Usuário">
                                <i class="bi bi-trash fs-5"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalNovoUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form action="modulos/salvar_usuario.php" method="POST">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i> Cadastrar Colaborador</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nome Completo</label>
                        <input type="text" name="nome" class="form-control" required placeholder="Ex: Maria Silva">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Login (Acesso ao Sistema)</label>
                        <input type="text" name="usuario" class="form-control" required placeholder="Ex: maria.silva">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Senha Inicial</label>
                        <input type="password" name="senha" class="form-control" required placeholder="******">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Perfil de Acesso</label>
                        <select name="perfil" class="form-select border-primary">
                            <option value="atendente">Atendente (Padrão)</option>
                            <option value="admin">Administrador (Total)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary px-4">Criar Usuário</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function removerUsuario(id) {
    if(confirm("ATENÇÃO: Deseja realmente remover este usuário? O acesso será bloqueado imediatamente.")) {
        window.location.href = `modulos/remover_usuario.php?id=${id}`;
    }
}
</script>

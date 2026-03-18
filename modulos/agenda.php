<?php
// 1. Busca horários configurados no banco
$horarios_permitidos = $pdo->query("SELECT hora FROM agenda_config_horarios ORDER BY hora ASC")->fetchAll(PDO::FETCH_COLUMN);

// 2. Lógica do Calendário
$mesAtual = date('m');
$anoAtual = date('Y');
$primeiroDiaMes = date('w', strtotime("$anoAtual-$mesAtual-01"));
$diasNoMes = date('t', strtotime("$anoAtual-$mesAtual-01"));

// 3. Busca agendamentos do mês
$stmtEventos = $pdo->query("SELECT id, nome_paciente, data_retorno, hora_retorno 
                            FROM procuras 
                            WHERE MONTH(data_retorno) = $mesAtual 
                            AND YEAR(data_retorno) = $anoAtual 
                            AND status_negocio = 'Em Aberto'");
$todosAgendamentos = $stmtEventos->fetchAll(PDO::FETCH_ASSOC);

$eventosContador = [];
foreach ($todosAgendamentos as $ag) {
    $eventosContador[$ag['data_retorno']][] = $ag;
}

// 4. Busca TODAS as pacientes para o Modal
$listaPacientes = $pdo->query("SELECT id, nome_paciente, telefone FROM procuras WHERE status_negocio != 'Perdido' ORDER BY nome_paciente ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .calendar-day { height: 120px; cursor: pointer; transition: 0.3s; border: 1px solid #dee2e6; background-color: #fff; position: relative; z-index: 1; }
    .calendar-day * { pointer-events: none; }
    .calendar-day:hover { background-color: #e3f2fd; transform: scale(1.02); z-index: 5; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .today { background-color: #fff3cd !important; border: 2px solid #ffc107 !important; }
    .has-event { border-bottom: 4px solid #2ecc71; }
    .day-number { font-weight: bold; color: #495057; }
    .event-info { font-size: 0.7rem; color: #157347; font-weight: bold; margin-top: 5px; line-height: 1; }
    .lista-scroll { max-height: 300px; overflow-y: auto; }
    .field-highlight { background-color: #fff3cd !important; font-weight: bold; border: 2px solid #ffc107 !important; }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-calendar3 text-primary"></i> Calendário de Atendimentos</h2>
        <div class="text-end">
            <h5 class="mb-0 fw-bold"><?= date('F / Y') ?></h5>
            <small class="text-muted">Gestão de Horários e Pacientes</small>
        </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-<?= ($_GET['msg'] == 'cancelado') ? 'warning' : 'success' ?> alert-dismissible fade show shadow-sm">
            <i class="bi bi-info-circle me-2"></i> 
            <?= ($_GET['msg'] == 'cancelado') ? 'Agendamento removido.' : 'Operação realizada com sucesso.' ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="row g-0 text-center fw-bold bg-dark text-white py-2 border-bottom">
                <div class="col">Dom</div><div class="col">Seg</div><div class="col">Ter</div>
                <div class="col">Qua</div><div class="col">Qui</div><div class="col">Sex</div><div class="col">Sáb</div>
            </div>
            <div class="row g-0">
                <?php
                for ($i = 0; $i < $primeiroDiaMes; $i++) echo '<div class="col border p-2 bg-light" style="height:120px"></div>';
                for ($dia = 1; $dia <= $diasNoMes; $dia++):
                    $dataFull = "$anoAtual-$mesAtual-" . str_pad($dia, 2, "0", STR_PAD_LEFT);
                    $hojeClass = ($dataFull == date('Y-m-d')) ? 'today' : '';
                    $meusEventos = $eventosContador[$dataFull] ?? [];
                    $eventClass = !empty($meusEventos) ? 'has-event' : '';
                ?>
                    <div class="col border p-1 calendar-day <?= $hojeClass ?> <?= $eventClass ?>"
                         onclick="abrirOpcoesAgenda('<?= $dataFull ?>', <?= htmlspecialchars(json_encode($meusEventos)) ?>)">
                        <span class="day-number"><?= $dia ?></span>
                        <div class="mt-1">
                            <?php foreach(array_slice($meusEventos, 0, 2) as $ev): ?>
                                <div class="event-info text-truncate">
                                    <i class="bi bi-clock small"></i> <?= substr($ev['hora_retorno'] ?? '00:00', 0, 5) ?> <?= explode(' ', $ev['nome_paciente'])[0] ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php
                    if (($dia + $primeiroDiaMes) % 7 == 0) echo '</div><div class="row g-0">';
                endfor;
                $restante = (7 - (($diasNoMes + $primeiroDiaMes) % 7)) % 7;
                for ($i = 0; $i < $restante; $i++) echo '<div class="col border p-2 bg-light" style="height:120px"></div>';
                ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalOpcoesAgenda" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Dia <span id="dataSelecionadaTitle" class="text-warning"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3">
                <div id="secaoAgendados" class="mb-4 d-none">
                    <h6 class="fw-bold text-primary border-bottom pb-2 mb-2">Agendados:</h6>
                    <div id="listaAgendados" class="list-group mb-3"></div>
                </div>
                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Novo Agendamento:</h6>
                <div class="row g-2">
                    <div class="col-6"><button class="btn btn-outline-primary w-100 py-3" onclick="abrirBuscaPacientes()"><i class="bi bi-person-check d-block fs-4"></i> Existente</button></div>
                    <div class="col-6"><button class="btn btn-outline-success w-100 py-3" onclick="abrirModalNovoCadastro()"><i class="bi bi-person-plus d-block fs-4"></i> Novo Cadastro</button></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSelecionarPaciente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Selecionar Paciente</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <label class="form-label fw-bold small">Hora:</label>
                <select id="selectHora" class="form-select mb-3">
                    <?php foreach($horarios_permitidos as $h) echo "<option value='$h'>".substr($h, 0, 5)."</option>"; ?>
                </select>
                <input type="text" id="inputBuscaAgenda" class="form-control mb-2" placeholder="Filtrar paciente...">
                <div id="listaPacientesAgenda" class="list-group lista-scroll border">
                    <?php foreach($listaPacientes as $lp): ?>
                        <button type="button" class="list-group-item list-group-item-action item-paciente py-2" onclick="confirmarAgendamentoRapido(<?= $lp['id'] ?>, '<?= addslashes($lp['nome_paciente']) ?>')">
                            <div class="fw-bold nome-txt small"><?= htmlspecialchars($lp['nome_paciente']) ?></div>
                            <small class="text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($lp['telefone']) ?></small>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalNovoCadastroAgenda" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Novo Cadastro - <span id="dataNovoTitle"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="modulos/salvar_procura.php" method="POST">
                <input type="hidden" name="origem" value="agenda">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Data do Atendimento</label>
                            <input type="date" name="data_retorno" id="inputDataNovo" class="form-control field-highlight" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Hora do Atendimento</label>
                            <select name="hora_retorno" class="form-select border-primary">
                                <?php foreach($horarios_permitidos as $h) echo "<option value='$h'>".substr($h, 0, 5)."</option>"; ?>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Nome da Paciente</label>
                            <input type="text" name="nome_paciente" class="form-control" required placeholder="Nome completo">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Telefone</label>
                            <input type="text" name="telefone" id="tel_mask_agenda" class="form-control" required placeholder="(21) 99999-9999">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Relato / Observação</label>
                            <textarea name="historico_conversa" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success px-5">Salvar e Agendar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let dataGlobal = '';
let modalOpcoes, modalBusca, modalNovo;

window.addEventListener('load', function() {
    modalOpcoes = new bootstrap.Modal(document.getElementById('modalOpcoesAgenda'));
    modalBusca = new bootstrap.Modal(document.getElementById('modalSelecionarPaciente'));
    modalNovo = new bootstrap.Modal(document.getElementById('modalNovoCadastroAgenda'));
});

function abrirOpcoesAgenda(data, agendados) {
    dataGlobal = data;
    document.getElementById('dataSelecionadaTitle').innerText = data.split('-').reverse().join('/');
    const secao = document.getElementById('secaoAgendados');
    const lista = document.getElementById('listaAgendados');
    
    if (agendados && agendados.length > 0) {
        secao.classList.remove('d-none');
        lista.innerHTML = agendados.map(p => `
            <div class="list-group-item d-flex justify-content-between align-items-center py-2" style="pointer-events: auto;">
                <span class="small"><strong>${p.hora_retorno ? p.hora_retorno.substring(0,5) : '--:--'}</strong> - ${p.nome_paciente}</span>
                <button class="btn btn-sm btn-outline-danger border-0" onclick="cancelarAgendamento(${p.id})"><i class="bi bi-trash"></i></button>
            </div>
        `).join('');
    } else { secao.classList.add('d-none'); }
    modalOpcoes.show();
}

function abrirBuscaPacientes() { modalOpcoes.hide(); setTimeout(() => modalBusca.show(), 400); }

function abrirModalNovoCadastro() {
    modalOpcoes.hide();
    document.getElementById('dataNovoTitle').innerText = dataGlobal.split('-').reverse().join('/');
    document.getElementById('inputDataNovo').value = dataGlobal;
    setTimeout(() => modalNovo.show(), 400);
}

function cancelarAgendamento(id) {
    if(confirm("Remover este agendamento?")) window.location.href = `modulos/cancelar_agendamento.php?id=${id}`;
}

document.getElementById('inputBuscaAgenda').addEventListener('input', function(e) {
    let termo = e.target.value.toLowerCase();
    document.querySelectorAll('.item-paciente').forEach(item => {
        let nome = item.querySelector('.nome-txt').innerText.toLowerCase();
        item.style.display = nome.includes(termo) ? 'block' : 'none';
    });
});

function confirmarAgendamentoRapido(id, nome) {
    const hora = document.getElementById('selectHora').value;
    if(confirm(`Agendar ${nome} para as ${hora.substring(0,5)}?`)) {
        window.location.href = `modulos/agendar_rapido.php?id=${id}&data=${dataGlobal}&hora=${hora}`;
    }
}
</script>

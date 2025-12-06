<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
verificarLogin();
$conn = conectarBD();
$inicio_mes = date('Y-m-01');
$fim_mes = date('Y-m-t');
$fim_90 = date('Y-m-d', strtotime('+90 days'));
$row = $conn->query("SELECT COUNT(*) c FROM alunos")->fetch_assoc();
$qtd_alunos = (int)$row['c'];
$row = $conn->query("SELECT COUNT(*) c FROM turmas")->fetch_assoc();
$qtd_turmas = (int)$row['c'];
$row = $conn->query("SELECT COUNT(*) c FROM escolas")->fetch_assoc();
$qtd_escolas = (int)$row['c'];
$row = $conn->query("SELECT COUNT(*) c FROM aulas WHERE data BETWEEN '$inicio_mes' AND '$fim_mes'")->fetch_assoc();
$qtd_aulas_mes = (int)$row['c'];
$events = [];
$stmt = $conn->prepare("SELECT a.id, a.data, a.tema, t.nome turma_nome, e.nome escola_nome FROM aulas a JOIN turmas t ON a.turma_id=t.id JOIN escolas e ON t.escola_id=e.id WHERE a.data BETWEEN ? AND ? ORDER BY a.data");
$stmt->bind_param("ss", $inicio_mes, $fim_90);
$stmt->execute();
$rs = $stmt->get_result();
while ($r = $rs->fetch_assoc()) {
  $d = $r['data'];
  if (!isset($events[$d])) {
    $events[$d] = [];
  }
  $events[$d][] = $r;
}
$stmt->close();
$ultimas = $conn->query("SELECT a.id, a.data, a.tema, t.nome turma_nome, e.nome escola_nome FROM aulas a JOIN turmas t ON a.turma_id=t.id JOIN escolas e ON t.escola_id=e.id ORDER BY a.data DESC LIMIT 5");
include 'includes/header.php';
?>

<div class="page-titlebar mb-4">
  <div class="title"><i class="fas fa-house"></i> Início</div>
  <div class="actions">
    <a href="presenca.php" class="btn btn-primary"><i class="fas fa-clipboard-check"></i> Registrar Presença</a>
    <a href="alunos.php" class="btn btn-outline-primary"><i class="fas fa-user-graduate"></i> Alunos</a>
    <a href="relatorios.php" class="btn btn-outline-info"><i class="fas fa-chart-bar"></i> Relatórios</a>
    <?php if (!empty($_SESSION['usuario_perfil']) && $_SESSION['usuario_perfil'] === 'admin'): ?>
      <a href="usuarios.php" class="btn btn-outline-secondary"><i class="fas fa-users"></i> Usuários</a>
    <?php endif; ?>
  </div>
</div>

<div class="row g-4">
  <div class="col-12 col-md-4">
    <div class="card text-center">
      <div class="card-body">
        <div class="display-6 fw-bold"><?php echo $qtd_alunos; ?></div>
        <div class="text-muted">Alunos</div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="card text-center">
      <div class="card-body">
        <div class="display-6 fw-bold"><?php echo $qtd_turmas; ?></div>
        <div class="text-muted">Turmas</div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="card text-center">
      <div class="card-body">
        <div class="display-6 fw-bold"><?php echo $qtd_aulas_mes; ?></div>
        <div class="text-muted">Aulas no mês</div>
      </div>
    </div>
  </div>
  <div class="col-12">
    <div class="card">
      <div class="card-header bg-primary text-white">
        <i class="fas fa-handshake-angle"></i> Boas-vindas
      </div>
      <div class="card-body">
        <h4 class="mb-2">Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? ''); ?>!</h4>
        <p class="text-muted mb-3">Bem-vindo ao Sistema Galera Tech. Abaixo estão o sites mais utilizados.</p>
        <div class="d-flex flex-wrap gap-2">
          <a href="https://www.riopretrans.com.br/" class="btn btn-success" target="_blank"><i class="bi bi-bus-front-fill"></i> Passe de ônibus </a>
          <a href="https://drive.google.com/drive/home" class="btn btn-primary" target="_blank"><i class="bi bi-clipboard"></i> Google Drive </a>
          <a href="https://www.apeti.org.br/" class="btn btn-secondary" target="_blank"><i class="bi bi-building"></i>APETI</a>
          <a href="https://mail.google.com/" class="btn btn-info" target="_blank"><i class="bi bi-envelope"></i>Gmail</a>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-8">
    <div class="card">
      <div class="card-header bg-primary text-white">
        <i class="fas fa-calendar"></i> Calendário de Aulas
      </div>
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <button id="calPrev" class="btn btn-outline-secondary btn-sm"><i class="fas fa-chevron-left"></i></button>
          <div id="calTitle" class="fw-bold"></div>
          <button id="calNext" class="btn btn-outline-secondary btn-sm"><i class="fas fa-chevron-right"></i></button>
        </div>
        <table class="table table-bordered mb-0">
          <thead>
            <tr>
              <th class="text-center">Dom</th>
              <th class="text-center">Seg</th>
              <th class="text-center">Ter</th>
              <th class="text-center">Qua</th>
              <th class="text-center">Qui</th>
              <th class="text-center">Sex</th>
              <th class="text-center">Sáb</th>
            </tr>
          </thead>
          <tbody id="calBody"></tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <div class="card">
      <div class="card-header bg-primary text-white">
        <i class="fas fa-clock"></i> Últimas aulas
      </div>
      <div class="card-body">
        <?php if ($ultimas && $ultimas->num_rows > 0): ?>
          <ul class="list-group list-group-flush">
            <?php while ($u = $ultimas->fetch_assoc()): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><?php echo date('d/m', strtotime($u['data'])); ?> • <?php echo htmlspecialchars($u['turma_nome']); ?></span>
                <span class="text-muted"><?php echo htmlspecialchars($u['tema'] ?: $u['escola_nome']); ?></span>
              </li>
            <?php endwhile; ?>
          </ul>
        <?php else: ?>
          <div class="text-muted">Sem aulas recentes</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
  var calYear = new Date().getFullYear();
  var calMonth = new Date().getMonth();
  var events = <?php echo json_encode($events, JSON_UNESCAPED_UNICODE); ?>;

  function daysInMonth(y, m) {
    return new Date(y, m + 1, 0).getDate();
  }

  function renderCal() {
    var first = new Date(calYear, calMonth, 1);
    var total = daysInMonth(calYear, calMonth);
    var start = first.getDay();
    var rows = '';
    var d = 1;
    for (var r = 0; r < 6; r++) {
      rows += '<tr>';
      for (var c = 0; c < 7; c++) {
        if (r === 0 && c < start) {
          rows += '<td class="bg-light"></td>';
        } else if (d > total) {
          rows += '<td class="bg-light"></td>';
        } else {
          var mm = (calMonth + 1).toString().padStart(2, '0');
          var dd = d.toString().padStart(2, '0');
          var key = calYear + '-' + mm + '-' + dd;
          var html = '<div class="fw-bold">' + d + '</div>';
          if (events[key]) {
            html += '<div class="mt-1">';
            for (var i = 0; i < Math.min(3, events[key].length); i++) {
              var e = events[key][i];
              var t = (e.tema || '').toString();
              var turma = (e.turma_nome || '').toString();
              html += '<div class="badge bg-info text-dark me-1 mb-1">' + turma + '</div>';
            }
            if (events[key].length > 3) {
              html += '<span class="badge bg-secondary">+' + (events[key].length - 3) + '</span>';
            }
            html += '</div>';
          }
          rows += '<td>' + html + '</td>';
          d++;
        }
      }
      rows += '</tr>';
      if (d > total) break;
    }
    document.getElementById('calBody').innerHTML = rows;
    var names = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    document.getElementById('calTitle').textContent = names[calMonth] + ' ' + calYear;
  }
  document.getElementById('calPrev').addEventListener('click', function() {
    calMonth--;
    if (calMonth < 0) {
      calMonth = 11;
      calYear--;
    }
    renderCal();
  });
  document.getElementById('calNext').addEventListener('click', function() {
    calMonth++;
    if (calMonth > 11) {
      calMonth = 0;
      calYear++;
    }
    renderCal();
  });
  document.addEventListener('DOMContentLoaded', renderCal);
</script>
<?php if (isset($conn) && $conn instanceof mysqli) {
  $conn->close();
} ?>
<?php include 'includes/footer.php'; ?>
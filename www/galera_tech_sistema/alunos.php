<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Verificar login
verificarLogin();

$conn = conectarBD();
$mensagem = '';

// Garantir coluna 'bairro' na tabela alunos
try {
    $colCheck = $conn->query("SHOW COLUMNS FROM alunos LIKE 'bairro'");
    if ($colCheck && $colCheck->num_rows === 0) {
        $conn->query("ALTER TABLE alunos ADD COLUMN bairro VARCHAR(120) NULL");
    }
    if ($colCheck) { $colCheck->close(); }
} catch (Exception $e) {}

// Garantir coluna 'uf' na tabela alunos
try {
    $colCheckUF = $conn->query("SHOW COLUMNS FROM alunos LIKE 'uf'");
    if ($colCheckUF && $colCheckUF->num_rows === 0) {
        $conn->query("ALTER TABLE alunos ADD COLUMN uf VARCHAR(2) NULL");
    }
    if ($colCheckUF) { $colCheckUF->close(); }
} catch (Exception $e) {}

try {
    $colCheckNum = $conn->query("SHOW COLUMNS FROM alunos LIKE 'numero'");
    if ($colCheckNum && $colCheckNum->num_rows === 0) {
        $conn->query("ALTER TABLE alunos ADD COLUMN numero VARCHAR(10) NULL");
    }
    if ($colCheckNum) { $colCheckNum->close(); }
} catch (Exception $e) {}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Receber dados do formulário
    $id = $_POST['id'] ?? 0;
    $nome = $_POST['nome'] ?? '';
    $genero = $_POST['user_genero'] ?? '';
    $data_nascimento = $_POST['data_nascimento'] ?? '';
    $endereco = $_POST['endereco'] ?? '';
    $rua = $_POST['rua'] ?? '';
    $cidade = $_POST['cidade'] ?? '';
    $bairro = $_POST['bairro'] ?? '';
    $uf = $_POST['uf'] ?? '';
    $numero = $_POST['numero'] ?? '';
    $cep_aluno = $_POST['cep_aluno'] ?? '';
    $cpf_aluno = $_POST['cpf_aluno'] ?? '';
    $rg_aluno = $_POST['rg_aluno'] ?? '';
    $orgao_emissor = $_POST['orgao_emissor'] ?? '';
    $data_emissao_rg = $_POST['data_emissao_rg'] ?? '';
    $estado_civil = $_POST['estado_civil'] ?? '';
    $serie_escola = $_POST['serie_escola'] ?? '';
    $cor_pele = $_POST['cor_pele'] ?? '';
    $instagram_aluno = $_POST['instagram_aluno'] ?? '';
    $tel_aluno = $_POST['tel_aluno'] ?? '';
    $email_aluno = $_POST['email_aluno'] ?? '';
    $escola_id = $_POST['escola_id'] ?? '';
    $turma_id = $_POST['turma_id'] ?? '';
    $nome_responsavel = $_POST['nome_responsavel'] ?? '';
    $tel_responsavel = $_POST['tel_responsavel'] ?? '';
    $email_responsavel = $_POST['email_responsavel'] ?? '';
    $cpf_responsavel = $_POST['cpf_responsavel'] ?? '';
    $rg_responsavel = $_POST['rg_responsavel'] ?? '';
    $estado_civil_responsavel = $_POST['estado_civil_responsavel'] ?? '';
    $grau_parentesco = $_POST['grau_parentesco'] ?? '';

    // Sem validação de campos obrigatórios - todos os campos são opcionais
    {
        // Formatar data para o banco
        $data_nascimento_formatada = !empty($data_nascimento) ? formatarDataBanco($data_nascimento) : null;
        $endereco = trim(($rua ?? '') . (!empty($numero) ? ', ' . $numero : ''));
        if ($id > 0) {
            // UPDATE - Sem validação de CPF duplicado
            $stmt = $conn->prepare("UPDATE alunos SET 
                nome = ?, 
                user_genero = ?, 
                data_nascimento = ?, 
                endereco = ?, 
                rua = ?, 
                numero = ?, 
                cidade = ?, 
                bairro = ?, 
                uf = ?, 
                cep_aluno = ?, 
                cpf_aluno = ?, 
                rg_aluno = ?, 
                orgao_emissor = ?, 
                data_emissao_rg = ?, 
                estado_civil = ?, 
                serie_escola = ?, 
                cor_pele = ?, 
                instagram_aluno = ?, 
                tel_aluno = ?, 
                email_aluno = ?, 
                escola_id = ?, 
                turma_id = ?, 
                nome_responsavel = ?, 
                tel_responsavel = ?, 
                email_responsavel = ?, 
                cpf_responsavel = ?, 
                rg_responsavel = ?, 
                estado_civil_responsavel = ?, 
                grau_parentesco = ?
                WHERE id = ?");


            echo '<script>
                    console.log("Genero atual: ' . $genero . '");
                </script>

<style>
/* Estilos para os indicadores de campos */
.campo-indicador {
    font-size: 16px !important;
    margin-left: 8px;
    cursor: help;
    transition: transform 0.2s ease;
}

.campo-indicador:hover {
    transform: scale(1.2);
}

/* Estilo para campos vazios (opcional) */
.form-control:not(:focus):placeholder-shown {
    background-color: #f8f9fa;
}

/* Resumo visual no topo do formulário */
.resumo-campos {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}

.resumo-campos .stats {
    display: flex;
    justify-content: space-around;
    text-align: center;
}

.resumo-campos .stat-item {
    flex: 1;
}

.resumo-campos .stat-number {
    font-size: 24px;
    font-weight: bold;
    display: block;
}

.resumo-campos .stat-label {
    font-size: 12px;
    opacity: 0.9;
}

/* Animação suave para os indicadores */
@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.6; }
    100% { opacity: 1; }
}

.campo-indicador.pulse {
    animation: pulse 1s infinite;
}
</style>';

            $stmt->bind_param(
                "ssssssssssssssssssssssssssssss",
                $nome,
                $genero,
                $data_nascimento_formatada,
                $endereco,
                $rua,
                $numero,
                $cidade,
                $bairro,
                $uf,
                $cep_aluno,
                $cpf_aluno,
                $rg_aluno,
                $orgao_emissor,
                $data_emissao_rg,
                $estado_civil,
                $serie_escola,
                $cor_pele,
                $instagram_aluno,
                $tel_aluno,
                $email_aluno,
                $escola_id,
                $turma_id,
                $nome_responsavel,
                $tel_responsavel,
                $email_responsavel,
                $cpf_responsavel,
                $rg_responsavel,
                $estado_civil_responsavel,
                $grau_parentesco,
                $id
            );

            if ($stmt->execute()) {
                $mensagem = mensagem('success', 'Aluno atualizado com sucesso!');
            } else {
                $mensagem = mensagem('danger', 'Erro ao atualizar aluno: ' . $stmt->error);
            }
        } else {
            // INSERT - Sem validação de CPF duplicado
            $stmt = $conn->prepare("INSERT INTO alunos (
                nome, 
                user_genero, 
                data_nascimento, 
                endereco, 
                rua, 
                numero,
                cidade, 
                bairro,
                uf,
                cep_aluno, 
                cpf_aluno, 
                rg_aluno, 
                orgao_emissor, 
                data_emissao_rg, 
                estado_civil, 
                serie_escola, 
                cor_pele, 
                instagram_aluno, 
                tel_aluno, 
                email_aluno, 
                escola_id, 
                turma_id, 
                nome_responsavel, 
                tel_responsavel, 
                email_responsavel, 
                cpf_responsavel, 
                rg_responsavel, 
                estado_civil_responsavel, 
                grau_parentesco
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

            $stmt->bind_param(
                "ssssssssssssssssssssiisssssss",
                $nome,
                $genero,
                $data_nascimento_formatada,
                $endereco,
                $rua,
                $numero,
                $cidade,
                $bairro,
                $uf,
                $cep_aluno,
                $cpf_aluno,
                $rg_aluno,
                $orgao_emissor,
                $data_emissao_rg,
                $estado_civil,
                $serie_escola,
                $cor_pele,
                $instagram_aluno,
                $tel_aluno,
                $email_aluno,
                $escola_id,
                $turma_id,
                $nome_responsavel,
                $tel_responsavel,
                $email_responsavel,
                $cpf_responsavel,
                $rg_responsavel,
                $estado_civil_responsavel,
                $grau_parentesco
            );

            if ($stmt->execute()) {
                $mensagem = mensagem('success', 'Aluno cadastrado com sucesso!');
                $_POST = array();
            } else {
                $mensagem = mensagem('danger', 'Erro ao cadastrar aluno: ' . $stmt->error);
            }
        }

        if (isset($stmt) && $stmt instanceof mysqli_stmt) { $stmt->close(); }
        if (isset($dup) && $dup instanceof mysqli_stmt) { $dup->close(); }
    }
    } // Fechando o else removido da validação

// Buscar aluno para edição
$aluno = null;
if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $id = $_GET['editar'];

    $stmt = $conn->prepare("SELECT * FROM alunos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $aluno = $result->fetch_assoc();
        // Formatar data para exibição
        if (!empty($aluno['data_nascimento'])) {
            $aluno['data_nascimento'] = formatarData($aluno['data_nascimento']);
        }
    }

    $stmt->close();
}

// Excluir aluno
if (isset($_GET['excluir']) && is_numeric($_GET['excluir'])) {
    $id = $_GET['excluir'];

    // Verificar se o aluno pode ser excluído (não tem registros relacionados)
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM presencas WHERE aluno_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row['total'] > 0) {
        $mensagem = mensagem('warning', 'Não é possível excluir este aluno pois existem registros de presença associados.');
    } else {
        $stmt = $conn->prepare("DELETE FROM alunos WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $mensagem = mensagem('success', 'Aluno excluído com sucesso!');
        } else {
            $mensagem = mensagem('danger', 'Erro ao excluir aluno: ' . $stmt->error);
        }
    }

    $stmt->close();
}

// Buscar escolas
$query_escolas = "SELECT id, nome FROM escolas ORDER BY nome";
$escolas = $conn->query($query_escolas);

// Buscar turmas
$query_turmas = "SELECT t.id, t.nome, t.serie, t.turno, e.nome as escola_nome 
                FROM turmas t 
                JOIN escolas e ON t.escola_id = e.id 
                ORDER BY e.nome, t.serie, t.nome";
$turmas = $conn->query($query_turmas);

// Buscar alunos com informações de turma e escola
$filtro_escola = isset($_GET['filtro_escola']) ? (int)$_GET['filtro_escola'] : 0;
$filtro_turma = isset($_GET['filtro_turma']) ? (int)$_GET['filtro_turma'] : 0;
$filtro_genero = isset($_GET['filtro_genero']) ? $_GET['filtro_genero'] : '';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$per_page = isset($_GET['per_page']) && (int)$_GET['per_page'] > 0 ? (int)$_GET['per_page'] : 10;
$page = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

$query_base = "FROM alunos a 
                LEFT JOIN turmas t ON a.turma_id = t.id 
                LEFT JOIN escolas e ON e.id = COALESCE(a.escola_id, t.escola_id) 
                WHERE 1=1";
$query_alunos = "SELECT a.*, t.nome as turma_nome, t.serie, e.nome as escola_nome " . $query_base;

$params = [];
$types = "";

if ($filtro_escola > 0) {
    $query_alunos .= " AND COALESCE(a.escola_id, t.escola_id) = ?";
    $params[] = $filtro_escola;
    $types .= "i";
}

if ($filtro_turma > 0) {
    $query_alunos .= " AND a.turma_id = ?";
    $params[] = $filtro_turma;
    $types .= "i";
}

if (!empty($filtro_genero)) {
    $query_alunos .= " AND a.user_genero = ?";
    $params[] = $filtro_genero;
    $types .= "s";
}

if (!empty($q)) {
    $query_alunos .= " AND (a.nome LIKE ? OR a.cpf_aluno LIKE ? OR a.email_aluno LIKE ?)";
    $like = "%" . $q . "%";
    $params[] = $like; $types .= "s";
    $params[] = $like; $types .= "s";
    $params[] = $like; $types .= "s";
}

$query_alunos .= " ORDER BY a.nome LIMIT ? OFFSET ?";
$params[] = $per_page; $types .= "i";
$params[] = $offset; $types .= "i";

$stmt = $conn->prepare($query_alunos);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$alunos = $stmt->get_result();

// Total para paginação
$count_sql = "SELECT COUNT(*) as total " . $query_base;
$count_params = [];
$count_types = "";
if ($filtro_escola > 0) { $count_sql .= " AND COALESCE(a.escola_id, t.escola_id) = ?"; $count_params[] = $filtro_escola; $count_types .= "i"; }
if ($filtro_turma > 0) { $count_sql .= " AND a.turma_id = ?"; $count_params[] = $filtro_turma; $count_types .= "i"; }
if (!empty($filtro_genero)) { $count_sql .= " AND a.user_genero = ?"; $count_params[] = $filtro_genero; $count_types .= "s"; }
if (!empty($q)) { $count_sql .= " AND (a.nome LIKE ? OR a.cpf_aluno LIKE ? OR a.email_aluno LIKE ?)"; $like = "%".$q."%"; $count_params[] = $like; $count_types .= "s"; $count_params[] = $like; $count_types .= "s"; $count_params[] = $like; $count_types .= "s"; }
$stmtCount = $conn->prepare($count_sql);
if (!empty($count_params)) { $stmtCount->bind_param($count_types, ...$count_params); }
$stmtCount->execute();
$resCount = $stmtCount->get_result();
$rowCount = $resCount->fetch_assoc();
$total_count = (int)($rowCount['total'] ?? 0);
$stmtCount->close();

$conn->close();

// Incluir cabeçalho
include 'includes/header.php';
?>

<div class="page-titlebar mb-4">
  <div class="title"><i class="fas fa-user-graduate"></i> Cadastro de Alunos</div>
  <div class="actions">
    <a href="alunos.php" class="btn btn-primary">
      <i class="fas fa-plus-circle"></i> Novo Aluno
    </a>
    <a href="relatorios.php?tipo=alunos" class="btn btn-info">
      <i class="fas fa-chart-bar"></i> Relatórios
    </a>
  </div>
</div>

<?php echo $mensagem; ?>

<div class="row">
    <!-- Formulário de Cadastro/Edição -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <?php echo isset($aluno) ? '<i class="fas fa-edit"></i> Editar Aluno' : '<i class="fas fa-plus-circle"></i> Novo Aluno'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="post" action="">
                    <?php if (isset($aluno)): ?>
                        <input type="hidden" name="id" value="<?php echo $aluno['id']; ?>">
                    <?php endif; ?>

                    <!-- Resumo visual dos campos -->
                    <div class="resumo-campos mb-3">
                        <div class="stats">
                            <div class="stat-item">
                                <span class="stat-number" id="campos-total">0</span>
                                <span class="stat-label">Total de Campos</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number" id="campos-preenchidos">0</span>
                                <span class="stat-label">Preenchidos</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number" id="campos-vazios">0</span>
                                <span class="stat-label">Vazios</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number" id="percentual-preenchido">0%</span>
                                <span class="stat-label">Completude</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nome" class="form-label">
                            <h6>Nome Completo</h6>
                        </label>
                        <input type="text" class="form-control" id="nome" name="nome"
                            value="<?php echo isset($aluno) ? $aluno['nome'] : (isset($_POST['nome']) ? $_POST['nome'] : ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <h6>Gênero</h6>
                        </label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="user_genero" id="genero_feminino" value="feminino"
                                    <?php echo (isset($aluno) && $aluno['user_genero'] == 'feminino') || (isset($_POST['user_genero']) && $_POST['user_genero'] == 'feminino') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="genero_feminino">Feminino</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="user_genero" id="genero_masculino" value="masculino"
                                    <?php echo (isset($aluno) && $aluno['user_genero'] == 'masculino') || (isset($_POST['user_genero']) && $_POST['user_genero'] == 'masculino') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="genero_masculino">Masculino</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="user_genero" id="genero_outro" value="prefiro não declarar"
                                    <?php echo (isset($aluno) && $aluno['user_genero'] == 'prefiro não declarar') || (isset($_POST['user_genero']) && $_POST['user_genero'] == 'prefiro não declarar') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="genero_outro">Prefiro não declarar</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            <h6>Cor de Pele</h6>
                        </label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="cor_pele" id="cor_branca" value="branca"
                                    <?php echo (isset($aluno) && $aluno['cor_pele'] == 'branca') || (isset($_POST['cor_pele']) && $_POST['cor_pele'] == 'branca') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="cor_branca">Branca</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="cor_pele" id="cor_preta" value="preta"
                                    <?php echo (isset($aluno) && $aluno['cor_pele'] == 'preta') || (isset($_POST['cor_pele']) && $_POST['cor_pele'] == 'preta') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="cor_preta">Preta</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="cor_pele" id="cor_parda" value="parda"
                                    <?php echo (isset($aluno) && $aluno['cor_pele'] == 'parda') || (isset($_POST['cor_pele']) && $_POST['cor_pele'] == 'parda') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="cor_parda">Parda</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="cor_pele" id="cor_indigena" value="indígena"
                                    <?php echo (isset($aluno) && $aluno['cor_pele'] == 'indígena') || (isset($_POST['cor_pele']) && $_POST['cor_pele'] == 'indígena') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="cor_indigena">Indígena</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="cor_pele" id="cor_amarela" value="amarela"
                                    <?php echo (isset($aluno) && $aluno['cor_pele'] == 'amarela') || (isset($_POST['cor_pele']) && $_POST['cor_pele'] == 'amarela') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="cor_amarela">Amarela</label>
                            </div>

                        </div>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const radios = document.querySelectorAll('input[name="cor_pele"]');
                            const campoOutra = document.getElementById('campo_outra_cor');
                            const outraRadio = document.getElementById('cor_outra');

                            function toggleOutraCampo() {
                                campoOutra.style.display = outraRadio.checked ? 'block' : 'none';
                            }

                            radios.forEach(radio => {
                                radio.addEventListener('change', toggleOutraCampo);
                            });

                            // Exibe o campo "Outra" se já estiver selecionado ao carregar
                            toggleOutraCampo();
                        });
                    </script>
                    <div class="mb-3">
                        <label for="data_nascimento" class="form-label">
                            <h6>Data de Nascimento</h6>
                        </label>
                        <input type="text" class="form-control date-mask" id="data_nascimento" name="data_nascimento" placeholder="dd/mm/aaaa"
                            value="<?php echo isset($aluno) ? $aluno['data_nascimento'] : (isset($_POST['data_nascimento']) ? $_POST['data_nascimento'] : ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            <h6>Estado Civil do Aluno</h6>
                        </label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="estado_civil" id="estado_civil_solteiro" value="solteiro"
                                    <?php echo (isset($aluno) && $aluno['estado_civil'] == 'solteiro') || (isset($_POST['estado_civil']) && $_POST['estado_civil'] == 'solteiro') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="estado_civil_solteiro">Solteiro(a)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="estado_civil" id="estado_civil_casado" value="casado"
                                    <?php echo (isset($aluno) && $aluno['estado_civil'] == 'casado') || (isset($_POST['estado_civil']) && $_POST['estado_civil'] == 'casado') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="estado_civil_casado">Casado(a)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="estado_civil" id="estado_civil_divorciado" value="divorciado"
                                    <?php echo (isset($aluno) && $aluno['estado_civil'] == 'divorciado') || (isset($_POST['estado_civil']) && $_POST['estado_civil'] == 'divorciado') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="estado_civil_divorciado">Divorciado(a)</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="cep_aluno" class="form-label">
                            <h6>CEP</h6>
                        </label>
                        <input type="text" class="form-control cep-mask" id="cep_aluno" name="cep_aluno"
                            value="<?php echo isset($aluno) ? ($aluno['cep_aluno'] ?? '') : (isset($_POST['cep_aluno']) ? $_POST['cep_aluno'] : ''); ?>">
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const cepInput = document.getElementById('cep_aluno');
                            const ruaInput = document.getElementById('rua');
                            const bairroInput = document.getElementById('bairro');
                            const cidadeInput = document.getElementById('cidade');
                            const ufInput = document.getElementById('uf');
                            function buscarCEP() {
                                const cep = (cepInput.value || '').replace(/\D/g, '');
                                if (cep.length !== 8) { return; }
                                fetch('https://viacep.com.br/ws/' + cep + '/json/')
                                    .then(r => r.json())
                                    .then(data => {
                                        if (data && !data.erro) {
                                            if (ruaInput) ruaInput.value = data.logradouro || '';
                                            if (bairroInput) bairroInput.value = data.bairro || '';
                                            if (cidadeInput) cidadeInput.value = data.localidade || '';
                                            if (ufInput) ufInput.value = data.uf || '';
                                        }
                                    })
                                    .catch(() => {});
                            }
                            cepInput && cepInput.addEventListener('blur', buscarCEP);
                            cepInput && cepInput.addEventListener('change', buscarCEP);
                        });
                    </script>
                    
                    <div class="row g-2">
                        <div class="col-12 col-md-5">
                            <label for="rua" class="form-label">
                                <h6>Rua</h6>
                            </label>
                            <input type="text" class="form-control" id="rua" name="rua"
                                value="<?php echo isset($aluno) ? $aluno['rua'] : (isset($_POST['rua']) ? $_POST['rua'] : ''); ?>">
                        </div>
                        <div class="col-6 col-md-2">
                            <label for="numero" class="form-label">
                                <h6>N°</h6>
                            </label>
                            <input type="text" class="form-control" id="numero" name="numero"
                                value="<?php echo isset($aluno) ? ($aluno['numero'] ?? '') : (isset($_POST['numero']) ? $_POST['numero'] : ''); ?>">
                        </div>
                        <div class="col-12 col-md-5">
                            <label for="bairro" class="form-label">
                                <h6>Bairro</h6>
                            </label>
                            <input type="text" class="form-control" id="bairro" name="bairro"
                                value="<?php echo isset($aluno) ? ($aluno['bairro'] ?? '') : (isset($_POST['bairro']) ? $_POST['bairro'] : ''); ?>">
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6">
                            <label for="cidade" class="form-label">
                                <h6>Cidade</h6>
                            </label>
                            <input type="text" class="form-control" id="cidade" name="cidade"
                                value="<?php echo isset($aluno) ? $aluno['cidade'] : (isset($_POST['cidade']) ? $_POST['cidade'] : ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="uf" class="form-label">
                                <h6>UF</h6>
                            </label>
                            <input type="text" class="form-control" id="uf" name="uf" maxlength="2"
                                value="<?php echo isset($aluno) ? ($aluno['uf'] ?? '') : (isset($_POST['uf']) ? $_POST['uf'] : ''); ?>">
                        </div>
                    </div>

                    

                    <div class="row g-2">
                        <div class="col-md-6">
                            <label for="cpf_aluno" class="form-label">
                                <h6>CPF do Aluno</h6>
                            </label>
                            <input type="text" class="form-control cpf-mask" id="cpf_aluno" name="cpf_aluno"
                                value="<?php echo isset($aluno) ? ($aluno['cpf_aluno'] ?? '') : (isset($_POST['cpf_aluno']) ? $_POST['cpf_aluno'] : ''); ?>">
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6">
                            <label for="rg_aluno" class="form-label">
                                <h6>RG do Aluno</h6>
                            </label>
                            <input type="text" class="form-control rg-mask" id="rg_aluno" name="rg_aluno"
                                value="<?php echo isset($aluno) ? ($aluno['rg_aluno'] ?? '') : (isset($_POST['rg_aluno']) ? $_POST['rg_aluno'] : ''); ?>">
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label for="orgao_emissor" class="form-label">
                                    <h6>Órgão Emissor</h6>
                                </label>
                                <input type="text" class="form-control" id="orgao_emissor" name="orgao_emissor"
                                    value="<?php echo isset($aluno) ? $aluno['orgao_emissor'] : (isset($_POST['orgao_emissor']) ? $_POST['orgao_emissor'] : ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="data_emissao_rg" class="form-label">
                                    <h6>Data de Emissão RG</h6>
                                </label>
                                <input type="date" class="form-control" id="data_emissao_rg" name="data_emissao_rg"
                                    value="<?php echo isset($aluno) ? $aluno['data_emissao_rg'] : (isset($_POST['data_emissao_rg']) ? $_POST['data_emissao_rg'] : ''); ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="tel_aluno" class="form-label">
                                <h6>Telefone do Aluno</h6>
                            </label>
                            <input type="text" class="form-control phone-mask" id="tel_aluno" name="tel_aluno"
                                value="<?php echo isset($aluno) ? ($aluno['tel_aluno'] ?? '') : (isset($_POST['tel_aluno']) ? $_POST['tel_aluno'] : ''); ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email_aluno" class="form-label">
                            <h6>E-mail do Aluno</h6>
                        </label>
                        <input type="email" class="form-control" id="email_aluno" name="email_aluno"
                            value="<?php echo isset($aluno) ? ($aluno['email_aluno'] ?? '') : (isset($_POST['email_aluno']) ? $_POST['email_aluno'] : ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="escola_id" class="form-label">
                            <h6>Escola</h6>
                        </label>
                        <select class="form-select" id="escola_id" name="escola_id">
                            <option value="">Selecione uma escola</option>
                            <?php if ($escolas && $escolas->num_rows > 0): ?>
                                <?php while ($escola = $escolas->fetch_assoc()): ?>
                                    <option value="<?php echo $escola['id']; ?>"
                                        <?php echo (isset($aluno) && $aluno['escola_id'] == $escola['id']) || (isset($_POST['escola_id']) && $_POST['escola_id'] == $escola['id']) ? 'selected' : ''; ?>>
                                        <?php echo $escola['nome']; ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="serie_escola" class="form-label">
                            <h6>Série da Escola</h6>
                        </label>
                        <input type="text" class="form-control" id="serie_escola" name="serie_escola"
                            value="<?php echo isset($aluno) ? $aluno['serie_escola'] : (isset($_POST['serie_escola']) ? $_POST['serie_escola'] : ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="turma_id" class="form-label">
                            <h6>Turma</h6>
                        </label>
                        <select class="form-select" id="turma_id" name="turma_id">
                            <option value="">Selecione uma turma</option>
                            <?php if ($turmas && $turmas->num_rows > 0): ?>
                                <?php while ($turma = $turmas->fetch_assoc()): ?>
                                    <option value="<?php echo $turma['id']; ?>"
                                        <?php echo (isset($aluno) && $aluno['turma_id'] == $turma['id']) || (isset($_POST['turma_id']) && $_POST['turma_id'] == $turma['id']) ? 'selected' : ''; ?>>
                                        <?php echo $turma['escola_nome']; ?> -
                                        <?php echo $turma['nome']; ?> (<?php echo $turma['serie']; ?>) -
                                        Turno: <?php echo $turma['turno']; ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label for="instagram_aluno" class="form-label">
                                <h6>Instagram</h6>
                            </label>
                            <input type="text" class="form-control" id="instagram_aluno" name="instagram_aluno"
                                value="<?php echo isset($aluno) ? $aluno['instagram_aluno'] : (isset($_POST['instagram_aluno']) ? $_POST['instagram_aluno'] : ''); ?>">
                        </div>
                    </div>

                    <hr>
                    <h5>Dados do Responsável</h5>

                    <div class="mb-3">
                        <label for="nome_responsavel" class="form-label">
                            <h6>Nome do Responsável</h6>
                        </label>
                        <input type="text" class="form-control" id="nome_responsavel" name="nome_responsavel"
                            value="<?php echo isset($aluno) ? $aluno['nome_responsavel'] : (isset($_POST['nome_responsavel']) ? $_POST['nome_responsavel'] : ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="tel_responsavel" class="form-label">
                            <h6>Telefone do Responsável</h6>
                        </label>
                        <input type="text" class="form-control phone-mask" id="tel_responsavel" name="tel_responsavel"
                            value="<?php echo isset($aluno) ? $aluno['tel_responsavel'] : (isset($_POST['tel_responsavel']) ? $_POST['tel_responsavel'] : ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="email_responsavel" class="form-label">
                            <h6>E-mail do Responsável</h6>
                        </label>
                        <input type="email" class="form-control" id="email_responsavel" name="email_responsavel"
                            value="<?php echo isset($aluno) ? $aluno['email_responsavel'] : (isset($_POST['email_responsavel']) ? $_POST['email_responsavel'] : ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="cpf_responsavel" class="form-label">
                            <h6>CPF do Responsável</h6>
                        </label>
                        <input type="cpf" class="form-control cpf-mask" id="cpf_responsavel" name="cpf_responsavel" value="<?php echo isset($aluno) ? $aluno['cpf_responsavel'] : (isset($_POST['cpf_responsavel']) ? $_POST['cpf_responsavel'] : ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="rg_responsavel" class="form-label">
                            <h6>RG do Responsável</h6>
                        </label>
                        <input type="text" class="form-control rg-mask" id="rg_responsavel" name="rg_responsavel"
                            value="<?php echo isset($aluno) ? $aluno['rg_responsavel'] : (isset($_POST['rg_responsavel']) ? $_POST['rg_responsavel'] : ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <h6>Estado Civil do Responsável</h6>
                        </label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="estado_civil_responsavel" id="estado_civil_responsavel_solteiro" value="solteiro"
                                    <?php echo (isset($aluno) && $aluno['estado_civil_responsavel'] == 'solteiro') || (isset($_POST['estado_civil_responsavel']) && $_POST['estado_civil_responsavel'] == 'solteiro') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="estado_civil_responsavel_solteiro">Solteiro(a)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="estado_civil_responsavel" id="estado_civil_responsavel_casado" value="casado"
                                    <?php echo (isset($aluno) && $aluno['estado_civil_responsavel'] == 'casado') || (isset($_POST['estado_civil_responsavel']) && $_POST['estado_civil_responsavel'] == 'casado') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="estado_civil_responsavel_casado">Casado(a)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="estado_civil_responsavel" id="estado_civil_responsavel_divorciado" value="divorciado"
                                    <?php echo (isset($aluno) && $aluno['estado_civil_responsavel'] == 'divorciado') || (isset($_POST['estado_civil_responsavel']) && $_POST['estado_civil_responsavel'] == 'divorciado') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="estado_civil_responsavel_divorciado">Divorciado(a)</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            <h6>Grau de Parentesco</h6>
                        </label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="grau_parentesco" id="parentesco_pai" value="pai"
                                    <?php echo (isset($aluno) && $aluno['grau_parentesco'] == 'pai') || (isset($_POST['grau_parentesco']) && $_POST['grau_parentesco'] == 'pai') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="parentesco_pai">Pai</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="grau_parentesco" id="parentesco_mae" value="mãe"
                                    <?php echo (isset($aluno) && $aluno['grau_parentesco'] == 'mãe') || (isset($_POST['grau_parentesco']) && $_POST['grau_parentesco'] == 'mãe') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="parentesco_mae">Mãe</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="grau_parentesco" id="parentesco_outro" value="outro"
                                    <?php echo (isset($aluno) && $aluno['grau_parentesco'] != 'pai' && $aluno['grau_parentesco'] != 'mãe' && !empty($aluno['grau_parentesco'])) || (isset($_POST['grau_parentesco']) && $_POST['grau_parentesco'] == 'outro') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="parentesco_outro">Outro</label>
                            </div>

                            <!-- Campo de texto que aparece apenas se "Outro" for selecionado -->
                            <div id="campo_outro_parentesco" class="mt-2" style="display: none;">
                                <input type="text" class="form-control" name="outro_parentesco" id="outro_parentesco"
                                    placeholder="Informe o grau de parentesco"
                                    value="<?php echo isset($aluno) && $aluno['grau_parentesco'] != 'pai' && $aluno['grau_parentesco'] != 'mãe' ? htmlspecialchars($aluno['grau_parentesco']) : (isset($_POST['outro_parentesco']) ? htmlspecialchars($_POST['outro_parentesco']) : ''); ?>">
                            </div>
                        </div>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const radios = document.querySelectorAll('input[name="grau_parentesco"]');
                            const campoOutro = document.getElementById('campo_outro_parentesco');
                            const outroRadio = document.getElementById('parentesco_outro');

                            function toggleOutroCampo() {
                                campoOutro.style.display = outroRadio.checked ? 'block' : 'none';
                            }

                            radios.forEach(radio => {
                                radio.addEventListener('change', toggleOutroCampo);
                            });

                            // Mostra o campo se já estiver selecionado "Outro" ao carregar a página
                            toggleOutroCampo();
                        });
                    </script>
                    <div class="d-grid gap-2">
                        <button type="submit" name="salvar_aluno" class="btn btn-success">
                            <i class="fas fa-save"></i> Salvar
                        </button>
                        <?php if (isset($aluno)): ?>
                            <a href="alunos.php" class="btn btn-secondary">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Listagem de Alunos -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="fas fa-list"></i> Alunos Cadastrados</h5>
            </div>
            <div class="card-body">

                <!-- Filtros -->
                <form method="get" action="" class="mb-4">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label for="filtro_escola" class="form-label">Escola</label>
                            <select class="form-select" id="filtro_escola" name="filtro_escola">
                                <option value="">Todas as escolas</option>
                                <?php
                                $escolas->data_seek(0);
                                if ($escolas && $escolas->num_rows > 0):
                                ?>
                                    <?php while ($escola = $escolas->fetch_assoc()): ?>
                                        <option value="<?php echo $escola['id']; ?>"
                                            <?php echo isset($filtro_escola) && $filtro_escola == $escola['id'] ? 'selected' : ''; ?>>
                                            <?php echo $escola['nome']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="filtro_turma" class="form-label">Turma</label>
                            <select class="form-select" id="filtro_turma" name="filtro_turma">
                                <option value="">Todas as turmas</option>
                                <?php
                                $turmas->data_seek(0);
                                if ($turmas && $turmas->num_rows > 0):
                                ?>
                                    <?php while ($turma = $turmas->fetch_assoc()): ?>
                                        <option value="<?php echo $turma['id']; ?>"
                                            <?php echo isset($filtro_turma) && $filtro_turma == $turma['id'] ? 'selected' : ''; ?>>
                                            <?php echo $turma['nome']; ?> (<?php echo $turma['serie']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="filtro_genero" class="form-label">Gênero</label>
                            <select class="form-select" id="filtro_genero" name="filtro_genero">
                                <option value="">Todos</option>
                                <option value="feminino" <?php echo $filtro_genero == 'feminino' ? 'selected' : ''; ?>>Feminino</option>
                                <option value="masculino" <?php echo $filtro_genero == 'masculino' ? 'selected' : ''; ?>>Masculino</option>
                                <option value="prefiro não declarar" <?php echo $filtro_genero == 'prefiro não declarar' ? 'selected' : ''; ?>>Prefiro não declarar</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="q" class="form-label">Pesquisar</label>
                            <input type="text" class="form-control" id="q" name="q" value="<?php echo htmlspecialchars((string)($q ?? '')); ?>" placeholder="Nome, CPF ou e-mail">
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Filtrar
                        </button>
                        <a href="alunos.php" class="btn btn-outline-secondary">
                            <i class="fas fa-undo"></i> Limpar Filtros
                        </a>

                        <?php if ($alunos && $alunos->num_rows > 0): ?>
                            <a href="exportar_excel.php" class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Exportar para Excel
                            </a>

                        <?php endif; ?>
                    </div>
                </form>

                <?php if ($alunos && $alunos->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Gênero</th>
                                    <th>Escola</th>
                                    <th>Turma</th>
                                    <th>Responsável</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($aluno = $alunos->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $aluno['nome']; ?></td>
                                        <td>
                                            <?php if ($aluno['user_genero'] == 'feminino'): ?>
                                                <i class="fas fa-female text-danger"></i> Feminino
                                            <?php elseif ($aluno['user_genero'] == 'masculino'): ?>
                                                <i class="fas fa-male text-primary"></i> Masculino
                                            <?php else: ?>
                                                <i class="fas fa-user text-secondary"></i> Não declarado
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $aluno['escola_nome'] ?? '-'; ?></td>
                                        <td><?php echo isset($aluno['turma_nome']) ? $aluno['turma_nome'] . ' (' . $aluno['serie'] . ')' : '-'; ?></td>
                                        <td><?php echo $aluno['nome_responsavel'] ?? '-'; ?></td>
                                        <td>
                                            <a href="alunos.php?editar=<?php echo $aluno['id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="alunos.php?excluir=<?php echo $aluno['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir este aluno?');">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php 
                          $total_pages = max(1, (int)ceil($total_count / $per_page));
                          $qs = http_build_query([
                            'filtro_escola'=>$filtro_escola ?: '',
                            'filtro_turma'=>$filtro_turma ?: '',
                            'filtro_genero'=>$filtro_genero ?: '',
                            'q'=>$q ?: '',
                            'per_page'=>$per_page
                          ]);
                        ?>
                        <nav>
                          <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo $page<=1?'disabled':''; ?>">
                              <a class="page-link" href="?<?php echo $qs.'&page='.max(1,$page-1); ?>">Anterior</a>
                            </li>
                            <li class="page-item disabled"><span class="page-link">Página <?php echo $page; ?> de <?php echo $total_pages; ?></span></li>
                            <li class="page-item <?php echo $page>=$total_pages?'disabled':''; ?>">
                              <a class="page-link" href="?<?php echo $qs.'&page='.min($total_pages,$page+1); ?>">Próxima</a>
                            </li>
                          </ul>
                        </nav>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Nenhum aluno encontrado.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    // Inicializar máscaras para campos de data
    document.addEventListener('DOMContentLoaded', function() {
        const dateMasks = document.querySelectorAll('.date-mask');
        dateMasks.forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 8) value = value.substring(0, 8);

                if (value.length > 4) {
                    value = value.substring(0, 2) + '/' + value.substring(2, 4) + '/' + value.substring(4);
                } else if (value.length > 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2);
                }

                e.target.value = value;
            });
        });
    });
    // Inicializar máscaras para campos de telefone
    document.addEventListener('DOMContentLoaded', function() {
        const phoneMasks = document.querySelectorAll('.phone-mask');
        phoneMasks.forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, ''); // remove tudo que não for número

                // limita a 11 dígitos (DDD + 9 dígitos)
                if (value.length > 11) value = value.substring(0, 11);

                // aplica formatação
                if (value.length > 6) {
                    // formato (XX) XXXXX-XXXX
                    value = '(' + value.substring(0, 2) + ') ' + value.substring(2, 7) + '-' + value.substring(7);
                } else if (value.length > 2) {
                    // formato (XX) XXXX
                    value = '(' + value.substring(0, 2) + ') ' + value.substring(2);
                } else if (value.length > 0) {
                    // começa com (
                    value = '(' + value;
                }

                e.target.value = value;
            });
        });
    });

    // Inicializar máscaras para campos de CPF
    document.addEventListener('DOMContentLoaded', function() {
        const cpfMasks = document.querySelectorAll('.cpf-mask');
        cpfMasks.forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, ''); // remove tudo que não for número

                // limita a 11 dígitos (CPF)
                if (value.length > 11) value = value.substring(0, 11);

                // aplica formatação: 000.000.000-00
                if (value.length > 9) {
                    value = value.substring(0, 3) + '.' +
                        value.substring(3, 6) + '.' +
                        value.substring(6, 9) + '-' +
                        value.substring(9);
                } else if (value.length > 6) {
                    value = value.substring(0, 3) + '.' +
                        value.substring(3, 6) + '.' +
                        value.substring(6);
                } else if (value.length > 3) {
                    value = value.substring(0, 3) + '.' +
                        value.substring(3);
                }

                e.target.value = value;
            });

            // evita que o usuário cole texto com caracteres extras sem tratar
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pasted = (e.clipboardData || window.clipboardData).getData('text');
                const nums = pasted.replace(/\D/g, '').substring(0, 11);
                // dispara um evento input manualmente para reaplicar a máscara
                input.value = nums;
                input.dispatchEvent(new Event('input'));
            });
        });
    });
    // Inicializar máscaras para campos de RG
    document.addEventListener('DOMContentLoaded', function() {
        const rgMasks = document.querySelectorAll('.rg-mask');
        rgMasks.forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, ''); // remove tudo que não for número

                // limita o tamanho — geralmente até 9 dígitos (pode variar por estado)
                if (value.length > 9) value = value.substring(0, 9);

                // aplica formatação: 00.000.000-0
                if (value.length > 7) {
                    value = value.substring(0, 2) + '.' +
                        value.substring(2, 5) + '.' +
                        value.substring(5, 8) + '-' +
                        value.substring(8);
                } else if (value.length > 5) {
                    value = value.substring(0, 2) + '.' +
                        value.substring(2, 5) + '.' +
                        value.substring(5);
                } else if (value.length > 2) {
                    value = value.substring(0, 2) + '.' +
                        value.substring(2);
                }

                e.target.value = value;
            });

            // trata colagem de texto (cola apenas números e aplica a máscara)
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pasted = (e.clipboardData || window.clipboardData).getData('text');
                const nums = pasted.replace(/\D/g, '').substring(0, 9);
                input.value = nums;
                input.dispatchEvent(new Event('input'));
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cepMasks = document.querySelectorAll('.cep-mask');
        cepMasks.forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 8) value = value.substring(0, 8);
                if (value.length > 5) {
                    value = value.substring(0, 5) + '-' + value.substring(5);
                }
                e.target.value = value;
            });
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pasted = (e.clipboardData || window.clipboardData).getData('text');
                const nums = pasted.replace(/\D/g, '').substring(0, 8);
                input.value = nums;
                input.dispatchEvent(new Event('input'));
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const numeroInput = document.getElementById('numero');
        if (numeroInput) {
            numeroInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 6) value = value.substring(0, 6);
                e.target.value = value;
            });
        }

        // Sistema de indicadores para campos não preenchidos
        function adicionarIndicadores() {
            // Seleciona todos os inputs e selects do formulário
            const campos = document.querySelectorAll('form input, form select');
            let totalCampos = 0;
            let camposPreenchidos = 0;
            
            // Primeiro, processa os campos normais (não radio)
            campos.forEach(campo => {
                // Pula campos ocultos, botões e radio buttons (serão processados depois)
                if (campo.type === 'hidden' || campo.type === 'submit' || campo.tagName === 'BUTTON' || campo.type === 'radio') {
                    return;
                }

                totalCampos++;

                // Cria indicador se não existir
                let indicador = campo.parentElement.querySelector('.campo-indicador');
                if (!indicador) {
                    indicador = document.createElement('span');
                    indicador.className = 'campo-indicador';
                    indicador.style.marginLeft = '8px';
                    indicador.style.fontSize = '14px';
                    campo.parentElement.appendChild(indicador);
                }

                // Função para atualizar o indicador
                function atualizarIndicador() {
                    const valor = campo.value.trim();
                    let estaPreenchido = false;
                    
                    // Para campos normais
                    if (valor === '' || valor === '0' || valor === '00/00/0000' || valor === '(00) 00000-0000' || valor === '000.000.000-00') {
                        indicador.innerHTML = '⚠️';
                        indicador.title = 'Campo não preenchido';
                        indicador.style.color = '#ffc107';
                    } else {
                        indicador.innerHTML = '✅';
                        indicador.title = 'Campo preenchido';
                        indicador.style.color = '#28a745';
                        estaPreenchido = true;
                    }
                    
                    // Atualiza contador
                    atualizarResumo();
                }

                // Atualiza ao carregar a página
                atualizarIndicador();
                
                // Atualiza quando o campo mudar
                campo.addEventListener('change', atualizarIndicador);
                campo.addEventListener('input', atualizarIndicador);
                campo.addEventListener('blur', atualizarIndicador);
            });
            
            // Depois, processa os grupos de radio buttons
            const radiosPorNome = {};
            campos.forEach(campo => {
                if (campo.type === 'radio') {
                    if (!radiosPorNome[campo.name]) {
                        radiosPorNome[campo.name] = [];
                    }
                    radiosPorNome[campo.name].push(campo);
                }
            });
            
            // Para cada grupo de radio buttons, cria apenas um indicador
            Object.keys(radiosPorNome).forEach(nomeGrupo => {
                const radios = radiosPorNome[nomeGrupo];
                const primeiroRadio = radios[0];
                
                totalCampos++;

                // Encontra o label ou container do grupo
                let containerIndicador = primeiroRadio.closest('.form-check')?.parentElement || primeiroRadio.parentElement;
                
                // Cria indicador se não existir
                let indicador = containerIndicador.querySelector('.campo-indicador');
                if (!indicador) {
                    indicador = document.createElement('span');
                    indicador.className = 'campo-indicador';
                    indicador.style.marginLeft = '8px';
                    indicador.style.fontSize = '14px';
                    containerIndicador.appendChild(indicador);
                }

                // Função para atualizar o indicador do grupo
                function atualizarIndicadorGrupo() {
                    console.log(`Atualizando grupo ${nomeGrupo}`); // Debug
                    const radioSelecionado = document.querySelector(`input[name="${nomeGrupo}"]:checked`);
                    if (!radioSelecionado) {
                        indicador.innerHTML = '⚠️';
                        indicador.title = 'Campo não selecionado';
                        indicador.style.color = '#ffc107';
                    } else {
                        indicador.innerHTML = '✅';
                        indicador.title = 'Campo preenchido';
                        indicador.style.color = '#28a745';
                    }
                    
                    // Atualiza contador
                    atualizarResumo();
                }

                // Atualiza ao carregar a página
                atualizarIndicadorGrupo();
                
                // Atualiza quando qualquer radio do grupo mudar
                radios.forEach(radio => {
                    radio.addEventListener('change', atualizarIndicadorGrupo);
                    radio.addEventListener('click', atualizarIndicadorGrupo);
                });
            });

            // Função para atualizar o resumo
            function atualizarResumo() {
                const todosCampos = document.querySelectorAll('form input:not([type="hidden"]):not([type="submit"]), form select');
                const camposRadio = document.querySelectorAll('form input[type="radio"]');
                
                // Conta campos únicos (desconsiderando radios do mesmo grupo)
                const camposUnicos = new Set();
                const radiosPorNome = {};
                
                todosCampos.forEach(campo => {
                    if (campo.type === 'radio') {
                        camposUnicos.add(campo.name);
                        if (!radiosPorNome[campo.name]) {
                            radiosPorNome[campo.name] = [];
                        }
                        radiosPorNome[campo.name].push(campo);
                    } else {
                        camposUnicos.add(campo.id || campo.name);
                    }
                });
                
                let total = camposUnicos.size;
                let preenchidos = 0;
                
                // Verifica cada campo único
                camposUnicos.forEach(nomeOuId => {
                    if (radiosPorNome[nomeOuId]) {
                        // É um grupo de radio buttons
                        const algumSelecionado = radiosPorNome[nomeOuId].some(radio => radio.checked);
                        if (algumSelecionado) preenchidos++;
                    } else {
                        // É um campo normal
                        const campo = document.getElementById(nomeOuId) || document.querySelector(`[name="${nomeOuId}"]`);
                        if (campo && campo.value && campo.value.trim() !== '' && 
                            campo.value !== '0' && 
                            campo.value !== '00/00/0000' && 
                            campo.value !== '(00) 00000-0000' && 
                            campo.value !== '000.000.000-00') {
                            preenchidos++;
                        }
                    }
                });
                
                const vazios = total - preenchidos;
                const percentual = total > 0 ? Math.round((preenchidos / total) * 100) : 0;
                
                // Atualiza display
                document.getElementById('campos-total').textContent = total;
                document.getElementById('campos-preenchidos').textContent = preenchidos;
                document.getElementById('campos-vazios').textContent = vazios;
                document.getElementById('percentual-preenchido').textContent = percentual + '%';
                
                // Muda cor baseado no percentual
                const resumoElement = document.querySelector('.resumo-campos');
                if (percentual >= 80) {
                    resumoElement.style.background = 'linear-gradient(135deg, #28a745 0%, #20c997 100%)';
                } else if (percentual >= 50) {
                    resumoElement.style.background = 'linear-gradient(135deg, #ffc107 0%, #fd7e14 100%)';
                } else {
                    resumoElement.style.background = 'linear-gradient(135deg, #dc3545 0%, #e83e8c 100%)';
                }
            }
        }

        // Adiciona indicadores após um pequeno delay para garantir que tudo carregou
        setTimeout(adicionarIndicadores, 500);
        
        // Atualiza indicadores ao mudar de aba ou voltar à página
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                setTimeout(adicionarIndicadores, 100);
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
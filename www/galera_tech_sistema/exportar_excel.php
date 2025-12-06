<?php
require_once 'config/database.php';

// Definir fuso horário do Brasil (Brasília)
date_default_timezone_set('America/Sao_Paulo');

// Função para converter imagem em base64 (para evitar erros no Excel)
function get_image_data_uri(string $path) {
    // Caminho local
    if (file_exists($path) && is_readable($path)) {
        $data = file_get_contents($path);
        $mime = mime_content_type($path) ?: 'image/png';
        return 'data:' . $mime . ';base64,' . base64_encode($data);
    }

    // Caminho remoto (URL)
    if (preg_match('#^https?://#i', $path)) {
        $data = @file_get_contents($path);
        if ($data !== false) {
            $ext = pathinfo(parse_url($path, PHP_URL_PATH), PATHINFO_EXTENSION);
            $mime = match (strtolower($ext)) {
                'jpg', 'jpeg' => 'image/jpeg',
                'gif' => 'image/gif',
                'svg' => 'image/svg+xml',
                'webp' => 'image/webp',
                default => 'image/png',
            };
            return 'data:' . $mime . ';base64,' . base64_encode($data);
        }

        // Tenta via cURL se file_get falhar
        if (function_exists('curl_init')) {
            $ch = curl_init($path);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 8);
            $data = curl_exec($ch);
            $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
            curl_close($ch);

            if ($data !== false && $http >= 200 && $http < 300) {
                $mime = $type ?: 'image/png';
                return 'data:' . $mime . ';base64,' . base64_encode($data);
            }
        }
    }

    return false;
}

// Conexão com o banco
$conn = conectarBD();
$conn->set_charset("utf8");

// Filtros recebidos
$filtro_escola = isset($_GET['filtro_escola']) ? (int)$_GET['filtro_escola'] : 0;
$filtro_turma = isset($_GET['filtro_turma']) ? (int)$_GET['filtro_turma'] : 0;
$filtro_genero = isset($_GET['filtro_genero']) ? trim($_GET['filtro_genero']) : '';

// Caminho do logotipo (troque pela imagem da sua escola)
$logo_path = __DIR__ . "/assets/img/logogt.png";
$logo_data_uri = get_image_data_uri($logo_path);

// Montar query principal
$query = "
    SELECT a.*, t.nome AS turma_nome, t.serie, t.turno, e.nome AS escola_nome
    FROM alunos a
    LEFT JOIN turmas t ON a.turma_id = t.id
    LEFT JOIN escolas e ON e.id = COALESCE(a.escola_id, t.escola_id)
    WHERE 1=1
";

$params = [];
$types = '';

if ($filtro_escola > 0) {
    $query .= " AND COALESCE(a.escola_id, t.escola_id) = ?";
    $params[] = $filtro_escola;
    $types .= 'i';
}

if ($filtro_turma > 0) {
    $query .= " AND a.turma_id = ?";
    $params[] = $filtro_turma;
    $types .= 'i';
}

if (!empty($filtro_genero)) {
    $query .= " AND a.user_genero = ?";
    $params[] = $filtro_genero;
    $types .= 's';
}

$query .= " ORDER BY a.nome ASC";

// Preparar statement
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Nome do arquivo
$filename = "alunos_export_" . date('Ymd_His') . ".xls";

// Cabeçalhos HTTP
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Cache-Control: max-age=0");

// ======= HTML (Planilha Excel) =======
echo "<meta charset='UTF-8'>";
echo "<table border='1' cellspacing='0' cellpadding='6' style='border-collapse: collapse; font-family: Arial, sans-serif; font-size: 13px;'>";

// ======= Cabeçalho com logotipo e título =======
echo "<tr style='background-color: #E3F2FD;'>
        <td colspan='32' style='text-align:center; padding:10px;'>";

if ($logo_data_uri !== false) {
    echo "<img src='{$logo_data_uri}' alt='Logotipo' width='120' style='margin:10px auto; display:block;'>";
} else {
    echo "<div style='font-weight:bold; margin-bottom:5px;'>[Logotipo indisponível]</div>";
}

echo "  <h2 style='margin:5px 0; color:#1E88E5; text-align:center;'>Relatório de Alunos</h2>
          <p style='font-size:12px; color:#555; text-align:center;'>Gerado em " . date('d/m/Y') . " às " . date('H:i:s') . " (Horário de Brasília)</p>
        </td>
      </tr>";

// ======= Filtros aplicados =======
echo "<tr style='background-color: #BBDEFB; font-weight: bold; text-align:center;'>
        <td colspan='32'>
            Escola: " . ($filtro_escola ? "ID $filtro_escola" : "Todas") . " |
            Turma: " . ($filtro_turma ? "ID $filtro_turma" : "Todas") . " |
            Gênero: " . ($filtro_genero ?: "Todos") . "
        </td>
      </tr>";

// ======= Cabeçalho da tabela =======
echo "<tr style='background-color: #2196F3; color: white; text-align: center;'>
        <th>Nome</th>
        <th>Gênero</th>
        <th>Cor da Pele</th>
        <th>Estado Civil</th>
        <th>Data de Nascimento</th>
        <th>CEP</th>
        <th>Rua</th>
        <th>Número</th>
        <th>Bairro</th>
        <th>Cidade</th>
        <th>UF</th>
        <th>Telefone do Aluno</th>
        <th>E-mail do Aluno</th>
        <th>Instagram do Aluno</th>
        <th>CPF do Aluno</th>
        <th>RG do Aluno</th>
        <th>Órgão Emissor</th>
        <th>Data Emissão RG</th>
        <th>Escola</th>
        <th>Turma</th>
        <th>Série</th>
        <th>Turno</th>
        <th>Nome do Responsável</th>
        <th>Telefone do Responsável</th>
        <th>E-mail do Responsável</th>
        <th>CPF do Responsável</th>
        <th>RG do Responsável</th>
        <th>Estado Civil do Responsável</th>
        <th>Grau de Parentesco</th>
        <th>Outro Parentesco</th>
        <th>Criado Em</th>
        <th>Atualizado Em</th>
      </tr>";

// ======= Corpo da tabela =======
$linha = 0;
$total = 0;

function fmt($v) { return htmlspecialchars($v ?? '-'); }
function fmtDate($v) { return $v ? date('d/m/Y', strtotime($v)) : '-'; }

while ($aluno = $result->fetch_assoc()) {
    $cor = ($linha % 2 == 0) ? '#f9f9f9' : '#ffffff';
    echo "<tr style='background-color: $cor;'>
            <td>" . fmt($aluno['nome']) . "</td>
            <td>" . fmt($aluno['user_genero']) . "</td>
            <td>" . fmt($aluno['cor_pele'] ?? ($aluno['cor'] ?? null)) . "</td>
            <td>" . fmt($aluno['estado_civil']) . "</td>
            <td>" . fmtDate($aluno['data_nascimento']) . "</td>
            <td>" . fmt($aluno['cep_aluno']) . "</td>
            <td>" . fmt($aluno['rua']) . "</td>
            <td>" . fmt($aluno['numero']) . "</td>
            <td>" . fmt($aluno['bairro']) . "</td>
            <td>" . fmt($aluno['cidade']) . "</td>
            <td>" . fmt($aluno['uf']) . "</td>
            <td>" . fmt($aluno['tel_aluno']) . "</td>
            <td>" . fmt($aluno['email_aluno']) . "</td>
            <td>" . fmt($aluno['instagram_aluno']) . "</td>
            <td>" . fmt($aluno['cpf_aluno']) . "</td>
            <td>" . fmt($aluno['rg_aluno']) . "</td>
            <td>" . fmt($aluno['orgao_emissor']) . "</td>
            <td>" . fmtDate($aluno['data_emissao_rg']) . "</td>
            <td>" . fmt($aluno['escola_nome']) . "</td>
            <td>" . fmt($aluno['turma_nome']) . "</td>
            <td>" . fmt($aluno['serie']) . "</td>
            <td>" . fmt($aluno['turno']) . "</td>
            <td>" . fmt($aluno['nome_responsavel']) . "</td>
            <td>" . fmt($aluno['tel_responsavel']) . "</td>
            <td>" . fmt($aluno['email_responsavel']) . "</td>
            <td>" . fmt($aluno['cpf_responsavel']) . "</td>
            <td>" . fmt($aluno['rg_responsavel']) . "</td>
            <td>" . fmt($aluno['estado_civil_responsavel']) . "</td>
            <td>" . fmt($aluno['grau_parentesco']) . "</td>
            <td>" . fmt($aluno['outro_parentesco']) . "</td>
            <td>" . fmtDate($aluno['criado_em']) . "</td>
            <td>" . fmtDate($aluno['atualizado_em']) . "</td>
          </tr>";
    $linha++;
    $total++;
}

// ======= Rodapé com total =======
echo "<tr style='background-color: #E3F2FD; font-weight: bold;'>
        <td colspan='32' style='text-align:center;'>Total de alunos: $total</td>
      </tr>";

echo "</table>";

// Fechar conexões
$stmt->close();
$conn->close();
exit;
?>

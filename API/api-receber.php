<?php
// api-receber.php
// Recebe JSON do ESP/Arduino e atualiza a tabela `sensores`.
// - Suporta payload como array puro: [{"GPIO":5,"Status":1}, ...]
// - Suporta payload com chave: {"gpios":[{"GPIO":5,"Status":1}, ...]}

header('Content-Type: application/json; charset=utf-8');

require_once('../Config/DB_CONFIG.php');

session_start();
$headers = getallheaders();
$api_key = $headers['X-API-KEY'] ?? $_GET['token'] ?? null;

if ($api_key !== API_TOKEN && !isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(["erro" => "Nao autenticado. Token ou Sessao invalida."]);
    exit;
}

$invertStatus = false;

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
  http_response_code(400);
  echo json_encode([
    'ok' => false,
    'erro' => 'JSON inválido ou vazio',
    'dados_recebidos' => $raw
  ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
  exit;
}

// Normaliza lista de itens
$gpio_list = [];
if (isset($data['gpios']) && is_array($data['gpios'])) {
  $gpio_list = $data['gpios'];
} elseif (array_is_list($data)) {
  $gpio_list = $data;
} elseif (isset($data['GPIO']) || isset($data['gpio'])) {
  $gpio_list[] = $data;
} else {
  http_response_code(400);
  echo json_encode([
    'ok' => false,
    'erro' => 'Formato de dados inválido',
    'dados_recebidos' => $data
  ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
  exit;
}

if (!($con instanceof mysqli)) {
  http_response_code(500);
  echo json_encode([
    'ok' => false,
    'erro' => 'Conexão com banco não inicializada (variável $con inválida).'
  ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
  exit;
}

// Prepared statement: atualiza somente se mudar (reduz carga)
$stmt = $con->prepare('UPDATE sensores SET Status = ? WHERE GPIO = ? AND Status <> ?');
if (!$stmt) {
  http_response_code(500);
  echo json_encode([
    'ok' => false,
    'erro' => 'Falha ao preparar SQL',
    'detalhe' => $con->error
  ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
  exit;
}

$resposta = [];

foreach ($gpio_list as $idx => $item) {
  if (!is_array($item)) {
    $resposta[] = [
      'ok' => false,
      'erro' => 'Item inválido (não é objeto/array)',
      'indice' => $idx,
      'dados_recebidos' => $item
    ];
    continue;
  }

  // Aceita GPIO/gpio e Status/status
  $gpioKey = array_key_exists('GPIO', $item) ? 'GPIO' : (array_key_exists('gpio', $item) ? 'gpio' : null);
  $stKey   = array_key_exists('Status', $item) ? 'Status' : (array_key_exists('status', $item) ? 'status' : null);

  if ($gpioKey === null || $stKey === null) {
    $resposta[] = [
      'ok' => false,
      'erro' => 'Campos obrigatórios ausentes: GPIO e Status',
      'indice' => $idx,
      'dados_recebidos' => $item
    ];
    continue;
  }

  $gpioRaw = $item[$gpioKey];
  $stRaw   = $item[$stKey];

  if (!is_numeric($gpioRaw)) {
    $resposta[] = [
      'ok' => false,
      'erro' => 'GPIO inválido (não numérico)',
      'indice' => $idx,
      'dados_recebidos' => $item
    ];
    continue;
  }

  $gpio = (int)$gpioRaw;

 
  if (is_bool($stRaw)) {
    $status = $stRaw ? 1 : 0;
  } elseif (is_numeric($stRaw)) {
    $status = ((int)$stRaw) ? 1 : 0;
  } elseif (is_string($stRaw)) {
    $status = ($stRaw === '1' || strtolower($stRaw) === 'true') ? 1 : 0;
  } else {
    $resposta[] = [
      'ok' => false,
      'erro' => 'Status inválido',
      'indice' => $idx,
      'dados_recebidos' => $item
    ];
    continue;
  }

  if ($invertStatus) {
    $status = $status ? 0 : 1;
  }

  // Executa update apenas se Status for diferente
  $stmt->bind_param('iii', $status, $gpio, $status);

  try {
    $stmt->execute();
  } catch (mysqli_sql_exception $e) {
    http_response_code(500);
    $resposta[] = [
      'ok' => false,
      'erro' => 'Erro ao executar SQL',
      'indice' => $idx,
      'detalhe' => $e->getMessage(),
      'gpio' => $gpio,
      'status' => $status
    ];
    continue;
  }

  if ($stmt->affected_rows > 0) {
    $resposta[] = [
      'ok' => true,
      'mensagem' => "Atualizado: GPIO {$gpio} => Status {$status}",
      'gpio' => $gpio,
      'status' => $status
    ];
  } else {
    $resposta[] = [
      'ok' => true,
      'mensagem' => "Sem mudança (GPIO inexistente ou status já igual).",
      'gpio' => $gpio,
      'status' => $status
    ];
  }
}

$stmt->close();

echo json_encode($resposta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
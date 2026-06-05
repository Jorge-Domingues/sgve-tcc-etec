<?php 
session_start();
include('../Config/DB_CONFIG.php');

$headers = getallheaders();
$api_key = $headers['X-API-KEY'] ?? $_GET['token'] ?? null;

if ($api_key !== API_TOKEN && !isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(["erro" => "Nao autenticado. Token ou Sessao invalida."]);
    exit;
}

$resultado = $con->query("select * from sensores");


$dados_enviar = [];


while($linha = $resultado->fetch_assoc()){
    $dados_enviar [] = [
        'Porta' => (int)$linha['GPIO'],
    ];
}

header('content-type: application/json');
$json_string = json_encode($dados_enviar);

echo $json_string;

?>
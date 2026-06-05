<?php 
session_start();
include('../Config/DB_CONFIG.php');

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(["erro" => "Nao autenticado"]);
    exit;
}

$resultado = $con->query("select * from sensores");


$dados_enviar = [];


while($linha = $resultado->fetch_assoc()){
    $dados_enviar [] = [
        'id' => (int)$linha['idSensores'],
        'coluna' => (int)$linha['Coluna'],
        'linha' => (int)$linha['Linha'],
        'status' => (int)$linha['Status']
    ];
}

header('content-type: application/json');
$json_string = json_encode($dados_enviar);

echo $json_string;

?>
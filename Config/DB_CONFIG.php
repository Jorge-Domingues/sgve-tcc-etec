<?php 

// Configurações para Docker (usando variáveis de ambiente definidas no docker-compose)
$usuario = getenv('DB_USER') ?: "root";
$endereco = getenv('DB_HOST') ?: "localhost"; 
$senha = getenv('DB_PASSWORD') ?: "root_password";
$dataBase = getenv('DB_NAME') ?: "sgve";

define('API_TOKEN', getenv('API_TOKEN')); // Chave para comunicação com Arduino

$con = new mysqli($endereco, $usuario, $senha, $dataBase);

if ($con->connect_error) {
    die("Erro na conexão com o banco de dados: " . $con->connect_error);
}

?>

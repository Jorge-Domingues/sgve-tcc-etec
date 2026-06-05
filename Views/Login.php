<?php 
include('../Config/DB_CONFIG.php');



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$senha = $_POST['senha'] ?? null;
$login = $_POST['email'] ?? null;

$stmt = $con->prepare("SELECT idUsuarios, Senha, Permissao FROM usuarios WHERE Login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();

$result = $stmt->get_result();

if ($usuario = $result->fetch_assoc()) {

    if (password_verify($senha, $usuario['Senha'])) {
        // login ok
        session_start();
        $_SESSION['usuario_id'] = $usuario['idUsuarios'];
        $_SESSION['permissao'] = $usuario['Permissao'];
        header("Location: ../index.php");
    } else {
        echo "Senha incorreta";
    }

} else {
    echo "Usuário não encontrado";
}

}



?>
<!DOCTYPE html>
<html lang="en">

<head>

    <!--fontes-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Assets/CSS/style-login.css">
</head>

<body>

    <div class="fundo">
        
    </div>

    <div class="content">

        <div class="text">
            <h1>SGVE</h1>
            <h2>(Sistema de Gerenciamento de Vagas de Estacionamento)</h2>
        </div>

        <div class="caixa-login">

            <!-- colocar o action e method para o bakcend-->
            <form action="" method="post">
                <h1>Login</h1>

                <div class="form-input">
                    <label for="Login">Login</label>
                    <input type="text" name="email">
                </div>

                <div class="form-input">
                    <label for="senha">Senha</label>
                    <input type="password" name="senha">
                </div>

                <button type="submit">Entrar</button>
            </form>
        </div>
    </div>

</body>

</html>
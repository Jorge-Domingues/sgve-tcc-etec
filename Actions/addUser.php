<?php 
include('../Config/DB_CONFIG.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['Nome'] ?? '');
    $login = trim($_POST['Login'] ?? '');
    $senha = trim($_POST['Senha'] ?? '');
    $permissao = trim($_POST['Permissao'] ?? '');

    if ($nome === '' || $login === '' || $senha === '' || $permissao === '') {
        echo "Preencha todos os campos.";
        exit;
    }

    $hash = password_hash($senha, PASSWORD_BCRYPT);

    $stmt = $con->prepare("INSERT INTO usuarios (Nome, `login`, Senha, Permissao) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $login, $hash, $permissao);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        
        header("Location: ../Views/telaUsuarios.php?msg=cadastroOk");
        exit;
    } else {
        echo "Erro ao adicionar usuário: " . $stmt->error;
    }
}




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Assets/CSS/style.css">
</head>
<body>
    <div>
        <form class="form-editUser" method="POST">
            <label for="nome">Nome:</label>
            <input name="Nome" type="text" id="nome" class="input-nome">

            <label for="Login">Login:</label>
            <input name="Login" type="text" id="Login" class="input-nome">

            <label for="Senha">Senha:</label>
            <input name="Senha" type="password" id="Senha" class="input-nome">

            <p>OBS:<BR>Nivel 1 -> Acesso somente a dashboard de vagas <br> Nivel 2 -> Acesso a dashboard e metricas <br> Nivel 3 -> Acesso TOTAL</p>

            <label for="Permissao">Permissão:</label>
            <select class="opçoes-permissao" name="Permissao">
                <option value="nivel 1">Nivel 1</option>
                <option value="nivel 2">Nivel 2</option>
                <option value="nivel 3">Nivel 3</option>
            </select>

            <button method="submit" class="botao-alterarUser">Adicionar</button>
        </form>
    </div>

    
</body>
</html>



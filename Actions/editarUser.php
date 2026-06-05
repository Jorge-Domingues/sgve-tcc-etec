<?php 
include('../Config/DB_CONFIG.php');

    $nome = "";
    $login = "";   
    $senha = "";
    $permissao = "";


    if(isset($_GET['id'])){
        $userID = (int)$_GET['id'];
        
        $stmt = $con->prepare("SELECT Nome, Login, Senha, Permissao FROM usuarios WHERE idUsuarios = ?");
        $stmt->bind_param("i", $userID);
        $stmt->execute();
        $stmt->bind_result($nome, $login, $senha, $permissao);

        while($stmt->fetch()){
            $nome = $nome;
            $login = $login;
            $senha = $senha;
            $permissao = $permissao;
        }
    }


    if(isset($_POST['Nome'])){
        $stmt2 = $con->prepare("UPDATE usuarios SET Nome = ?, Login = ?, Senha = ?, Permissao = ? WHERE idUsuarios = ?");
        $stmt2->bind_param("ssssi", $_POST['Nome'], $_POST['Login'], $_POST['Senha'], $_POST['Permissao'], $userID);
        $stmt2->execute();

        header("Location: ../Views/telaUsuarios.php?msg=ok");
        exit;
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
            <input name="Nome" value="<?=$nome?>" type="text" id="nome" class="input-nome">

            <label for="Login">Login:</label>
            <input name="Login" value="<?=$login?>" type="text" id="Login" class="input-nome">

            <label for="Senha">Senha:</label>
            <input name="Senha" value="<?=$senha?>" type="password" id="Senha" class="input-nome">

            <label for="Permissao">Permissão:</label>
            <select class="opçoes-permissao" name="Permissao">
                <option value="nivel 1">Nivel 1</option>
                <option value="nivel 2">Nivel 2</option>
                <option value="nivel 3">Nivel 3</option>
            </select>

            <button method="submit" class="botao-alterarUser">Alterar</button>
        </form>
    </div>

    
</body>
</html>



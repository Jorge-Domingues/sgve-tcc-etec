<?php
include('../Config/validar.php');
exigirPermissaoMinima('nivel 3');
include('../Config/DB_CONFIG.php');

$consulta = $con->query('select * from usuarios');


if (isset($_GET['msg']) && $_GET['msg'] === 'ok') {
    echo "
    <div class='alerta-sucesso'>
        Usuário alterado com sucesso.
    </div>";
}

if (isset($_GET['msg']) && $_GET['msg'] === 'cadastroOk') {
    echo "
    <div class='alerta-sucesso'>
        Usuário adicionado com sucesso.
    </div>";
}
if (isset($_GET['msg']) && $_GET['msg'] === 'excluidoOk') {
    echo "
    <div class='alerta-sucesso excluido'>
        Usuário excluido com sucesso.
    </div>";
}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>
    <!--importar icones-->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-bold-straight/css/uicons-bold-straight.css">
    <!--Fontes-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Assets/CSS/style.css">


    <style>
.alerta-sucesso {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 12px 18px;
    background: #4caf50;
    color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    z-index: 999;
}

.excluido{
        position: fixed;
    top: 20px;
    right: 20px;
    padding: 12px 18px;
    background: #ff0000ff;
    color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    z-index: 999;
}

.botao-addUser{
    text-decoration: none;
    color: white;
    background-color: gray;
    border-radius: 10px;
    padding: 10px;
    position: relative;
    top: 30px;
    font-family: Arial, Helvetica, sans-serif;
    font-weight: bold;
}

.botao-addUser:hover{
    opacity: 0.8;
}

</style>

</head>

<body>
  <?php include_once('Partials/menu.php'); ?>
<div class="page-wrapper">
    <div class="conteudo-user">
        <div class="container-tab">
        <table class="tabela-usuarios">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Login</th>
                <th>Permissões</th>
                <th>Ações</th>
            </tr>
        </thead>

        
        <?php
        while ($linha = $consulta->fetch_assoc()) {
            echo "
            
            <tbody>
                <tr><td>" . $linha['idUsuarios'] . "</td>" . "<td>" . $linha['Nome'] . "</td>" . "<td>" . $linha['Login'] . "</td>" . "<td>" . $linha['Permissao'] . "</td> <td><a onclick=\"return confirmarExclusao()\" href=\"../Actions/excluirUser.php?id=" . $linha['idUsuarios'] . "\" class=\"Botoes-link\">Remover</a> <a href=\"../Actions/editarUser.php?id=" . $linha['idUsuarios'] . "\" class=\"Botoes-link\">Editar</a></td></tr></tbody>";
        }
        ?>
        </table>
        </div>

        <a href="../Actions/addUser.php" class="botao-addUser">Adicionar Usuario</a>
    </div>
</div>



    <script>
function confirmarExclusao() {
    return confirm("Tem certeza que deseja excluir este usuário?");
}

    setTimeout(() => {
        const alerta = document.querySelector('.alerta-sucesso');
        if (alerta) alerta.remove();
    }, 3000);
</script>
</body>

</html>


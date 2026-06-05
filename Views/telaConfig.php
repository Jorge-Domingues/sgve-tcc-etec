<?php
include('../Config/validar.php');
exigirPermissaoMinima('nivel 3');
include('../Config/DB_CONFIG.php');

$consulta = $con->query("SELECT * FROM sensores");

$consulta_opcoes = $con->query("SELECT GPIO FROM sensores");



$opcoes_existentes = [];

while ($resultado_opcoes = $consulta_opcoes->fetch_assoc()){
  $opcoes_existentes[] = $resultado_opcoes['GPIO'];
}

$opcoes_GPIO = [4, 13, 14, 16, 17, 18, 19, 21, 22, 23, 25, 26, 27, 32, 33];

$opcoes_utilizaveis = array_diff($opcoes_GPIO, $opcoes_existentes);

$msg_alert = "";
if(isset($_GET['msg'])){
    if($_GET['msg'] === 'deletadoOk') $msg_alert = "Sensor removido com sucesso!";
    if($_GET['msg'] === 'adicionadoOk') $msg_alert = "Sensor adicionado com sucesso!";
}

if(isset($_POST["Coluna"])){
  $Coluna = $_POST['Coluna'];
  $Linha = $_POST['Linha'];
  $GPIO = $_POST['GPIO'] ?? null;

  // Verifica se já existe um sensor nessa posição
  $check = $con->query("SELECT idSensores FROM sensores WHERE Coluna = '$Coluna' AND Linha = '$Linha'");
  $retorno = $check->num_rows;

  if($retorno > 0){
    $msg_alert = "Erro: Já existe um sensor cadastrado para esta Coluna e Linha.";
  } else {
    // Caso não exista, faz a gravação
    if ($GPIO) {
        $insert = $con->query("INSERT INTO sensores (Coluna, Linha, GPIO, Status) VALUES ('$Coluna', '$Linha', '$GPIO', 0)");
        if ($insert) {
            header("Location: telaConfig.php?msg=adicionadoOk");
            exit;
        } else {
            $msg_alert = "Erro ao gravar no banco de dados.";
        }
    }
  }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações</title>
    <!--importar icones-->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-bold-straight/css/uicons-bold-straight.css">
    <!--Fontes-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Assets/CSS/style.css">
</head>

<body>
  <?php include_once('Partials/menu.php'); ?>
  <div class="page-wrapper">
    <h1>Configurações de Sensores</h1>

    <div class="conteudo-telaConfig">
      
      <div class="adicionar-sensores">
        <p>Adicionar Sensor</p>
        <form method="post">
          <label>Coluna:</label>
          <input name="Coluna" type="number">

          <label>Linha:</label>
          <input name="Linha" type="number">

          <label>GPIO:</label>
          <select name="GPIO">
            <?php 
              foreach($opcoes_utilizaveis as $valor){
                echo "<option value=\"$valor\">" . $valor . "</option>";
              }
            ?>

            
          </select>
          

          <button type="submit">Adicionar</button>
        </form>
      </div>

      <div class="sensores-disponiveis">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Coluna</th>
              <th>Linha</th>
              <th>GPIO</th>
              <th>Última ocupação</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php
            while ($resultado = $consulta->fetch_assoc()) {
              echo "
                <tr>
                  <td>{$resultado['idSensores']}</td>
                  <td>{$resultado['Coluna']}</td>
                  <td>{$resultado['Linha']}</td>
                  <td>{$resultado['GPIO']}</td>
                  <td>{$resultado['Ultima_ocupacao']}</td>
                  <td>
                    <a href=\"../Actions/excluirSensor.php?id={$resultado['idSensores']}\" 
                       onclick=\"return confirm('Tem certeza que deseja excluir este sensor?')\" 
                       class=\"Botoes-link\">Remover</a>
                  </td>
                </tr>
              ";
            }
            ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
  <?php if($msg_alert): ?>
    <script>
      window.onload = function() {
        alert("<?= $msg_alert ?>");
      };
    </script>
  <?php endif; ?>
</body>



</html>
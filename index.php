<?php 
include('Config/validar.php');
exigirLogin();



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início</title>
    <!--importar icones-->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-bold-straight/css/uicons-bold-straight.css">
    <!--Fontes-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Assets/CSS/style.css">
</head>
<body>
    <?php include_once('Views/Partials/menu.php'); ?>
    
    <div class="page-wrapper">
        <h1 class="titulo">Vagas Disponiveis</h1>
        <div class="class-park" id="id-park">
            <!-- Carregado via JS -->
        </div>
    </div>

    <script src="Assets/JS/script.js"></script>
</body>
</html>
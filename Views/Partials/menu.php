<?php
    function permissao_menu($nivelMinimo){
        $nivelUsuario = (int) filter_var($_SESSION['permissao'], FILTER_SANITIZE_NUMBER_INT);
        if($nivelMinimo <= $nivelUsuario){
            return 1;
        }
    }
?>

<!-- Botão do Menu -->
<button class="botao_menu" onclick="botao_menu()">
    <img src="/Assets/icons/bootstrap-icons-1.13.1/list.svg" style="filter: brightness(0) invert(1); width: 32px;">
</button>

<!-- Overlay para escurecer o fundo -->
<div class="overlay" id="overlay"></div>

<!-- Menu Lateral -->
<div class="menu" id="menu">
    <div class="menu-content">
        <ul>
            <li class="options">
                <a href="/index.php"><img src="/Assets/icons/bootstrap-icons-1.13.1/house-door-fill.svg" style="filter: brightness(0) invert(1); width: 20px; vertical-align: middle; margin-right: 8px;"> Inicio</a>
            </li>
            <?php if(permissao_menu('3') == 1){
            echo "<li class='options'>
                <a href='/Views/telaUsuarios.php'><img src='/Assets/icons/bootstrap-icons-1.13.1/people-fill.svg' style='filter: brightness(0) invert(1); width: 20px; vertical-align: middle; margin-right: 8px;'> Usuarios</a>
            </li>";
            } ?>
            <?php if(permissao_menu('2') == 1){
            echo "<li class='options'>
                <a href='/Views/TESTEKPI.php'><img src='/Assets/icons/bootstrap-icons-1.13.1/bar-chart-line-fill.svg' style='filter: brightness(0) invert(1); width: 20px; vertical-align: middle; margin-right: 8px;'> Metricas</a>
            </li>";
            } ?>
            <?php if(permissao_menu('3') == 1){
            echo "<li class='options'>
                <a href='/Views/telaConfig.php'><img src='/Assets/icons/bootstrap-icons-1.13.1/gear-fill.svg' style='filter: brightness(0) invert(1); width: 20px; vertical-align: middle; margin-right: 8px;'> Configurações</a>
            </li>";
            } ?>
        </ul>
    </div>
    <div class="menu-footer">
        <ul>
            <li class="options logout">
                <a href="/Actions/logout.php"><img src="/Assets/icons/bootstrap-icons-1.13.1/box-arrow-right.svg" style="filter: brightness(0) invert(1); width: 20px; vertical-align: middle; margin-right: 8px;"> Sair</a>
            </li>
        </ul>
    </div>
</div>

<!-- Script do Menu -->
<script src="/Assets/JS/script-menu.js"></script>




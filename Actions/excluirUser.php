<?php
include('../Config/DB_CONFIG.php');





if (isset($_GET['id'])) {
    $userID = (int)$_GET['id'];

    $stmt = $con->prepare("DELETE FROM usuarios WHERE idUsuarios = ?");
    $stmt->bind_param("i", $userID);
    $stmt->execute();


    header("Location: ../Views/telaUsuarios.php?msg=excluidoOk");
}
